<?php

namespace App\Services\Resolvers\Driver;
use App\Services\Resolvers\ContextResolverInterface;

class DriverApplicationResolver implements ContextResolverInterface
{
    public function resolve($user): array
    {
        $driverProfile = $user->driverProfile;
        if (!$driverProfile) {
            return [
                'status' => 'profile_incomplete',
                'can_go_online' => false,
            ];
        }

        $application = $driverProfile->driverApplications->firstWhere('status', 'approved')
            ?? $driverProfile->driverApplications->firstWhere('status', 'pending')
            ?? $driverProfile->driverApplications->firstWhere('status', 'rejected');
        $status = $application ? $application->status : 'unsubmitted';
        
        return [
            'status' => $status,
            'can_go_online' => ($status === 'approved'),
            'rejection_reason' => $status === 'rejected' ? $application->rejection_reason : null,
        ];
    }
}
