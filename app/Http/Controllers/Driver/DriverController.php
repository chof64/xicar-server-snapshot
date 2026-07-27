<?php

namespace App\Http\Controllers\Driver;

use App\Facades\Credit;
use App\Http\Controllers\Controller;
use App\Events\WebsocketEvents\BookingAcceptedEvent;
use App\Events\WebsocketEvents\BookingUpdateEvent;
use App\Events\WebsocketEvents\CustomerMessageEvent;
use App\Http\Requests\GoOnlineRequest;
use App\Http\Requests\LocationRequest;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\DriverBookingResource;
use App\Jobs\OfferToNextDriverJob;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Auth\User;
use App\Models\DriverData\Vehicle;
use App\Facades\DriverLogic;
use App\Facades\BookingLogic;
use App\Facades\CustomerLogic;
use App\Facades\RedisJson;
use App\Services\ServiceException;
use App\Settings\DriverSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Operations", description: "Endpoints for driver online/offline status and location tracking")]
#[OA\Tag(name: "Driver Bookings", description: "Endpoints for driver booking management and trip flow")]
class DriverController extends Controller
{
    #[OA\Post(
        path: "/driver/go-online",
        summary: "Set driver online",
        description: "Sets driver to online state and registers current vehicle & location in Redis GEO index",
        tags: ["Driver Operations"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["vehicle_id", "latitude", "longitude"],
                properties: [
                    new OA\Property(property: "vehicle_id", type: "integer", example: 1),
                    new OA\Property(property: "latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "longitude", type: "number", format: "float", example: 120.9842)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver online state updated",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Driver_Online"),
                        new OA\Property(property: "message", type: "string", example: "The driver is now online. Ready to receive bookings")
                    ]
                )
            ),
            new OA\Response(response: 403, description: "Insufficient balance"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function goOnline(GoOnlineRequest $request, DriverSettings $settings)
    {
        $validated = $request->validated();
        $user = auth('api')->user()->load(['driverProfile.driverApplications' => function ($query) {
            $query->where('status', 'approved');
        }, 'credit']);

        $vehicle = Vehicle::with('driverService.driverProfile')->findOrFail($validated['vehicle_id']);
        try {
            DriverLogic::validateGoOnline($user, $vehicle);
        } catch (ServiceException $e) {
            return response()->json([
                'code' => $e->code,
                'message' => $e->message,
                'data' => $e->data,
            ], $e->status);
        }

        return DriverLogic::withLock($user->id, function () use ($user, $validated, $settings, $vehicle) {
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($user->id));
            if ($user->credit->balance < $settings->MinimumDriverBalance) {
                return response()->json([
                    'code' => 'Insufficient_Balance',
                    'message' => 'Your balance is too low to go online. Please top up your account.',
                ], 403);
            }
            
            if (!empty($driverState) && $driverState['status'] !== 'available') {
                return response()->json([
                    'code' => 'Already_Online',
                    'message' => 'Driver Already Online.',
                ], 200);
            }

            RedisJson::set(DriverLogic::getJsonStateKey($user->id), [
                'status' => 'available',
                'last_seen' => now()->timestamp,
                'vehicle_id' => $vehicle->id,
                'booking' => [
                    'booking_id' => null,
                    'customer_name' => null,
                ],
                'location' => [
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                ],
                'meta' => [
                    'name' => $user->driverProfile->getName(),
                    'rating' => $vehicle->driverService->rating,
                    'license_plate_number' => $vehicle->license_plate_number,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'vehicle_color' => $vehicle->vehicle_color,
                    'service_type' => $vehicle->driverService->service_type,
                    'profile_picture_url' => $user->driverProfile->getProfilePictureUrl(),
                    'phone_number' => $user->phone_number,
                ],
            ], 600);

            Redis::geoadd(
                DriverLogic::getGeoKey($vehicle->driverService->service_type),
                $validated['longitude'],
                $validated['latitude'],
                $user->id,
            );

            return response()->json([
                'code' => 'Driver_Online',
                'message' => 'The driver is now online. Ready to receive bookings',
            ], 200);
        });
    }

