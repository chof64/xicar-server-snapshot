<?php

namespace App\Enums;

enum ReportType: string
{
    // Booking service
    case BookingIssue = 'booking_issue';
    case DriverIssue  = 'driver_issue';
    case VehicleIssue = 'vehicle_issue';
    

    // General
    case Others = 'others';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}