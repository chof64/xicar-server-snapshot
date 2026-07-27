<?php

namespace App\Enums;

enum CampaignTrigger: string
{
    case DriverLogin = 'driver_login';
    case CustomerLogin = 'customer_login';
    case DriverApplicationApproval = 'driver_application_approval';
    case CustomerRegistration = 'customer_registration';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
