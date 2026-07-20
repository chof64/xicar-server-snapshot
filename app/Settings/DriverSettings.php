<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class DriverSettings extends Settings
{
    public int $BookingSearchTimeoutSeconds;
    public int $LastSeenActiveWindowSeconds;
    public array $BookingSearchRadii;
    public int $BookingSearchMaxRetry;
    public float $BookingCommissionRate;
    public float $MinimumDriverBalance;
    public int $MaxVehicleCount;

    public static function group(): string
    {
        return 'driver';
    }
}
