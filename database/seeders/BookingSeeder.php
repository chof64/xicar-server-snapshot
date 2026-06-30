<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure we have drivers first
        $drivers = User::where('role', 'driver')->get();
        if ($drivers->isEmpty()) {
            $this->call(DriverRegistrationSeeder::class);
            $drivers = User::where('role', 'driver')->get();
        }

        // 2. Create some customer users
        $customers = [];
        for ($i = 0; $i < 20; $i++) {
            $gender = fake()->randomElement(['male', 'female']);
            $customers[] = User::create([
                'user_id' => (string) Str::uuid(),
                'first_name' => fake()->firstName($gender),
                'middle_name' => fake()->lastName(),
                'last_name' => fake()->lastName(),
                'phone_number' => '+639' . fake()->numerify('#########'),
                'role' => 'customer',
                'status' => 'active',
            ]);
        }

        $statuses = ['completed', 'completed', 'completed', 'completed', 'cancelled', 'cancelled', 'no_driver_found'];
        $cancelledByOptions = ['user', 'driver'];

        // 3. Seed bookings for the last 30 days
        $now = now();
        for ($day = 30; $day >= 0; $day--) {
            $date = (clone $now)->subDays($day);

            // Random number of bookings per day (between 3 and 12)
            $bookingsCount = ($day === 0) ? 8 : fake()->numberBetween(3, 12);

            for ($i = 0; $i < $bookingsCount; $i++) {
                $customer = fake()->randomElement($customers);
                $driver = fake()->randomElement($drivers);

                // Determine status
                if ($day === 0 && $i < 2) {
                    // Seed a few active trips for today
                    $status = fake()->randomElement(['pending', 'in_progress']);
                } else {
                    $status = fake()->randomElement($statuses);
                }

                $createdAt = (clone $date)->setTime(fake()->numberBetween(6, 22), fake()->numberBetween(0, 59));

                $completedAt = null;
                $cancelledBy = null;

                if ($status === 'completed') {
                    $completedAt = (clone $createdAt)->addMinutes(fake()->numberBetween(15, 60));
                } elseif ($status === 'cancelled') {
                    $cancelledBy = fake()->randomElement($cancelledByOptions);
                }

                Booking::create([
                    'customer_id' => $customer->user_id,
                    'driver_id' => ($status === 'no_driver_found') ? null : $driver->user_id,
                    'pickup_latitude' => 14.5995 + fake()->randomFloat(4, -0.05, 0.05),
                    'pickup_longitude' => 120.9842 + fake()->randomFloat(4, -0.05, 0.05),
                    'pickup_place_id' => 'place_' . Str::random(10),
                    'dropoff_latitude' => 14.5995 + fake()->randomFloat(4, -0.05, 0.05),
                    'dropoff_longitude' => 120.9842 + fake()->randomFloat(4, -0.05, 0.05),
                    'dropoff_place_id' => 'place_' . Str::random(10),
                    'scheduled_at' => $createdAt,
                    'fare' => fake()->randomFloat(2, 80, 450),
                    'status' => $status,
                    'cancelled_by' => $cancelledBy,
                    'completed_at' => $completedAt,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}
