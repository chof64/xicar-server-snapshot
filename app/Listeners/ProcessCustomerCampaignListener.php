<?php

namespace App\Listeners;

use App\Enums\CampaignTrigger;
use App\Events\CustomerRegisteredEvent;
use App\Facades\CampaignService;

class ProcessCustomerCampaignListener
{
    public function handle(CustomerRegisteredEvent $event): void
    {
        CampaignService::processTrigger(
            $event->customerProfile->user,
            $event->customerProfile,
            CampaignTrigger::CustomerRegistration->value,
        );
    }
}
