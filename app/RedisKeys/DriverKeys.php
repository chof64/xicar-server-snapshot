<?php

namespace App\RedisKeys;

class DriverKeys
{
    public static function getLockKey(string $driverID): string
    {
        return "lock:driver:{$driverID}";
    }

    public static function getStateKey(string $driverID): string
    {
        return "driver:data:{$driverID}:state";
    }

    public static function getGeoKey(): string
    {
        return 'driver:indexed:geo';
    }

    public static function getOnlineZSetKey(): string
    {
        return 'driver:online:zset';
    }
}
