<?php

namespace App\Enums;

enum CampaignTrigger: string
{
    case DriverLogin = 'driver_login';
    case CustomerLogin = 'customer_login';
    case DriverRegistration = 'driver_registration';
    case CustomerRegistration = 'customer_registration';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
