<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Events\WebsocketEvents\DriverMessageEvent;
use App\Http\Requests\BookingRequest;
use App\Http\Requests\RatingRequest;
use App\Http\Requests\ReportRequest;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\Client\CustomerBookingFullResource;
use App\Http\Resources\Client\CustomerBookingResource;
use App\Jobs\FindDriverJob;
use App\Models\Booking;
use App\Models\Rating;
use App\Facades\CustomerLogic;
use App\Facades\BookingLogic;
use App\Facades\DriverLogic;
use App\Facades\RedisJson;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Redis;
use App\Settings\DriverSettings;
use App\Settings\GeneralSettings;

class CustomerController extends Controller
{
    public function createBooking(BookingRequest $request, DriverSettings $settings)
    {
        $validated = $request->validated();
        $user = auth('api')->user()->load('customerProfile');

        return CustomerLogic::withLock($user->id, function () use ($user, $validated, $settings) {
            $customerID = $user->id;
            $existingBooking = $user->customerProfile->bookings()
                ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
                ->first();

            if ($existingBooking) {
                return response()->json([
                    'code' => 'Existing_Active_Booking',
                    'message' => 'Customer already has an active booking.',
                    'booking_id' => $existingBooking->id,
                ], 409);
            }

            $fare = 100; // change later after adding server-side fare calculator

            $booking = $user->customerProfile->bookings()->create([
                'pickup_longitude' => $validated['pickup_longitude'],
                'pickup_latitude' => $validated['pickup_latitude'],
                'dropoff_longitude' => $validated['dropoff_longitude'],
                'dropoff_latitude' => $validated['dropoff_latitude'],
                'service_type' => $validated['service_type'],
                'scheduled_at' => $validated['scheduled_at'] ?? null,
                'fare' => $fare,
            ]);

            $booking->payment()->create([
                'amount' => $fare,
                'payment_method' => $validated['payment_method'],
            ]);

            RedisJson::set(BookingLogic::getJsonStateKey($booking->id), [
                'status' => 'searching',
                'retry_count' => 0,
                'service_type' => $validated['service_type'],
                'radius' => $settings->BookingSearchRadii[0],
                'driver_queue' => [],
                'declined_drivers' => [],
                'current_driver' => null,
                'additional_instructions' => $validated['additional_instructions'] ?? null,
                'location' => [
                    'pickup_longitude' => $validated['pickup_longitude'],
                    'pickup_latitude' => $validated['pickup_latitude'],
                    'dropoff_longitude' => $validated['dropoff_longitude'],
                    'dropoff_latitude' => $validated['dropoff_latitude'],
                ],
                'meta' => [
                    'customer_id' => $user->id,
                    'customer_name' => $user->customerProfile->getName(),
                    'profile_picture_url' => $user->customerProfile->getProfilePictureUrl(),
                    'phone_number' => $user->phone_number,
                ],
            ]);

            RedisJson::set(CustomerLogic::getJsonStateKey($customerID), [
                'booking_id' => $booking->id,
            ]);

            FindDriverJob::dispatch($booking);

            return response()->json([
                'code' => 'Booking_Created',
                'message' => 'The customer booking has been created successfully',
                'booking_id' => $booking->id,
            ], 200);
        });
    }

    public function cancelBooking()
    {
        $user = auth('api')->user()->load('customerProfile');

        return CustomerLogic::withLock($user->id, function () use ($user) {
            $currentBooking = $user->customerProfile->bookings()->with('payment')
                ->whereIn('status', ['pending', 'scheduled'])
                ->first();

            if (!$currentBooking) {
                return response()->json([
                    'code' => 'No_Active_Booking',
                    'message' => "Customer doesn't have active booking to close.",
                ], 409);
            }

            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($currentBooking->id));
            if (empty($bookingState) || !in_array($bookingState['status'], ['searching', 'offered'])) {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => "Booking is invalid or has ongoing trip.",
                ], 409);
            }

            if ($bookingState['status'] === 'offered' && $bookingState['current_driver']) {
                DriverLogic::withLock($bookingState['current_driver'], function () use ($bookingState) {
                    RedisJson::patch(
                        DriverLogic::getJsonStateKey($bookingState['current_driver']),
                        '$.status', 'available'
                    );
                    RedisJson::patch(
                        DriverLogic::getJsonStateKey($bookingState['current_driver']),
                        '$.booking', null
                    );
                    Redis::expire(DriverLogic::getJsonStateKey($bookingState['current_driver']), 600);
                });
            }

            $currentBooking->update([
                'status' => 'cancelled',
                'cancelled_by' => 'user',
            ]);
            $currentBooking->payment->update([
                'status' => 'cancelled',
            ]);

            Redis::del(BookingLogic::getJsonStateKey($currentBooking->id));
            Redis::del(CustomerLogic::getJsonStateKey($user->id));

