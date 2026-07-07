<?php

namespace Database\Seeders\System;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CreditCampaign;

class SystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        CreditCampaign::firstOrCreate(
            [
                'name' => 'Beta Test Reward',
                'target_role' => 'driver',
            ],
            [
                'amount' => 1500.00,
                'trigger_type' => 'signup',
                'starts_at' => now(),
                'ends_at' => now()->addDays(14),
            ]
        );

        $this->call([
            AdminRoleSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
