<?php

namespace App\Services\Resolvers\Customer;

use App\Services\Resolvers\ContextResolverInterface;
use App\Facades\RedisJson;
use App\Facades\CustomerLogic;
use App\Facades\BookingLogic;
use App\Models\Booking;

class CustomerBookingResolver implements ContextResolverInterface
{
    public function resolve($user): ?array
    {
        $customerID = $user->id;

        $customerState = RedisJson::get(CustomerLogic::getJsonStateKey($customerID));
        if (!empty($customerState['booking_id'])) {
            $bookingState = RedisJson::get(BookingLogic::getJsonStateKey($customerState['booking_id']));
            if (!empty($bookingState)) {
                return array_merge(['booking_id' => $customerState['booking_id']], $bookingState);
            }
        }
        
        return null;
    }
}
