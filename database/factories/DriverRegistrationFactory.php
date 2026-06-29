<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => fake()->uuid(),
            'driver_license_number' => fake(),
            'ltfrb_case_number' => fake(),
            'home_address' => fake()->address(),
            'city' => fake()->city(),
            'province' => fake()->state(),
            'zip_code' => fake()->postcode(),
            'vehicle_type' => fake(),
            'license_plate_number' => fake(),
            'vehicle_color' => fake(),
            'body_number' => fake(),
            'vehicle_registration_date' => fake()->dateTime(),
            'rating' => fake()->numberBetween(1, 5),
        ];
    }
}
