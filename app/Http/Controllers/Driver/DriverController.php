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

class DriverController extends Controller
{
    public function goOnline(GoOnlineRequest $request, DriverSettings $settings)
    {
        $validated = $request->validated();
        $user = auth('api')->user()->load(['driverProfile.driverApplications' => function ($query) {
            $query->where('status', 'approved');
        }, 'driverProfile.credit']);

        $vehicle = Vehicle::with('driverService.driverProfile')->findOrFail($validated['vehicle_id']);
        try {
            DriverLogic::validateGoOnline($user, $vehicle);
        } catch (ServiceException $e) {
            return response()->json([
                'code' => $e->errorCode,
                'message' => $e->detailMessage,
                'data' => $e->data,
            ], $e->status);
        }

        return DriverLogic::withLock($user->id, function () use ($user, $validated, $settings, $vehicle) {
            $driverState = RedisJson::get(DriverLogic::getJsonStateKey($user->id));
            if ($user->driverProfile->credit->balance < $settings->MinimumDriverBalance) {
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

            $pipe = Redis::pipeline();
            $pipe->zrem(DriverLogic::getGeoKey('two-wheels'), $user->id);
            $pipe->zrem(DriverLogic::getGeoKey('four-wheels'), $user->id);
            $pipe->geoadd(
                DriverLogic::getGeoKey($vehicle->driverService->service_type),
                $validated['longitude'],
                $validated['latitude'],
                $user->id
            );
            $pipe->exec();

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

            return response()->json([
                'code' => 'Driver_Online',
                'message' => 'The driver is now online. Ready to receive bookings',
            ], 200);
        });
    }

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

            if ($driverState['status'] === 'available') {
                Redis::expire(DriverLogic::getJsonStateKey($user->id), 600);
            } else {
                Redis::persist(DriverLogic::getJsonStateKey($user->id));
            }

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
                'driver_profile_id' => $user->driverProfile->id,
                'booking_accepted_at' => now(),
            ]);

            $driverState['status'] = 'occupied';
            $driverState['booking']['booking_id'] = $bookingID;
            $driverState['booking']['customer_name'] = $bookingState['meta']['customer_name'] ?? null;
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
                    'user_id' => $booking->customerProfile->user_id,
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

    public function getBookingHistory()
    {
        $user = auth('api')->user()->load('driverProfile');

        $bookings = $user->driverProfile->bookings()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return DriverBookingResource::collection($bookings);
    }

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
