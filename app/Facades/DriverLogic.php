<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Services\DriverLogicService;

/**
 * @method static void validateGoOnline(\App\Models\Auth\User $user, \App\Models\DriverData\Vehicle $vehicle)
 * @method static string getLockKey(string $driverID)
 * @method static string getJsonStateKey(string $driverID)
 * @method static string getGeoKey(string $serviceType)
 * @method static mixed withLock(string $driverID, \Closure $callback)
 * 
 * @see \App\Services\DriverLogicService
 */
class DriverLogic extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DriverLogicService::class;
    }
}
