<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use App\Http\Requests\LocationRequest;
use Illuminate\Support\Facades\Broadcast;
use App\Events\DriverLocationUpdated;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\RedisKeys\DriverKeys;
use App\RedisKeys\BookingKeys;

class DriverController extends Controller
{
    private const ACTIVE_WINDOW_SECONDS = 30;

    public function goOnline(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($validated, $driverID) {
                $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

                if (!empty($driverState) && $driverState['lastSeen'] < now()->subSeconds(self::ACTIVE_WINDOW_SECONDS)->timestamp) {
                    return response()->json([
                        'code' => 'Already_Online',
                        'message' => 'Driver is already online',
                    ], 409);
                }

                $pipe = Redis::pipeline();
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    "status" => "available",
                    "latitude" => $validated['latitude'],
                    "longitude" => $validated['longitude'],
                    "last_seen" => now()->timestamp,
                ]);
                $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                $pipe->geoadd(
                    DriverKeys::getGeoKey(),
                    $validated['longitude'],
                    $validated['latitude'],
                    $driverID
                );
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

                if ($driverState['status'] != 'available') {
                    return response()->json([
                        'code' => 'Driver_Busy',
                        'message' => 'Driver is still busy. Cannot go offline',
                    ], 409);
                }

                $pipe = Redis::pipeline();
                $pipe->del(DriverKeys::getStateKey($driverID));
                $pipe->zrem(DriverKeys::getGeoKey(), $driverID);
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

                $pipe = Redis::pipeline();
                $pipe->hset(DriverKeys::getStateKey($driverID), [
                    "latitude" => $validated['latitude'],
                    "longitude" => $validated['longitude'],
                    "last_seen" => now()->timestamp,
                ]);
                $pipe->expire(DriverKeys::getStateKey($driverID), 600);
                $pipe->geoadd(
                    DriverKeys::getGeoKey(),
                    $validated['longitude'],
                    $validated['latitude'],
                    $driverID
                );
                $pipe->exec();

                Broadcast::event(new DriverLocationUpdated(
                    $driverID,
                    $validated['latitude'],
                    $validated['longitude']
                ));
                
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
        // $user = $request->user();
        // $driverID = $user['user_id'];

        // try {
        //     return Cache::lock(BookingKeys::getLockKey($bookingID), 10)->block(3, function () use ($bookingID, $driverID) {

        //     });
        // }

        // $driver = Redis::hgetall("driver:data:{$driverID}:state");
        // if (empty($driver)) {
        //     return response()->json([
        //         'code' => 'Missing_Driver_State',
        //         'message' => 'The current driver state is missing',
        //     ], 404);
        // }

        // if ($driver['status'] != 'notified') {
        //     return response()->json([
        //         'code' => 'Invalid_Driver_State',
        //         'message' => 'The current driver was not assigned',
        //     ], 409);
        // }

        // $state = Redis::hgetall("booking_match:{$bookingID}");
        // if (empty($state)) {
        //     return response()->json([
        //         'code' => 'Missing_Booking',
        //         'message' => 'The requested booking is missing',
        //     ], 404);
        // }

        // if ($state['current_driver'] != $driverID) {
        //     return response()->json([
        //         'code' => 'Driver_Mismatch',
        //         'message' => 'The requested booking has different assigned driver',
        //     ], 409);
        // }

        // if ($state['status'] != 'offered') {
        //     return response()->json([
        //         'code' => 'Invalid_Booking_State',
        //         'message' => 'The requested booking is not available',
        //     ], 409);
        // }

        // do something
    }
}
