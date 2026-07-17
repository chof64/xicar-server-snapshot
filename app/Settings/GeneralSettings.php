<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public bool $MaintenanceMode;
    public string $MinimumDriverAppVersion;
    public string $MinimumUserAppVersion;

    public static function group(): string
    {
        return 'general';
    }
}
