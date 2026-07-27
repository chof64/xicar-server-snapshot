<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\CustomerData\CustomerProfile;

class CustomerRegisteredEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public CustomerProfile $customerProfile,
    ) {}
}
