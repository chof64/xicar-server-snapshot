<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CreditCampaign;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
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

        

        // 

        $this->call([
            AdminRoleSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
