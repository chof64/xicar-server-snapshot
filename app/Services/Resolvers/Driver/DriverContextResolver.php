<?php

namespace App\Services\Resolvers\Driver;

use App\Services\Resolvers\AppConfigResolver;

class DriverContextResolver
{
    public function __construct(
        private DriverApplicationResolver $applicationResolver,
        private DriverDutyResolver $dutyResolver,
        private AppConfigResolver $appResolver,
        private DriverCampaignResolver $campaignResolver,
    ){}

    public function resolve($user): array
    {
        return [
            'app_config' => $this->appResolver->resolve($user),
            'driver_application_status' => $this->applicationResolver->resolve($user),
            'duty_status' => $this->dutyResolver->resolve($user),
            'login_rewards' => $this->campaignResolver->resolve($user),
        ];
    }
}
