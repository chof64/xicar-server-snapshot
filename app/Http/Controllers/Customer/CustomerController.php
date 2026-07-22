<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Events\DriverMessageEvent;
use App\Http\Requests\BookingRequest;
use App\Http\Requests\RatingRequest;
use App\Http\Requests\ReportRequest;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\CustomerBookingResource;
use App\Jobs\FindDriverJob;
use App\Models\Booking;
use App\Models\Rating;
use App\RedisKeys\BookingKeys;
use App\RedisKeys\CustomerKeys;
use App\RedisKeys\DriverKeys;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use App\Events\BookingUpdateEvent_Driver;

class CustomerController extends Controller
{
    public function createBooking(BookingRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $customerID = $user['user_id'];

        try {
            return Cache::lock(CustomerKeys::getLockKey($customerID), 10)->block(3, function () use ($validated, $customerID) {
                $existingBooking = Booking::where('customer_id', $customerID)
                    ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
                    ->first();

                if ($existingBooking) {
                    return response()->json([
                        'code' => 'Existing_Active_Booking',
                        'message' => 'Customer already has an active booking.',
                        'booking_id' => $existingBooking->id,
                    ], 409);
                }

                $bookingData = [
                    'customer_id' => $customerID,
                    'pickup_longitude' => $validated['pickup_longitude'],
                    'pickup_latitude' => $validated['pickup_latitude'],
                    'dropoff_longitude' => $validated['dropoff_longitude'],
                    'dropoff_latitude' => $validated['dropoff_latitude'],
                    'scheduled_at' => $validated['scheduled_at'] ?? null,
                    'fare' => $validated['fare'],
                ];

                $paymentData = [
                    'amount' => $validated['fare'],
                    'payment_method' => $validated['payment_method'],
                ];

                $booking = Booking::create($bookingData);
                $booking->payment()->create($paymentData);

                $pipeline = Redis::pipeline();

                $pipeline->hset(BookingKeys::getBookingKey($booking->id), [
                    'status' => 'searching',
                    'retry_count' => 0,
                    'radius' => 1000,
                    'driver_queue' => json_encode([]),
                    'declined_drivers' => json_encode([]),
                    'current_driver' => '',
                ]);

                $pipeline->persist(CustomerKeys::getStateKey($customerID));
                $pipeline->hset(CustomerKeys::getStateKey($customerID), [
                    'booking' => $booking->id,
                ]);

                $pipeline->exec();

                FindDriverJob::dispatch($booking);

                return response()->json([
                    'code' => 'Booking_Created',
                    'message' => 'The customer booking has been created successfully',
                    'booking_id' => $booking->id,
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function cancelBooking(Request $request)
    {
        $user = $request->user();
        $customerID = $user['user_id'];

        try {
            return Cache::lock(CustomerKeys::getLockKey($customerID), 10)->block(3, function () use ($customerID) {
                $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

                if (empty($customerState) || empty($customerState['booking'])) {
                    return response()->json([
                        'code' => 'No_Active_Booking',
                        'message' => "Customer doesn't have active booking to close.",
                    ], 409);
                }

                $state = Redis::hgetall(BookingKeys::getBookingKey($customerState['booking']));
                if (empty($state) || !in_array($state['status'], ['searching', 'offered'])) {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => "Booking is invalid or has ongoing trip.",
                    ], 409);
                }

                $currentDriverID = $state['current_driver'] ?? null;
                if ($currentDriverID && $state['status'] === 'offered') {
                    try {
                        Cache::lock(DriverKeys::getLockKey($currentDriverID), 10)->block(3, function () use ($currentDriverID) {
                            $currentDriver = Redis::hgetall(DriverKeys::getStateKey($currentDriverID));
                            
                            if (($currentDriver['status'] ?? null) === 'notified') {
                                Redis::hset(DriverKeys::getStateKey($currentDriverID), [
                                    'status' => 'available',
                                    'booking' => '',
                                    'customer_name' => '',
                                ]);
                            } elseif (($currentDriver['status'] ?? null) === 'occupied') {
                                throw new \Exception('Driver state changed');
                            }
                        });
                    } catch (LockTimeoutException $e) {
                        return response()->json([
                            'code' => 'Driver_State_Busy',
                            'message' => 'Driver state is currently being updated. Please try again.',
                        ], 409);
                    } catch (\Exception $e) {
                        if ($e->getMessage() === 'Driver state changed') {
                            return response()->json([
                                'code' => 'Invalid_Booking',
                                'message' => "Booking has been accepted by a driver.",
                            ], 409);
                        }
                        throw $e;
                    }
                }

                $existingBooking = Booking::find($customerState['booking']);
                $existingBooking->update([
                    'status' => 'cancelled',
                    'cancelled_by' => 'user',
                ]);
                $existingBooking->payment->update([
                    'status' => 'cancelled',
                ]);

                $pipeline = Redis::pipeline();
                $pipeline->del(BookingKeys::getBookingKey($customerState['booking']));
                $pipeline->del(CustomerKeys::getStateKey($customerID));
                $pipeline->exec();

                return response()->json([
                    'code' => 'Booking_Cancelled',
                    'message' => 'The customer booking has been cancelled successfully',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function cancelTrip(Request $request)
    {
        $user = $request->user();
        $customerID = $user['user_id'];

        try {
            return Cache::lock(CustomerKeys::getLockKey($customerID), 10)->block(3, function () use ($customerID) {
                $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

                if (empty($customerState) || empty($customerState['booking'])) {
                    return response()->json([
                        'code' => 'No_Active_Booking',
                        'message' => "Customer doesn't have active booking to close.",
                    ], 409);
                }

                $state = Redis::hgetall(BookingKeys::getBookingKey($customerState['booking']));

                if (empty($state) || in_array($state['status'], ['searching', 'offered'])) {
                    return response()->json([
                        'code' => 'Invalid_Trip_State',
                        'message' => "Cannot cancel trip. Booking is still searching or being offered. Use cancelBooking instead.",
                    ], 409);
                }

                $currentDriverID = $state['current_driver'] ?? null;
                if ($currentDriverID) {
                    try {
                        Cache::lock(DriverKeys::getLockKey($currentDriverID), 10)->block(3, function () use ($currentDriverID) {
                            $currentDriver = Redis::hgetall(DriverKeys::getStateKey($currentDriverID));
                            if (($currentDriver['status'] ?? null) === 'occupied') {
                                $pipe = Redis::pipeline();
                                $pipe->hset(DriverKeys::getStateKey($currentDriverID), [
                                    'status' => 'available',
                                    'booking' => '',
                                    'customer_name' => '',
                                ]);
                                $pipe->expire(DriverKeys::getStateKey($currentDriverID), 600);
                                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->timestamp, $currentDriverID);
                                $pipe->exec();
                            }
                        });
                    } catch (LockTimeoutException $e) {
                        return response()->json([
                            'code' => 'Driver_State_Busy',
                            'message' => 'Driver state is currently being updated. Please try again.',
                        ], 409);
                    }
                }

                $existingBooking = Booking::find($customerState['booking']);
                $existingBooking->update([
                    'status' => 'cancelled',
                    'cancelled_by' => 'user',
                ]);
                $existingBooking->payment->update([
                    'status' => 'cancelled',
                ]);

                $pipeline = Redis::pipeline();
                $pipeline->del(BookingKeys::getBookingKey($customerState['booking']));
                $pipeline->del(CustomerKeys::getStateKey($customerID));
                $pipeline->exec();

                Broadcast::event(new BookingUpdateEvent_Driver($existingBooking->id, 'cancel_trip'));

                // do penalties

                return response()->json([
                    'code' => 'Trip_Cancelled',
                    'message' => 'The customer trip has been cancelled successfully',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function getBookingHistory(Request $request)
    {
        $user = $request->user();
        $customerID = $user['user_id'];

        $bookings = Booking::where('customer_id', $customerID)
            ->whereNotNull('driver_id')
            ->with(['driver.driverProfile', 'ratings'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return CustomerBookingResource::collection($bookings);
    }

    public function submitBookingReport(ReportRequest $request)
    {
        $user = $request->user();
        $customerID = $user['user_id'];
        $validated = $request->validated();

        $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

        if (empty($customerState) || empty($customerState['booking'])) {
            return response()->json([
                'code' => 'No_Active_Booking',
                'message' => "Cannot submit booking report. Customer doesn't have active booking.",
            ], 409);
        }

        $bookingID = $customerState['booking'];
        try {
            $report = Booking::find($bookingID)->reports()->create([
                'reporter_id' => $customerID,
                'report_type' => $validated['report_type'],
                'description' => $validated['description'],
            ]);

            event(new \App\Events\ReportSubmitted($report));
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
        $validated = $request->validated();
        $user = $request->user();
        $customerID = $user['user_id'];

        $customerState = Redis::hgetall(CustomerKeys::getStateKey($customerID));

        if (empty($customerState) || empty($customerState['booking'])) {
            return response()->json([
                'code' => 'No_Active_Booking',
                'message' => "Cannot send message. Customer doesn't have active booking.",
            ], 409);
        }

        Broadcast::event(new DriverMessageEvent(
            $customerState['booking'],
            $validated['message'],
        ));

        return response()->json([
            'code' => 'Message_Sent',
            'message' => 'The message was sent successfully.',
        ], 200);
    }

    public function submitBookingRating(RatingRequest $request, string $bookingID)
    {
        $validated = $request->validated();
        $user = $request->user();
        $customerID = $user['user_id'];

        $bookingState = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
        if (empty($bookingState) || ($bookingState['status'] ?? null) !== 'trip_ended') {
            return response()->json([
                'code' => 'Rating_Window_Expired',
                'message' => 'The rating window has expired.',
            ], 409);
        }

        $booking = Booking::where('id', $bookingID)
            ->where('customer_id', $customerID)
            ->where('status', 'completed')
            ->firstOrFail();

        $rating = $booking->ratings()->where('user_id', $customerID)->first();
        if (! $rating) {
            return response()->json(['code' => 'Rating_Not_Found'], 404);
        }

        $rating->update([
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'is_default' => false,
        ]);

        $newAvg = Rating::whereHasMorph('rateable', [Booking::class],
            fn ($q) => $q->where('driver_id', $booking->driver_id)
        )->avg('rating');

        $booking->driver->driverProfile->update(['rating' => round($newAvg, 2)]);

        return response()->json([
            'code' => 'Booking_Rating_Submitted',
            'message' => 'The booking rating was submitted successfully.',
        ], 200);
    }
}
