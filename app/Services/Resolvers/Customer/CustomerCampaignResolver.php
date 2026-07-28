<?php

namespace App\Services\Resolvers\Customer;
use App\Services\Resolvers\ContextResolverInterface;
use App\Facades\CampaignService;
use App\Enums\CampaignTrigger;

class CustomerCampaignResolver implements ContextResolverInterface
{
    public function resolve($user): array
    {
        if (!$user->customerProfile) {
            return [];
        }

        return CampaignService::processTrigger(
            $user,
            $user->customerProfile,
            CampaignTrigger::CustomerLogin->value,  
        );
    }
}
