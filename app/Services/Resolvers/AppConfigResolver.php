<?php

namespace App\Services\Resolvers;

use App\Settings\GeneralSettings;

class AppConfigResolver implements ContextResolverInterface
{
    public function __construct(private GeneralSettings $settings) {}

    public function resolve($user): array
    {
        return [
            'maintenance_mode' => $this->settings->MaintenanceMode,
            'min_customer_version' => $this->settings->MinimumUserAppVersion,
            'min_driver_version' => $this->settings->MinimumDriverAppVersion,
        ];
    }
}