            return response()->json([
                'code' => 'Booking_Cancelled',
                'message' => 'The customer booking has been cancelled successfully',
            ], 200);
        });
    }

    public function cancelTrip()
    {
        $user = auth('api')->user()->load('customerProfile');

        return CustomerLogic::withLock($user->id, function () use ($user) {
            $currentBooking = $user->customerProfile->bookings()->with('payment')
                ->where('status', 'in_progress')
                ->first();

            if (!$currentBooking) {
                return response()->json([
                    'code' => 'No_Active_Booking',
                    'message' => "Customer doesn't have active trip to close.",
                ], 409);
            }

            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($currentBooking->id));
            if (empty($bookingState) || !in_array($bookingState['status'], ['trip_started', 'on_the_way'])) {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => "The current booking is at invalid state.",
                ], 409);
            }

            if (!empty($bookingState['current_driver'])) {
                DriverLogic::withLock($bookingState['current_driver'], function () use ($bookingState) {
                    RedisJson::patch(
                        DriverLogic::getJsonStateKey($bookingState['current_driver']),
                        '$.status', 'available'
                    );
                    RedisJson::patch(
                        DriverLogic::getJsonStateKey($bookingState['current_driver']),
                        '$.booking', null
                    );
                    Redis::expire(DriverLogic::getJsonStateKey($bookingState['current_driver']), 600);
                });
            }

            $currentBooking->update([
                'status' => 'cancelled',
                'cancelled_by' => 'user',
            ]);
            $currentBooking->payment->update([
                'status' => 'cancelled',
            ]);

            Redis::del(BookingLogic::getJsonStateKey($currentBooking->id));
            Redis::del(CustomerLogic::getJsonStateKey($user->id));

            return response()->json([
                'code' => 'Booking_Cancelled',
                'message' => 'The customer booking has been cancelled successfully',
            ], 200);
        });
    }

    public function getBookingHistory()
    {
        $user = auth('api')->user()->load('customerProfile');

        $bookings = $user->customerProfile->bookings()
            ->whereNotNull('driver_profile_id')
            ->with(['driverProfile.user', 'ratings'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return CustomerBookingResource::collection($bookings);
    }

    public function getBookingDetails(int $bookingID)
    {
        $user = auth('api')->user();

        $booking = Booking::where('id', $bookingID)
            ->where('customer_profile_id', $user->customerProfile->id)
            ->with(['driverProfile.user', 'ratings', 'payment'])
            ->firstOrFail();

        return new CustomerBookingFullResource($booking);
    }

    public function submitBookingReport(ReportRequest $request, string $bookingID)
    {
        $user = auth('api')->user();
        $customerID = $user->id;
        $validated = $request->validated();

        $booking = Booking::where('id', $bookingID)->where('customer_id', $customerID)->first();

        if (!$booking) {
            return response()->json([
                'code' => 'Booking_Not_Found',
                'message' => 'Booking not found or does not belong to you.',
            ], 404);
        }

        try {
            $report = $booking->reports()->create([
                'reporter_id' => $customerID,
                'report_type' => $validated['report_type'],
                'description' => $validated['description'],
            ]);
            event(new \App\Events\WebsocketEvents\ReportSubmitted($report));
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'code' => 'Report_Already_Exists',
                    'message' => 'You have already submitted a report of this type for this booking.',
                ], 409);
            }
            throw $e;
        }
        return response()->json([
            'code' => 'Booking_Report_Submitted',
            'message' => 'The booking report was submitted successfully.',
        ], 200);
    }

    public function sendMessage(SendMessageRequest $request)
    {
        $user = auth('api')->user();
        $validated = $request->validated();
        $customerID = $user->id;

        $customerState = RedisJson::get(CustomerLogic::getJsonStateKey($customerID));

        if (empty($customerState) || empty($customerState['booking_id'])) {
            return response()->json([
                'code' => 'No_Active_Booking',
                'message' => "Cannot send message. Customer doesn't have active booking.",
            ], 409);
        }

        Broadcast::event(new DriverMessageEvent(
            $customerState['booking']['booking_id'],
            $validated['message'],
        ));

        return response()->json([
            'code' => 'Message_Sent',
            'message' => 'The message was sent successfully.',
        ], 200);
    }

    public function submitBookingRating(RatingRequest $request, string $bookingID, GeneralSettings $settings)
    {
        $validated = $request->validated();
        $user = auth('api')->user();
        $customerID = $user->id;

        $booking = Booking::where('id', $bookingID)
            ->where('customer_id', $customerID)
            ->where('status', 'completed')
            ->first();

        if (!$booking) {
            return response()->json([
                'code' => 'Booking_Not_Found',
                'message' => 'Completed booking not found or does not belong to you.',
            ], 404);
        }

        $ratingWindowMinutes = $settings->BookingRateTimeWindow; 
        if ($booking->trip_ended_at && $booking->trip_ended_at->addMinutes($ratingWindowMinutes)->isPast()) {
            return response()->json([
                'code' => 'Rating_Window_Expired',
                'message' => 'The rating window has expired.',
            ], 409);
        }

        $rating = $booking->ratings()->where('user_id', $customerID)->first();
        if (!$rating) {
            return response()->json(['code' => 'Rating_Not_Found'], 404);
        }

        $rating->update([
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'is_default' => false,
        ]);

        $newAvg = Rating::whereHasMorph('rateable', [Booking::class],
            fn ($q) => $q->where('driver_id', $booking->driverProfile->user_id)
        )->avg('rating');

        $booking->driverProfile->update(['rating' => round($newAvg, 2)]);

        return response()->json([
            'code' => 'Booking_Rating_Submitted',
            'message' => 'The booking rating was submitted successfully.',
        ], 200);
    }
}
