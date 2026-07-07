<?php

namespace Database\Seeders\Test;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            AppealSeeder::class,
            BookingSeeder::class,
            DriverRegistrationSeeder::class,
            RatingSeeder::class,
            ReportSeeder::class,
        ]);
    }
}
