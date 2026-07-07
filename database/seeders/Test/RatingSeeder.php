<?php

namespace Database\Seeders\Test;

use App\Models\User;
use App\Models\Booking;
use App\Models\Rating;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            'Very safe driving and clean car!',
            'Polite driver, arrived on time.',
            'Smooth ride, highly recommended.',
            'Friendly driver and fast transit.',
            'A bit slow but safe.',
            'Car was a little hot but driver was nice.',
            'Awesome driver, very clean vehicle!',
            'Best ride experience so far!',
        ];

        // Fetch completed bookings that don't have ratings yet
        $bookings = Booking::where('status', 'completed')->get();

        foreach ($bookings as $booking) {
            $hasRating = $booking->ratings()->where('user_id', $booking->customer_id)->exists();
            if (!$hasRating) {
                $ratingVal = fake()->numberBetween(1, 5);
                $reviewText = ($ratingVal >= 4) ? fake()->randomElement($reviews) : 'Average ride experience.';

                $booking->ratings()->create([
                    'user_id' => $booking->customer_id,
                    'rating' => $ratingVal,
                    'review' => $reviewText,
                    'is_default' => false,
                ]);
            }
        }

        // Recalculate and update the driver profiles rating column
        $drivers = User::where('role', 'driver')->with('driverProfile')->get();
        foreach ($drivers as $driver) {
            if ($driver->driverProfile) {
                $avg = Rating::whereHasMorph('rateable', [Booking::class], function ($query) use ($driver) {
                    $query->where('driver_id', $driver->user_id);
                })->avg('rating');

                if ($avg) {
                    $driver->driverProfile->update(['rating' => round($avg, 2)]);
                }
            }
        }

        $this->command->info("Successfully seeded ratings for completed bookings and updated driver ratings!");
    }
}
