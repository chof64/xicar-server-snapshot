<?php

namespace App\Services\Resolvers\Driver;

use App\Facades\RedisJson;
use App\Facades\DriverLogic;
use App\Facades\BookingLogic;
use App\Services\Resolvers\ContextResolverInterface;

class DriverDutyResolver implements ContextResolverInterface
{
    public function resolve($user): ?array
    {
        $driverID = $user->id;

        $driverState = RedisJson::get(DriverLogic::getJsonStateKey($driverID));
        if (!empty($driverState)) {
            $bookingData = null;
            if (!empty($driverState['booking']['booking_id'])) {
                $bookingID = $driverState['booking']['booking_id'];
                $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($bookingID));
                
                $bookingData = array_merge(['booking_id' => $bookingID], $bookingState ?? []);
            }
            return [
                'is_online' => true,
                'status' => $driverState['status'],
                'vehicle_id' => $driverState['vehicle_id'] ?? null,
                'location' => $driverState['location'] ?? null,
                'active_booking' => $bookingData,
            ];
        }

        return null;
    }
}