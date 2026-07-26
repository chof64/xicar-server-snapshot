<?php

namespace App\Services;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class CustomerLogicService
{
    public function getLockKey(string $customerID): string
    {
        return "lock:customer:{$customerID}";
    }

    public function getJsonStateKey(string $customerID): string
    {
        return "customer:state:{$customerID}";
    }

    public function withLock(string $customerID, Closure $callback): mixed
    {
        try {
            return Cache::lock($this->getLockKey($customerID), 10)->block(3, $callback);
        } catch (LockTimeoutException $e) {
            return response()->json([
                'code'    => 'Customer_State_Busy',
                'message' => 'Customer state is currently being updated. Please try again.',
            ], 409);
        }
    }
}