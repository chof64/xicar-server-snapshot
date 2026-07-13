<?php

namespace App\Http\Controllers;

use App\Events\BookingAcceptedEvent;
use App\Events\BookingUpdateEvent;
use App\Events\CustomerMessageEvent;
use App\Events\DriverLocationUpdatedEvent;
use App\Http\Requests\LocationRequest;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\DriverBookingResource;
use App\Jobs\OfferToNextDriverJob;
use App\Models\Booking;
use App\Models\Credit;
use App\Models\Rating;
use App\Models\User;
use App\RedisKeys\BookingKeys;
use App\RedisKeys\CustomerKeys;
use App\RedisKeys\DriverKeys;
use App\Settings\GeneralSettings;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\URL;

class DriverController extends Controller
{
    public function goOnline(LocationRequest $request, GeneralSettings $settings)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($validated, $driverID, $settings) {
                $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

                if (! empty($driverState) && $driverState['last_seen']) {
                    return response()->json([
                        'code' => 'Already_Online',
                        'message' => 'Driver is already online.',
                        'user_id' => $driverID,
                    ], 200);
                }

                $credit = Credit::where('user_id', $driverID)->first();
                if ($credit->balance < $settings->MinimumDriverBalance) {
                    return response()->json([
                        'code' => 'Insufficient_Balance',
                        'message' => 'Your balance is too low to go online. Please top up your account.',
                    ], 403);
                }

                $driverData = User::with([
                    'driverProfile.profilePictureAttachment',
                    'driverProfile.driverServiceTypes.serviceType'
                ])->find($driverID);

                $profile = $driverData->driverProfile;
                $name = $driverData->first_name . ' ' . $driverData->last_name;
                $rating = $profile ? (string) ($profile->rating ?? 5.0) : '5.0';
                $plate = $profile ? (string) ($profile->license_plate_number ?? 'N/A') : 'N/A';

                $vehicleType = 'N/A';
                if ($profile && $profile->driverServiceTypes->isNotEmpty()) {
                    $vehicleType = $profile->driverServiceTypes->map(function ($dst) {
                        return $dst->serviceType ? $dst->serviceType->name : '';
                    })->filter()->implode(', ') ?: 'N/A';
                }

                $profilePictureUrl = '';
                if ($profile && $profile->profilePictureAttachment) {
                    $profilePictureUrl = route('admin.driver.registration.attachment', ['id' => $profile->profilePictureAttachment->id]);
                } else {
                    $profilePictureUrl = "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=0D8ABC&color=fff";
                }

                $pipe = Redis::pipeline();
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    'status' => 'available',
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'last_seen' => now()->timestamp,
                    'booking' => '',
                    'name' => $name,
                    'rating' => $rating,
                    'plate' => $plate,
                    'vehicle_type' => $vehicleType,
                    'profile_picture' => $profilePictureUrl,
                    'customer_name' => '',
                ]);
                $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                $pipe->geoadd(
                    DriverKeys::getGeoKey(),
                    $validated['longitude'],
                    $validated['latitude'],
                    $driverID
                );
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->timestamp, $driverID);
                $pipe->exec();

                return response()->json([
                    'code' => 'Driver_Online',
                    'message' => 'The driver is now online. Ready to receive bookings',
                    'user_id' => $driverID,
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function goOffline(Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($driverID) {
                $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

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
                $pipe->del(DriverKeys::getStateKey($driverID));
                $pipe->zrem(DriverKeys::getGeoKey(), $driverID);
                $pipe->zrem(DriverKeys::getOnlineZSetKey(), $driverID);
                $pipe->exec();

                return response()->json([
                    'code' => 'Driver_Offline',
                    'message' => 'The driver is now offline.',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function updateLocation(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($validated, $driverID) {
                $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

                if (empty($driverState)) {
                    return response()->json([
                        'code' => 'Driver_Offline',
                        'message' => 'Cannot update location. Driver is offline',
                    ], 409);
                }

                $shouldExpire = $driverState['status'] === 'available';

                $pipe = Redis::pipeline();
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'last_seen' => now()->timestamp,
                ]);

                if ($shouldExpire) {
                    $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                } else {
                    $pipe->persist(DriverKeys::getStateKey($driverID));
                }

                $pipe->geoadd(
                    DriverKeys::getGeoKey(),
                    $validated['longitude'],
                    $validated['latitude'],
                    $driverID
                );

                $zsetScore = $shouldExpire ? now()->timestamp : now()->addHours(24)->timestamp;
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), $zsetScore, $driverID);
                $pipe->exec();

                if (! empty($driverState['booking'] && $driverState['status'] === 'occupied')) {
                    Broadcast::event(new DriverLocationUpdatedEvent(
                        $driverState['booking'],
                        $validated['latitude'],
                        $validated['longitude']
                    ));
                }

                return response()->json([
                    'code' => 'Location_Updated',
                    'message' => "The driver's location has been updated",
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function acceptBooking(string $bookingID, Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($bookingID, $driverID) {
                $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));
                if (empty($driver) || $driver['status'] !== 'notified') {
                    return response()->json([
                        'code' => 'Invalid_Driver',
                        'message' => 'The current driver is at invalid state',
                    ], 409);
                }

                $state = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
                if (empty($state) || $state['current_driver'] !== $driverID || $state['status'] != 'offered') {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => 'The requested booking is at invalid state',
                    ], 404);
                }

                $booking = Booking::with('customer')->find($bookingID);
                $booking->update([
                    'status' => 'in_progress',
                    'driver_id' => $driverID,
                ]);

                $customerName = '';
                if ($booking->customer) {
                    $customerName = $booking->customer->first_name . ' ' . $booking->customer->last_name;
                }

                $driverData = User::with('driverProfile')->find($driverID);

                $pipe = Redis::pipeline();
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    'status' => 'occupied',
                    'booking' => $bookingID,
                    'customer_name' => $customerName,
                ]);
                $pipe->persist(DriverKeys::getStateKey($driverID));
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->addHours(24)->timestamp, $driverID);
                $pipe->hset(BookingKeys::getBookingKey($bookingID), [
                    'status' => 'on_the_way',
                ]);
                $pipe->exec();

                $signedUrl = URL::temporarySignedRoute(
                    'driver.profile-picture.signed',
                    now()->addHours(2),
                    ['driverID' => $driverID]
                );

                Broadcast::event(new BookingAcceptedEvent(
                    $booking,
                    $driverData,
                    $driver['latitude'],
                    $driver['longitude'],
                    $signedUrl,
                ));

                return response()->json([
                    'code' => 'Booking_Accepted',
                    'message' => 'The booking has been accepted successfully.',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function declineBooking(string $bookingID, Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($driverID, $bookingID) {
                $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));
                if (empty($driver) || $driver['status'] !== 'notified') {
                    return response()->json([
                        'code' => 'Invalid_Driver',
                        'message' => 'The current driver is at invalid state',
                    ], 409);
                }

                $bookingID = $driver['booking'];
                $state = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
                if (empty($state)) {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => 'The current booking is at invalid state',
                    ], 409);
                }

                $declinedDrivers = json_decode($state['declined_drivers']);
                $declinedDrivers[] = $driverID;

                $pipe = Redis::pipeline();
                $pipe->hset(BookingKeys::getBookingKey($bookingID), [
                    'status' => 'searching',
                    'declined_drivers' => json_encode($declinedDrivers),
                    'current_driver' => '',
                ]);
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    'status' => 'available',
                    'booking' => '',
                    'customer_name' => '',
                ]);
                $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->timestamp, $driverID);
                $pipe->exec();

                $booking = Booking::find($bookingID);
                OfferToNextDriverJob::dispatch($booking);

                return response()->json([
                    'code' => 'Booking_Declined',
                    'message' => 'The booking has been declined successfully.',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function startTrip(Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($driverID) {
                $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));
                if (empty($driver) || $driver['status'] !== 'occupied') {
                    return response()->json([
                        'code' => 'Invalid_Driver',
                        'message' => 'The current driver is at invalid state',
                    ], 409);
                }

                $bookingID = $driver['booking'];

                $state = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
                if (empty($state) || $state['status'] !== 'on_the_way') {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => 'The current booking is at invalid state',
                    ], 409);
                }

                Redis::hset(BookingKeys::getBookingKey($bookingID), [
                    'status' => 'trip_started',
                ]);

                Broadcast::event(new BookingUpdateEvent($bookingID, 'trip_started'));

                return response()->json([
                    'code' => 'Trip_Started',
                    'message' => 'The trip has been started.',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function cancelTrip(Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($driverID) { 
                $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));
                if (empty($driver) || $driver['status'] !== 'occupied') {
                    return response()->json([
                        'code' => 'Invalid_Driver',
                        'message' => 'The current driver is at invalid state',
                    ], 409);
                }

                $bookingID = $driver['booking'];

                $state = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
                if (empty($state) || in_array($state['status'], ['searching', 'notified', 'completed'])) {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => 'The current booking is at invalid state',
                    ], 409);
                }

                $booking = Booking::find($bookingID);

                DB::transaction(function () use ($booking) {
                    $booking->update([
                        'status' => 'cancelled',
                        'cancelled_by' => 'driver',
                    ]);
                    $booking->payment->update(['status'=> 'cancelled']);
                });

                $pipe = Redis::pipeline();
                $pipe->hset(BookingKeys::getBookingKey($bookingID), [
                    'status' => 'trip_cancelled',
                ]);
                $pipe->expire(BookingKeys::getBookingKey($bookingID), 600);
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    'status' => 'available',
                    'booking' => '',
                    'customer_name' => '',
                ]);
                $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->timestamp, $driverID);
                $pipe->expire(CustomerKeys::getStateKey($booking->customer_id), 600);
                $pipe->exec();

                Broadcast::event(new BookingUpdateEvent($bookingID, 'trip_cancelled'));

                return response()->json([
                    'code' => 'Trip_Cancelled',
                    'message' => 'The trip has been cancelled.',
                ], 200);
            });
        } catch (LockTimeoutException $e) { 
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function endTrip(Request $request, GeneralSettings $settings)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($driverID, $settings) {
                $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));
                if (empty($driver) || $driver['status'] !== 'occupied') {
                    return response()->json([
                        'code' => 'Invalid_Driver',
                        'message' => 'The current driver is at invalid state',
                    ], 409);
                }

                $bookingID = $driver['booking'];

                $state = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
                if (empty($state) || $state['status'] !== 'trip_started') {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => 'The current booking is at invalid state',
                    ], 409);
                }

                $booking = Booking::find($bookingID);
                $commissionFee = $booking->fare * $settings->BookingCommissionRate;

                $driverModel = User::find($driverID);

                DB::transaction(function () use ($driverModel, $driverID, $booking, $commissionFee) {
                    $booking->update([
                        'status' => 'completed',
                        'completed_at' => now(),
                    ]);
                    $booking->payment->update(['status' => 'completed']);
                    $driverModel->credit->deduct($commissionFee, 'commission', $booking);
                    $booking->ratings()->create([
                        'user_id' => $booking->customer_id,
                        'rating' => 5.0,
                        'is_default' => true,
                    ]);
                    $newAvg = Rating::whereHasMorph('rateable', [Booking::class],
                        fn ($q) => $q->where('driver_id', $driverID)
                    )->avg('rating');
                    $driverModel->driverProfile->update(['rating' => round($newAvg, 2)]);
                });

                $pipe = Redis::pipeline();
                $pipe->hset(BookingKeys::getBookingKey($bookingID), [
                    'status' => 'trip_ended',
                ]);
                $pipe->expire(BookingKeys::getBookingKey($bookingID), 600);
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    'status' => 'available',
                    'booking' => '',
                    'customer_name' => '',
                ]);
                $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->timestamp, $driverID);
                $pipe->expire(CustomerKeys::getStateKey($booking->customer_id), 600);
                $pipe->exec();

                Broadcast::event(new BookingUpdateEvent($bookingID, 'trip_ended'));

                return response()->json([
                    'code' => 'Trip_Ended',
                    'message' => 'The trip has been ended.',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function driverArrived(Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($driverID) {
                $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));
                if (empty($driver) || $driver['status'] !== 'occupied') {
                    return response()->json([
                        'code' => 'Invalid_Driver',
                        'message' => 'The current driver is at invalid state',
                    ], 409);
                }

                $bookingID = $driver['booking'];

                $state = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
                if (empty($state) || $state['status'] !== 'on_the_way') {
                    return response()->json([
                        'code' => 'Invalid_Booking',
                        'message' => 'The current booking is at invalid state',
                    ], 409);
                }

                Broadcast::event(new BookingUpdateEvent($bookingID, 'driver_arrived'));

                return response()->json([
                    'code' => 'Customer_Notified',
                    'message' => 'The customer was notified successfully.',
                ], 200);
            });
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code' => 'Driver_State_Busy',
                'message' => 'Driver state is currently being updated. Please try again.',
            ], 409);
        }
    }

    public function getBookingHistory(Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        $bookings = Booking::where('driver_id', $driverID)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return DriverBookingResource::collection($bookings);
    }

    public function sendMessage(SendMessageRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

        if (empty($driverState) || empty($driverState['booking'])) {
            return response()->json([
                'code' => 'Invalid_Driver_Status',
                'message' => "Cannot send message. Driver is either offline or doesn't have active booking",
            ], 409);
        }

        Broadcast::event(new CustomerMessageEvent(
            $driverState['booking'],
            $validated['message'],
        ));

        return response()->json([
            'code' => 'Message_Sent',
            'message' => 'The message was sent successfully.',
        ], 200);
    }

    public function arrivedDestination(Request $request)
    {
        // $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

        if (empty($driverState) || empty($driverState['booking'])) {
            return response()->json([
                'code' => 'Invalid_Driver_Status',
                'message' => "Cannot send notification. Driver is either offline or doesn't have active booking",
            ], 409);
        }

        Broadcast::event(new BookingUpdateEvent(
            $driverState['booking'],
            'arrived_notification',
        ));

        return response()->json([
            'code' => 'Customer_Notified',
            'message' => 'The customer was notified successfully.',
        ], 200);
    }
}
