<?php

namespace App\Services\Resolvers\Driver;
use App\Services\Resolvers\ContextResolverInterface;
use App\Facades\CampaignService;
use App\Enums\CampaignTrigger;

class DriverCampaignResolver implements ContextResolverInterface
{
    public function resolve($user): array
    {
        if (!$user->driverProfile) {
            return [];
        }

        return CampaignService::processTrigger(
            $user,
            $user->driverProfile,
            CampaignTrigger::DriverLogin->value,  
        );
    }
}
