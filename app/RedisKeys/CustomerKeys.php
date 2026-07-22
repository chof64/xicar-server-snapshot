<?php

namespace App\RedisKeys;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class CustomerKeys
{
    public static function getLockKey(string $customerID): string
    {
        return "lock:customer:{$customerID}";
    }

    public static function getJsonStateKey(string $customerID): string
    {
        return "customer:state:{$customerID}";
    }

    public static function withLock(string $customerID, Closure $callback): mixed
    {
        try {
            return Cache::lock(static::getLockKey($customerID), 10)->block(3, $callback);
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code'    => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }
}
