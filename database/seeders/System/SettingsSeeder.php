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
            $this->createSettings('general', 'BookingSearchTimeoutSeconds', 10),
            $this->createSettings('general', 'LastSeenActiveWindowSeconds', 30),
            $this->createSettings('general', 'BookingSearchRadii', [1000, 2000, 3000]),
            $this->createSettings('general', 'BookingSearchMaxRetry', 10),
            $this->createSettings('general', 'BookingCommissionRate', 0.15),
            $this->createSettings('general', 'MinimumDriverBalance', 50.00),
            $this->createSettings('general', 'MaintenanceMode', false),
            $this->createSettings('general', 'MinimumDriverAppVersion', '1.0.0'),
            $this->createSettings('general', 'MinimumUserAppVersion', '1.0.0'),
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
