<?php

namespace App\Services;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class BookingLogicService
{
    public function getLockKey(string $bookingID): string
    {
        return "lock:booking:{$bookingID}";
    }

    public function getJsonStateKey(string $bookingID): string
    {
        return "booking:state:{$bookingID}";
    }

    public function withLock(string $bookingID, Closure $callback): mixed
    {
        try {
            return Cache::lock($this->getLockKey($bookingID), 10)->block(3, $callback);
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code'    => 'Booking_State_Busy',
                'message' => 'Booking state is currently being updated. Please try again.',
            ], 409);
        }
    }
}