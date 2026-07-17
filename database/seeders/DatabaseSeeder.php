<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\CreditCampaign;
use Illuminate\Database\Seeder;
use Database\Seeders\System\SystemSeeder;
use Database\Seeders\Test\TestSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        //

        $this->call([
            SystemSeeder::class,
            // TestSeeder::class,
        ]);
    }
}
