<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\DriverData\DriverProfile;

class DriverApprovedEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public DriverProfile $driverProfile,
    ) {}
}
