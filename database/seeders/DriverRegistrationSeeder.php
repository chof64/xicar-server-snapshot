<?php

namespace Database\Seeders;

use App\Models\DriverApplication;
use App\Models\DriverProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DriverRegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds 50 driver registration records with Users, DriverProfiles, and DriverApplications.
     * Fields match what DriverApplicationResource exposes to Driver/Index.vue:
     *   - name           → first_name + last_name (from User)
     *   - contact_number → phone_number (from User)
     *   - submitted_at   → created_at (from DriverApplication)
     *   - status         → status (from DriverApplication)
     */
    public function run(): void
    {
        $vehicleTypes = ['sedan', 'suv', 'van', 'hatchback', 'pickup', 'coupe'];

        for ($i = 1; $i <= 50; $i++) {
            $gender = fake()->randomElement(['male', 'female']);

            // 1. Create User — fully dynamic via Faker
            $user = User::create([
                'user_id' => (string) Str::uuid(),
                'first_name' => fake()->firstName($gender),
                'middle_name' => fake()->lastName(),
                'last_name' => fake()->lastName(),
                'phone_number' => '+639' . fake()->numerify('#########'),
                'role' => 'driver',
                'status' => 'active',
            ]);

            // 2. Create Driver Profile — fully dynamic via Faker
            $driverProfile = DriverProfile::create([
                'user_id' => $user->user_id,
                'driver_license_number' => strtoupper(fake()->bothify('?##-##-######')),
                'ltfrb_case_number' => 'LTFRB-' . fake()->numerify('######'),
                'home_address' => fake()->buildingNumber() . ' ' . fake()->streetName(),
                'city' => fake()->city(),
                'province' => fake()->state(),
                'zip_code' => fake()->numberBetween(1000, 9999),
                'vehicle_type' => fake()->randomElement($vehicleTypes),
                'license_plate_number' => strtoupper(fake()->bothify('???-####')),
                'vehicle_color' => fake()->safeColorName(),
                'body_number' => fake()->numberBetween(1000, 9999),
                'vehicle_registration_date' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
            ]);

            // 3. Create Driver Application — all pending
            DriverApplication::create([
                'driver_profile_id' => $driverProfile->id,
                'status' => 'pending',
                'rejected_reason' => null,
            ]);
        }
    }
}
