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
        $driverId = $user['user_id'];

        Redis::pipeline(function ($pipe) use ($driverId, $validated) {
            $pipe->hset("driver:data:{$driverId}:state", [
                "status" => "online",
                "latitude" => $validated['latitude'],
                "longitude" => $validated['longitude'],
                "last_seen" => now()->timestamp,
            ]);

            $pipe->geoadd(
                "driver:indexed:geo",
                $validated['longitude'],
                $validated['latitude'],
                $driverId
            );

            $pipe->sadd("driver:indexed:available", $driverId);
        });

        return response()->json([
            'code' => 'Driver_Online',
            'message' => `The driver is now online. Ready to receive bookings`,
            'user_id' => $driverId,
        ], 200);
    }

    public function updateLocation(LocationRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverId = $user['user_id'];

        Redis::pipeline(function ($pipe) use ($driverId, $validated) {
            $pipe->hset("driver:data:{$driverId}:state", [
                "latitude" => $validated['latitude'],
                "longitude" => $validated['longitude'],
                "last_seen" => now()->timestamp,
            ]);

            $pipe->geoadd(
                "driver:indexed:geo",
                $validated['longitude'],
                $validated['latitude'],
                $driverId
            );
        });

        Broadcast::event(new DriverLocationUpdated(
            $driverId,
            $validated['latitude'],
            $validated['longitude']
        ));

        return response()->json([
            'code' => 'Location_Updated',
            'message' => `The driver's location has been updated`,
        ], 200);
    }
}
