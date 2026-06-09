<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //$this->addIfMissing('general.BookingSearchTimeoutSeconds', 10);
        // $this->addIfMissing('general.LastSeenActiveWindowSeconds', 30);
        // $this->addIfMissing('general.BookingSearchRadii', [1000, 2000, 3000]);
        // $this->addIfMissing('general.BookingSearchMaxRetry', 10);
        // $this->addIfMissing('general.BookingCommissionRate', 0.15);
        // $this->addIfMissing('general.MinimumDriverBalance', 50.00);

        \DB::table('settings')->insertOrIgnore([
            $this->createSettings('general', 'BookingSearchTimeoutSeconds', 10),
            $this->createSettings('general', 'LastSeenActiveWindowSeconds', 30),
            $this->createSettings('general', 'BookingSearchRadii', [1000, 2000, 3000]),
            $this->createSettings('general', 'BookingSearchMaxRetry', 10),
            $this->createSettings('general', 'BookingCommissionRate', 0.15),
            $this->createSettings('general', 'MinimumDriverBalance', 50.00),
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
