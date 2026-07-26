<?php

namespace Database\Seeders\System;

use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('settings')->insertOrIgnore([
            $this->createSettings('general', 'MaintenanceMode', false),
            $this->createSettings('general', 'MinimumDriverAppVersion', '1.0.0'),
            $this->createSettings('general', 'MinimumUserAppVersion', '1.0.0'),
            $this->createSettings('general', 'BookingRateTimeWindow', 30),

            $this->createSettings('driver', 'BookingSearchTimeoutSeconds', 15),
            $this->createSettings('driver', 'LastSeenActiveWindowSeconds', 30),
            $this->createSettings('driver', 'BookingSearchRadii', [1000, 2000, 3000, 4000, 5000]),
            $this->createSettings('driver', 'BookingSearchMaxRetry', 10),
            $this->createSettings('driver', 'BookingCommissionRate', 0.15),
            $this->createSettings('driver', 'MinimumDriverBalance', 50.00),
            $this->createSettings('driver', 'MaxVehicleCount', 2),
        ]);
    }

    public function createSettings(string $group, string $name, $payload)
    {
        return [
            'group' => $group,
            'name' => $name,
            'payload' => json_encode($payload),
            'locked' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
