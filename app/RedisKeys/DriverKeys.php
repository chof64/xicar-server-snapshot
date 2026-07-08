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

    /**
     * Sorted Set scored by last_seen timestamp.
     * ZCOUNT with a time window gives real-time active driver count
     * without needing cleanup jobs — stale entries fall out of the window naturally.
     */
    public static function getOnlineZSetKey(): string
    {
        return 'driver:online:zset';
    }
}
