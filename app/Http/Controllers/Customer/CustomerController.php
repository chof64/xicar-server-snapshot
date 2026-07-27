<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Events\WebsocketEvents\DriverMessageEvent;
use App\Http\Requests\BookingRequest;
use App\Http\Requests\RatingRequest;
use App\Http\Requests\ReportRequest;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\CustomerBookingResource;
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
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Customer Bookings", description: "Endpoints for customer ride bookings, messaging, reporting, and rating")]
class CustomerController extends Controller
{
    #[OA\Post(
        path: "/customer/bookings/create-booking",
        summary: "Create ride booking",
        description: "Creates a new ride booking and initiates driver search job",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["pickup_longitude", "pickup_latitude", "dropoff_longitude", "dropoff_latitude", "service_type", "payment_method"],
                properties: [
                    new OA\Property(property: "pickup_longitude", type: "number", format: "float", example: 120.9842),
                    new OA\Property(property: "pickup_latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "dropoff_longitude", type: "number", format: "float", example: 121.0123),
                    new OA\Property(property: "dropoff_latitude", type: "number", format: "float", example: 14.6100),
                    new OA\Property(property: "service_type", type: "string", enum: ["four-wheels", "two-wheels"], example: "four-wheels"),
                    new OA\Property(property: "payment_method", type: "string", enum: ["cash", "wallet", "gcash"], example: "cash"),
                    new OA\Property(property: "scheduled_at", type: "string", format: "date-time", nullable: true)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking created successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Created"),
                        new OA\Property(property: "message", type: "string", example: "The customer booking has been created successfully"),
                        new OA\Property(property: "booking_id", type: "integer", example: 101)
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Customer already has an active booking"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function createBooking(BookingRequest $request, DriverSettings $settings)
    {
        $validated = $request->validated();
        $user = auth('api')->user()->load('customerProfile');

        return CustomerLogic::withLock($user->id, function () use ($user, $validated, $settings) {
            $customerID = $user->id;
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
            ], 86400);

            FindDriverJob::dispatch($booking);

            return response()->json([
                'code' => 'Booking_Created',
                'message' => 'The customer booking has been created successfully',
                'booking_id' => $booking->id,
            ], 200);
        });
    }

    #[OA\Post(
        path: "/customer/bookings/cancel-booking",
        summary: "Cancel pending booking",
        description: "Cancels a pending or searching booking request before trip starts",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking cancelled successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Cancelled"),
                        new OA\Property(property: "message", type: "string", example: "The customer booking has been cancelled successfully")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "No active booking to cancel or invalid state")
        ]
    )]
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

    #[OA\Post(
        path: "/customer/bookings/cancel-trip",
        summary: "Cancel ongoing trip",
        description: "Cancels an ongoing trip when driver is on the way",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip cancelled successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Cancelled"),
                        new OA\Property(property: "message", type: "string", example: "The customer booking has been cancelled successfully")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "No active trip to cancel or invalid state")
        ]
    )]
    public function cancelTrip(Request $request)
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
            if (empty($bookingState) || $bookingState['status'] !== 'on_the_way') {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => "Booking is invalid or has ongoing trip.",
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

    #[OA\Get(
        path: "/customer/bookings",
        summary: "Get customer booking history",
        description: "Retrieves paginated historical bookings for the authenticated customer",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Paginated booking history list")
        ]
    )]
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

    #[OA\Post(
        path: "/customer/bookings/submit-report",
        summary: "Submit report for a booking",
        description: "Submits an incident or complaint report for a specific booking",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["report_type", "description"],
                properties: [
                    new OA\Property(property: "report_type", type: "string", example: "unsafe_driving"),
                    new OA\Property(property: "description", type: "string", example: "Driver was speeding.")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Report submitted",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Report_Submitted"),
                        new OA\Property(property: "message", type: "string", example: "The booking report was submitted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Booking not found"),
            new OA\Response(response: 409, description: "Report already exists")
        ]
    )]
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

    #[OA\Post(
        path: "/customer/bookings/send-message",
        summary: "Send in-app chat message to driver",
        description: "Broadcasts a chat message from customer to driver during active trip",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["message"],
                properties: [
                    new OA\Property(property: "message", type: "string", example: "I am waiting near the main entrance.")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Message sent",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Message_Sent"),
                        new OA\Property(property: "message", type: "string", example: "The message was sent successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "No active booking")
        ]
    )]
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
            $customerState['booking'],
            $validated['message'],
        ));

        return response()->json([
            'code' => 'Message_Sent',
            'message' => 'The message was sent successfully.',
        ], 200);
    }

    #[OA\Post(
        path: "/customer/bookings/{bookingID}/submit-rating",
        summary: "Submit rating for a completed trip",
        description: "Rates driver and provides review for a completed booking",
        tags: ["Customer Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "b123")
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["rating"],
                properties: [
                    new OA\Property(property: "rating", type: "number", format: "float", example: 5.0),
                    new OA\Property(property: "review", type: "string", example: "Great driver, very smooth ride!")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Rating submitted",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Rating_Submitted"),
                        new OA\Property(property: "message", type: "string", example: "The booking rating was submitted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Completed booking or rating record not found"),
            new OA\Response(response: 409, description: "Rating window expired")
        ]
    )]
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
            fn ($q) => $q->where('driver_id', $booking->driver_id)
        )->avg('rating');

        $booking->driver->driverProfile->update(['rating' => round($newAvg, 2)]);

        return response()->json([
            'code' => 'Booking_Rating_Submitted',
            'message' => 'The booking rating was submitted successfully.',
        ], 200);
    }
}

