<?php

namespace App\Listeners;

use App\Events\DriverApprovedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\CampaignService;

class ProcessDriverCampaignListener
{
    /**
     * Create the event listener.
     */
    public function __construct(private CampaignService $campaignService)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(DriverApprovedEvent $event): void
    {
        //
    }
}
