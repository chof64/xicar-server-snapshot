<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class FareSettings extends Settings
{
    public float $twoWheelsBaseFare = 20.0;
    public float $twoWheelsMinimumFare = 44.0;
    public float $twoWheelsRateBelow8Km = 16.0;
    public float $twoWheelsRateAbove8Km = 20.0;
    public float $twoWheelsRatePerMinute = 0.0;

    public float $fourWheelsBaseFare = 50.0;
    public float $fourWheelsMinimumFare = 70.0;
    public float $fourWheelsRateBelow8Km = 20.0;
    public float $fourWheelsRateAbove8Km = 30.0;
    public float $fourWheelsRatePerMinute = 2.0;

    public float $surgeMultiplier = 1.0;
    public float $extraFee = 0.0;

    public static function group(): string
    {
        return 'fare';
    }
}
