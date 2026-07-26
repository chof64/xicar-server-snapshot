<?php

namespace App\Services\Resolvers\Customer;
use App\Services\Resolvers\AppConfigResolver;

class CustomerContextResolver
{
    public function __construct(
        private AppConfigResolver $appResolver,
        private CustomerBookingResolver $bookingResolver,
    ) {}

    public function resolve($user): array
    {
        return [
            'app_config' => $this->appResolver->resolve($user),
            'current_booking' => $this->bookingResolver->resolve($user),
        ];
    }
}