    #[OA\Post(
        path: "/driver/go-offline",
        summary: "Set driver offline",
        description: "Removes driver from Redis online GEO tracking and clears available state",
        tags: ["Driver Operations"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver offline state set",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Driver_Offline"),
                        new OA\Property(property: "message", type: "string", example: "The driver is now offline.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Driver already offline or busy")
        ]
    )]
    public function goOffline()
    {
        $user = auth('api')->user();

        return DriverLogic::withLock($user->id, function () use ($user) {
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($user->id));

            if (empty($driverState)) {
                return response()->json([
                    'code' => 'Already_Offline',
                    'message' => 'Driver is already offline',
                ], 409);
            }

            if ($driverState['status'] !== 'available') {
                return response()->json([
                    'code' => 'Driver_Busy',
                    'message' => 'Driver is still busy. Cannot go offline',
                ], 409);
            }

            $pipe = Redis::pipeline();
            $pipe->del(DriverLogic::getJsonStateKey($user->id));
            $pipe->zrem(DriverLogic::getGeoKey($driverState['meta']['service_type']), $user->id);
            $pipe->exec();

            return response()->json([
                'code' => 'Driver_Offline',
                'message' => 'The driver is now offline.',
            ], 200);
        });
    }

    #[OA\Post(
        path: "/driver/update-location",
        summary: "Update driver GPS location",
        description: "Updates driver's real-time latitude/longitude in Redis GEO index",
        tags: ["Driver Operations"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["latitude", "longitude"],
                properties: [
                    new OA\Property(property: "latitude", type: "number", format: "float", example: 14.5995),
                    new OA\Property(property: "longitude", type: "number", format: "float", example: 120.9842)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Location updated successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Location_Updated"),
                        new OA\Property(property: "message", type: "string", example: "Driver location updated successfully.")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function updateLocation(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = auth('api')->user();

        $driverState = RedisJson::get(DriverLogic::getJsonStateKey($user->id));
        if (!empty($driverState)) {
            $driverState['location']['latitude'] = $validated['latitude'];
            $driverState['location']['longitude'] = $validated['longitude'];
            $driverState['last_seen'] = now()->timestamp;
            RedisJson::set(DriverLogic::getJsonStateKey($user->id), $driverState);

            if (!empty($driverState['meta']['service_type'])) {
                Redis::geoadd(
                    DriverLogic::getGeoKey($driverState['meta']['service_type']),
                    $validated['longitude'],
                    $validated['latitude'],
                    $user->id,
                );
            }
        }

        return response()->json([
            'code' => 'Location_Updated',
            'message' => 'Driver location updated successfully.',
        ], 200);
    }

    #[OA\Post(
        path: "/driver/bookings/{bookingID}/accept",
        summary: "Accept booking offer",
        description: "Accepts an offered booking and sets trip status to in_progress",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "b123")
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking accepted",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Accepted"),
                        new OA\Property(property: "message", type: "string", example: "The booking has been accepted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Invalid booking state"),
            new OA\Response(response: 409, description: "Invalid driver state")
        ]
    )]
    public function acceptBooking(string $bookingID)
    {
        $user = auth('api')->user();

        return DriverLogic::withLock($user->id, function () use ($user, $bookingID) {
            $driverID = $user->id;
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
            if (empty($driverState) || $driverState['status'] !== 'notified') {
                return response()->json([
                    'code' => 'Invalid_Driver',
                    'message' => 'The current driver is at invalid state',
                ], 409);
            }

            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($bookingID));
            if (empty($bookingState) || $bookingState['current_driver'] !== $driverID || $bookingState['status'] !== 'offered') {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => 'The requested booking is at invalid state',
                ], 404);
            }

            Booking::where('id', $bookingID)->update([
                'status' => 'in_progress',
                'driver_id' => $driverID,
                'booking_accepted_at' => now(),
            ]);

            $driverState['status'] = 'occupied';
            $driverState['booking']['booking_id'] = $bookingID;
            $driverState['booking']['customer_name'] = $bookingState['booking']['customer_name'];
            RedisJson::set(DriverLogic::getJsonStateKey($driverID), $driverState);
            Redis::persist(DriverLogic::getJsonStateKey($driverID));
            RedisJson::patch(BookingLogic::getJsonStateKey($bookingID), '$.status', 'on_the_way');

            Broadcast::event(new BookingAcceptedEvent(
                $bookingID,
                $driverState['meta'],
                $driverState['location']['latitude'],
                $driverState['location']['longitude'],
            ));

            return response()->json([
                'code' => 'Booking_Accepted',
                'message' => 'The booking has been accepted successfully.',
            ], 200);
        });
    }

    #[OA\Post(
        path: "/driver/bookings/{bookingID}/decline",
        summary: "Decline booking offer",
        description: "Declines an offered booking, passing it to the next available driver",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "bookingID", in: "path", required: true, schema: new OA\Schema(type: "string"), example: "b123")
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Booking declined",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Booking_Declined"),
                        new OA\Property(property: "message", type: "string", example: "The booking has been declined successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function declineBooking(string $bookingID)
    {
        $user = auth('api')->user();
        return DriverLogic::withLock($user->id, function () use ($user, $bookingID) {
            $driverID = $user->id;
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
            if (empty($driverState) || $driverState['status'] !== 'notified') {
                return response()->json([
                    'code' => 'Invalid_Driver',
                    'message' => 'The current driver is at invalid state',
                ], 409);
            }

            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($bookingID));
            if (empty($bookingState)) {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => 'The current booking is at invalid state',
                ], 409);
            }

            $bookingState['declined_drivers'][] = $driverID;
            $bookingState['status'] = 'searching';
            $bookingState['current_driver'] = null;
            RedisJson::set(BookingLogic::getJsonStateKey($bookingID), $bookingState);

            $driverState['status'] = 'available';
            $driverState['booking']['booking_id'] = null;
            $driverState['booking']['customer_name'] = null;
            RedisJson::set(DriverLogic::getJsonStateKey($driverID), $driverState);
            Redis::expire(DriverLogic::getJsonStateKey($driverID), 600);

            $booking = Booking::find($bookingID);
            OfferToNextDriverJob::dispatch($booking);

            return response()->json([
                'code' => 'Booking_Declined',
                'message' => 'The booking has been declined successfully.',
            ], 200);
        });
    }

    #[OA\Post(
        path: "/driver/bookings/start-trip",
        summary: "Start trip",
        description: "Marks trip as started once driver picks up the customer",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip started successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Trip_Started"),
                        new OA\Property(property: "message", type: "string", example: "The trip has been started.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function startTrip()
    {
        $user = auth('api')->user();
        return DriverLogic::withLock($user->id, function () use ($user) {
            $driverID = $user->id;
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
            if (empty($driverState) || $driverState['status'] !== 'occupied') {
                return response()->json([
                    'code' => 'Invalid_Driver',
                    'message' => 'The current driver is at invalid state',
                ], 409);
            }

            $bookingID = $driverState['booking']['booking_id'];
            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($bookingID));
            if (empty($bookingState) || $bookingState['status'] !== 'on_the_way') {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => 'The current booking is at invalid state',
                ], 409);
            }

            Booking::where('id', $bookingID)->update([
                'trip_started_at' => now(),
            ]);

            RedisJson::patch(BookingLogic::getJsonStateKey($bookingID), '$.status', 'trip_started');
            Broadcast::event(new BookingUpdateEvent($bookingID, 'trip_started'));
            return response()->json([
                'code' => 'Trip_Started',
                'message' => 'The trip has been started.',
            ], 200);
        });
    }

    #[OA\Post(
        path: "/driver/bookings/cancel-trip",
        summary: "Cancel active trip by driver",
        description: "Cancels an ongoing trip with cancellation reason",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["cancellation_reason"],
                properties: [
                    new OA\Property(property: "cancellation_reason", type: "string", example: "Vehicle emergency breakdown")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip cancelled",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Trip_Cancelled"),
                        new OA\Property(property: "message", type: "string", example: "The trip has been cancelled.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function cancelTrip(Request $request)
    {
        $user = auth('api')->user();
        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string'],
        ]);

        return DriverLogic::withLock($user->id, function () use ($user, $validated) {
            $driverID = $user->id;
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
            if (empty($driverState) || $driverState['status'] !== 'occupied') {
                return response()->json([
                    'code' => 'Invalid_Driver',
                    'message' => 'The current driver is at invalid state',
                ], 409);
            }

            $bookingID = $driverState['booking']['booking_id'];
            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($bookingID));
            if (empty($bookingState) || in_array($bookingState['status'], ['searching', 'notified', 'completed'])) {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => 'The current booking is at invalid state',
                ], 409);
            }

            DB::transaction(function () use ($bookingID, $validated) {
                $booking = Booking::find($bookingID);
                $booking->update([
                    'status' => 'cancelled',
                    'cancelled_by' => 'driver',
                    'cancellation_reason' => $validated['cancellation_reason'],
                ]);
                $booking->payment->update(['status' => 'cancelled']);
            });

            $driverState['status'] = 'available';
            $driverState['booking'] = [
                'booking_id' => null,
                'customer_name' => null,
            ];
            RedisJson::patch(BookingLogic::getJsonStateKey($bookingID), '$.status', 'trip_cancelled');
            Redis::expire(BookingLogic::getJsonStateKey($bookingID), 600);
            RedisJson::set(DriverLogic::getJsonStateKey($driverID), $driverState);
            Redis::expire(DriverLogic::getJsonStateKey($driverID), 600);
            $customerID = $bookingState['meta']['customer_id'];
            Redis::del(CustomerLogic::getJsonStateKey($customerID));

            Broadcast::event(new BookingUpdateEvent($bookingID, 'trip_cancelled'));

            return response()->json([
                'code' => 'Trip_Cancelled',
                'message' => 'The trip has been cancelled.',
            ], 200);
        });
    }

    #[OA\Post(
        path: "/driver/bookings/end-trip",
        summary: "End trip",
        description: "Completes trip, calculates commission, and updates driver credit balance",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Trip ended successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Trip_Ended"),
                        new OA\Property(property: "message", type: "string", example: "The trip has been ended.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver or booking state")
        ]
    )]
    public function endTrip(DriverSettings $settings)
    {
        $user = auth('api')->user();

        return DriverLogic::withLock($user->id, function () use ($user, $settings) {
            $driverID = $user->id;
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
            if (empty($driverState) || $driverState['status'] !== 'occupied') {
                return response()->json([
                    'code' => 'Invalid_Driver',
                    'message' => 'The current driver is at invalid state',
                ], 409);
            }

            $bookingID = $driverState['booking']['booking_id'];
            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($bookingID));
            if (empty($bookingState) || $bookingState['status'] !== 'trip_started') {
                return response()->json([
                    'code' => 'Invalid_Booking',
                    'message' => 'The current booking is at invalid state',
                ], 409);
            }

            DB::transaction(function () use ($bookingID, $driverID, $settings, $driverState) {
                $booking = Booking::find($bookingID);
                $driver = User::with('driverProfile')->find($driverID);
                $commissionFee = $booking->fare * $settings->BookingCommissionRate;

                $booking->update([
                    'status' => 'completed',
                    'trip_ended_at' => now(),
                ]);
                $booking->payment->update(['status' => 'completed']);
                Credit::deductCredit($driver->driverProfile, $commissionFee, 'commission_fee', $booking);
                $driver->credit->deduct($commissionFee, 'commission', $booking);
                $booking->ratings()->create([
                    'user_id' => $booking->customer_id,
                    'rating' => 5.0,
                    'is_default' => true,
                ]);
                $newAvg = Rating::whereHasMorph('rateable', [Booking::class],
                    fn ($q) => $q->where('driver_id', $driverID)
                )->avg('rating');
                $driver->driverProfile->driverServices()
                    ->where('id', $driverState['meta']['service_type'])
                    ->update(['rating' => round($newAvg, 2)]);
            });

            RedisJson::patch(BookingLogic::getJsonStateKey($bookingID), '$.status', 'trip_ended');
            Redis::expire(BookingLogic::getJsonStateKey($bookingID), 600);
            
            $driverState['status'] = 'available';
            $driverState['booking'] = [
                'booking_id' => null,
                'customer_name' => null,
            ];
            RedisJson::set(DriverLogic::getJsonStateKey($driverID), $driverState);
            Redis::expire(DriverLogic::getJsonStateKey($driverID), 600);
            $customerID = $bookingState['meta']['customer_id'];
            Redis::del(CustomerLogic::getJsonStateKey($customerID));

            Broadcast::event(new BookingUpdateEvent($bookingID, 'trip_ended'));

            return response()->json([
                'code' => 'Trip_Ended',
                'message' => 'The trip has been ended.',
            ], 200);
        });
    }

    #[OA\Get(
        path: "/driver/bookings",
        summary: "Get driver booking history",
        description: "Retrieves paginated historical bookings completed/handled by the driver",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Paginated list of driver bookings")
        ]
    )]
    public function getBookingHistory()
    {
        $user = auth('api')->user()->load('driverProfile');

        $bookings = $user->driverProfile->bookings()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return DriverBookingResource::collection($bookings);
    }

    #[OA\Post(
        path: "/driver/bookings/send-message",
        summary: "Send in-app chat message to customer",
        description: "Broadcasts a message from driver to customer during active trip",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["message"],
                properties: [
                    new OA\Property(property: "message", type: "string", example: "I have arrived at your pickup spot.")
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
            new OA\Response(response: 409, description: "Invalid driver status")
        ]
    )]
    public function sendMessage(SendMessageRequest $request)
    {
        $validated = $request->validated();
        $user = auth('api')->user();
        $driverID = $user->id;

        $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
        if (empty($driverState) || empty($driverState['booking']['booking_id'])) {
            return response()->json([
                'code' => 'Invalid_Driver_Status',
                'message' => "Cannot send message. Driver is either offline or doesn't have active booking",
            ], 409);
        }

        Broadcast::event(new CustomerMessageEvent(
            $driverState['booking']['booking_id'],
            $validated['message'],
        ));

        return response()->json([
            'code' => 'Message_Sent',
            'message' => 'The message was sent successfully.',
        ], 200);
    }

    #[OA\Post(
        path: "/driver/bookings/arrived",
        summary: "Notify customer of driver arrival",
        description: "Broadcasts an arrival notification event to the customer",
        tags: ["Driver Bookings"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Customer notified",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Customer_Notified"),
                        new OA\Property(property: "message", type: "string", example: "The customer was notified successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Invalid driver status")
        ]
    )]
    public function arrived()
    {
        $user = auth('api')->user();
        $driverID = $user->id;

        $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
        if (empty($driverState) || empty($driverState['booking']['booking_id'])) {
            return response()->json([
                'code' => 'Invalid_Driver_Status',
                'message' => "Cannot send notification. Driver is either offline or doesn't have active booking",
            ], 409);
        }

        Broadcast::event(new BookingUpdateEvent(
            $driverState['booking']['booking_id'],
            'arrived_notification',
        ));

        return response()->json([
            'code' => 'Customer_Notified',
            'message' => 'The customer was notified successfully.',
        ], 200);
    }
}

