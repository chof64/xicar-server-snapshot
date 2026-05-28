<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use App\Http\Requests\LocationRequest;
use Illuminate\Support\Facades\Broadcast;
use App\Events\DriverLocationUpdated;

class DriverController extends Controller
{
    public function goOnline(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        Redis::pipeline(function ($pipe) use ($driverID, $validated) {
            $pipe->hset("driver:data:{$driverID}:state", [
                "status" => "available",
                "latitude" => $validated['latitude'],
                "longitude" => $validated['longitude'],
                "last_seen" => now()->timestamp,
            ]);

            $pipe->geoadd(
                "driver:indexed:geo",
                $validated['longitude'],
                $validated['latitude'],
                $driverID
            );
        });

        return response()->json([
            'code' => 'Driver_Online',
            'message' => `The driver is now online. Ready to receive bookings`,
            'user_id' => $driverID,
        ], 200);
    }

    public function goOffline(Request $request)
    {
        $user = $request->user();
        $driverID = $user['user_id'];

        Redis::pipeline(function ($pipe) use ($driverID) {
            $pipe->hdel("driver:data:{$driverID}:state");
            $pipe->zrem("driver:indexed:geo", $driverID);
        });

        return response()->json([
            'code' => 'Driver_Offline',
            'message' => 'The driver is now offline.',
        ], 200);
    }

    public function updateLocation(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];

        Redis::pipeline(function ($pipe) use ($driverID, $validated) {
            $pipe->hset("driver:data:{$driverID}:state", [
                "latitude" => $validated['latitude'],
                "longitude" => $validated['longitude'],
                "last_seen" => now()->timestamp,
            ]);

            $pipe->expire("driver:data:{$driverID}:state", 600);

            $pipe->geoadd(
                "driver:indexed:geo",
                $validated['longitude'],
                $validated['latitude'],
                $driverID
            );
        });

        Broadcast::event(new DriverLocationUpdated(
            $driverID,
            $validated['latitude'],
            $validated['longitude']
        ));

        return response()->json([
            'code' => 'Location_Updated',
            'message' => `The driver's location has been updated`,
        ], 200);
    }
}
