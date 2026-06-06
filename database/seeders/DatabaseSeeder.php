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
        CreditCampaign::create([
            'name' => 'Beta Test Reward',
            'amount' => 1500.00,
            'trigger_type' => 'signup',
            'target_role' => 'driver',
            'starts_at' => now(),
            'ends_at' => now()->addDays(14),
        ]);
    }
}
