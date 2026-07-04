<?php

namespace App\RedisKeys;

class CustomerKeys
{
    public static function getLockKey(string $customerID): string
    {
        return "lock:customer:{$customerID}";
    }

    public static function getStateKey(string $customerID): string
    {
        return "customer:data:{$customerID}:state";
    }
}
