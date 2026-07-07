<?php

namespace Database\Seeders\Test;

use App\Models\User;
use App\Models\DriverApplication;
use App\Models\Appeal;
use Illuminate\Database\Seeder;

class AppealSeeder extends Seeder
{
    public function run(): void
    {
        // Suspend 5 random drivers if they are not already suspended
        $driversToSuspend = User::where('role', 'driver')
            ->whereHas('driverProfile', function ($query) {
                $query->whereNull('suspended_until');
            })
            ->inRandomOrder()
            ->limit(5)
            ->get();

        foreach ($driversToSuspend as $user) {
            $days = fake()->numberBetween(3, 10);
            $until = now()->addDays($days);
            $reason = 'Multiple late trip cancellations without valid notification.';

            if ($user->driverProfile) {
                $user->driverProfile->update([
                    'suspended_until' => $until,
                    'suspension_reason' => $reason,
                ]);
            }

            // Create record in suspension histories table
            \App\Models\SuspensionHistory::create([
                'user_id' => $user->user_id,
                'reason' => $reason,
                'duration_days' => $days,
                'suspended_until' => $until,
            ]);

            // Make sure the application is approved
            if ($user->driverProfile && $user->driverProfile->driverApplication) {
                $user->driverProfile->driverApplication->update(['status' => 'approved']);
            }
        }

        // Make sure EVERY suspended user gets a pending appeal for debugging purposes
        $suspendedProfiles = \App\Models\DriverProfile::whereNotNull('suspended_until')
            ->where('suspended_until', '>', now())
            ->get();

        foreach ($suspendedProfiles as $profile) {
            $user = $profile->user;
            if ($user) {
                Appeal::updateOrCreate(
                    ['user_id' => $user->user_id, 'status' => 'pending'],
                    ['message' => "Dear Admin, I apologize for the cancellation issues. I would like to request that you unsuspend my account '{$user->first_name} {$user->last_name}' as soon as possible. Thank you!"]
                );
            }
        }

        $this->command->info("Seeded suspension and appeals for debugging successfully!");
    }
}
