<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use App\Http\Requests\LocationRequest;
use Illuminate\Support\Facades\Broadcast;
use App\Events\DriverLocationUpdated;
use App\Http\Requests\DriverProfileRequest;
use App\Models\DriverProfile;
use App\Models\Attachment;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\RedisKeys\DriverKeys;

class DriverController extends Controller
{
    public function goOnline(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        try {
            return Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($validated, $driverID) {
                $driverState = Redis::hgetall(DriverKeys::getStateKey($driverID));

                if (!empty($driverState)) {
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

    public function createProfile(DriverProfileRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];
        $validated['user_id'] = $driverID;
        
        DB::transaction(function () use ($validated, $driverID) {
            $driverProfile = DriverProfile::create($validated);
            $driverProfile->driverApplication()->create();

            Attachment::saveAttachment(
                $driverProfile,
                $validated['profile_picture_attachment'],
                "image/{$driverID}",
                'profile_picture',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['driver_license_attachment'],
                "image/{$driverID}/documents",
                'driver_license',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['license_plate_attachment'],
                "image/{$driverID}/documents",
                'license_plate',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['vehicle_photo_attachment'],
                "image/{$driverID}/documents",
                'vehicle_photo',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['ltfrb_franchise_attachment'],
                "image/{$driverID}/documents",
                'ltfrb_franchise',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['orcr_attachment'],
                "image/{$driverID}/documents",
                'orcr',
            );
        });

        return response()->json([
            'code' => 'Profile_Updated',
            'message' => "The driver's profile has been updated",
        ], 200);
    }

    public function getProfileCard(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.driverApplication')->find($user['user_id']);
        $driverProfile = $user->driverProfile;
        $driverApplication = $driverProfile?->driverApplication ?? null;
        return response()->json([
            'data' => $driverProfile ? [
                'user_id' => $user->user_id,
                'name' => "{$user->first_name} {$user->last_name}",
                'rating' => $driverProfile->rating,
                'plate' => $driverProfile->license_plate_number,
                'body' => $driverProfile->body_number,
                'color' => $driverProfile->vehicle_color,
                'type' => $driverProfile->vehicle_type,
                'status' => $driverApplication->status,
            ] : null,
        ], 200);
    }

    public function acceptBooking(string $bookingID, Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        $driver = Redis::hgetall("driver:data:{$driverID}:state");
        if (empty($driver)) {
            return response()->json([
                'code' => 'Missing_Driver_State',
                'message' => 'The current driver state is missing',
            ], 404);
        }

        if ($driver['status'] != 'notified') {
            return response()->json([
                'code' => 'Invalid_Driver_State',
                'message' => 'The current driver was not assigned',
            ], 409);
        }

        $state = Redis::hgetall("booking_match:{$bookingID}");
        if (empty($state)) {
            return response()->json([
                'code' => 'Missing_Booking',
                'message' => 'The requested booking is missing',
            ], 404);
        }

        if ($state['current_driver'] != $driverID) {
            return response()->json([
                'code' => 'Driver_Mismatch',
                'message' => 'The requested booking has different assigned driver',
            ], 409);
        }

        if ($state['status'] != 'offered') {
            return response()->json([
                'code' => 'Invalid_Booking_State',
                'message' => 'The requested booking is not available',
            ], 409);
        }

        // do something
    }
}
