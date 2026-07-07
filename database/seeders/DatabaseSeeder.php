<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\CreditCampaign;
use Illuminate\Database\Seeder;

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
            // AppealSeeder::class,
            // BookingSeeder::class,
            // RatingSeeder::class,
            // DriverRegistrationSeeder::class,
            // RatingSeeder::class,
        ]);
    }
}
