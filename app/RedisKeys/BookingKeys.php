<?php

namespace App\RedisKeys;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class BookingKeys
{
    public static function getLockKey(string $bookingID): string
    {
        return "lock:booking:{$bookingID}";
    }

    public static function getJsonStateKey(string $bookingID): string
    {
        return "booking:state:{$bookingID}";
    }

    public static function withLock(string $bookingID, Closure $callback): mixed
    {
        try {
            return Cache::lock(static::getLockKey($bookingID), 10)->block(3, $callback);
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code'    => 'Booking_State_Busy',
                'message' => 'Booking state is currently being updated. Please try again.',
            ], 409);
        }
    }
}
