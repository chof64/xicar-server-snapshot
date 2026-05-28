<?php

namespace App\Services;
use App\Models\Booking;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Broadcast;
use App\Jobs\FindDriversJob;

class BookingService
{
    private static float $initialSearchRadius = 1;
    private static float $searchRadiusStep = 1;
    private static float $maxSearchRadius = 4;
    private static float $searchSecondsInterval = 5;
    private static float $inactivityThreshold = 20;

    public static function dispatchBooking($booking)
    {
        $booking_data = [
            "status" => "searching",
            "tries" => 1,
        ];

        Redis::hset("booking:{$booking->id}:state", $booking_data);
        Redis::expire("booking:{$booking->id}:state", 20);
        // Redis::hsetex("booking:{$booking->id}:state", 20, $booking_data);
        FindDriversJob::dispatch($booking);
    }

    public static function getRadius(int $tries): float
    {
        return min(
            self::$initialSearchRadius + ($tries - 1) * self::$searchRadiusStep,
            self::$maxSearchRadius 
        );
    }

    public static function getInterval(): float
    {
        return self::$searchSecondsInterval;
    }

    public static function getInactivity(): float
    {
        return self::$inactivityThreshold;
    }
}