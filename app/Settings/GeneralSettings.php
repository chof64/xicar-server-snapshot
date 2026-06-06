<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    
    public int $BookingSearchTimeoutSeconds;
    public int $LastSeenActiveWindowSeconds;
    public array $BookingSearchRadii;
    public int $BookingSearchMaxRetry;


    public static function group(): string
    {
        return 'general';
    }
}