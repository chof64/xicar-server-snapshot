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

        // CreditCampaign::updateOrCreate(
        //     [
        //         'name' => 'Beta Test Reward',
        //         'target_role' => 'driver',
        //     ],
        //     [
        //         'amount' => 1500.00,
        //         'trigger_type' => 'driver_approval',
        //         'starts_at' => '2026-07-01 00:00:00',
        //         'ends_at' => '2026-07-31 23:59:59',
        //     ]
        // );

        $this->call([
            AdminRoleSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
