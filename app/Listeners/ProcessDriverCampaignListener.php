<?php

namespace App\Listeners;

use App\Events\DriverRegisteredEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Facades\CampaignService;
use App\Enums\CampaignTrigger;

class ProcessDriverCampaignListener
{
    public function handle(DriverRegisteredEvent $event): void
    {
        CampaignService::processTrigger(
            $event->driverProfile->user,
            $event->driverProfile,
            CampaignTrigger::DriverRegistration->value,
        );
    }
}
