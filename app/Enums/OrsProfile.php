<?php

declare(strict_types=1);

namespace App\Enums;

enum OrsProfile: string
{
    case DrivingCar = 'driving-car';
    case DrivingHgv = 'driving-hgv';
    case CyclingRegular = 'cycling-regular';
    case CyclingRoad = 'cycling-road';
    case CyclingMountain = 'cycling-mountain';
    case CyclingElectric = 'cycling-electric';
    case FootWalking = 'foot-walking';
    case FootHiking = 'foot-hiking';
    case Wheelchair = 'wheelchair';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
