<?php

namespace Database\Seeders\Test;

use App\Models\User;
use App\Models\Booking;
use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $reportTypes = [
            'unsafe_driving' => [
                'Driver was overspeeding and swerving frequently.',
                'The driver was using their mobile phone while driving.',
                'Driver beat a red light. Very dangerous.',
            ],
            'late_arrival' => [
                'The driver took 20 minutes longer than the estimated time of arrival.',
                'Driver accepted the booking but stayed stationary for a long time.',
                'Arrived late to the pickup point without informing me.',
            ],
            'rude_behavior' => [
                'Driver was impolite and spoke rudely when asking for directions.',
                'Refused to turn on the air conditioner when requested.',
                'Driver was playing very loud music and ignored my request to turn it down.',
            ],
            'cleanliness_issue' => [
                'The vehicle interior had a strong cigarette smell.',
                'The passenger seat was dusty and had stains.',
                'There trash left in the back seat pockets.',
            ],
        ];

        // Fetch completed bookings
        $bookings = Booking::where('status', 'completed')->get();

        if ($bookings->isEmpty()) {
            $this->command->error("No completed bookings found. Please run BookingSeeder first.");
            return;
        }

        // Take a random 15% of the completed bookings to attach reports to
        $bookingsToReport = $bookings->random(min(15, $bookings->count()));

        foreach ($bookingsToReport as $booking) {
            $hasReport = Report::where('reportable_type', Booking::class)
                ->where('reportable_id', $booking->id)
                ->exists();

            if (!$hasReport) {
                $type = fake()->randomElement(array_keys($reportTypes));
                $description = fake()->randomElement($reportTypes[$type]);
                $status = fake()->randomElement(['pending', 'reviewed', 'resolved', 'dismissed']);

                Report::create([
                    'reporter_id' => $booking->customer_id,
                    'reportable_type' => Booking::class,
                    'reportable_id' => $booking->id,
                    'report_type' => $type,
                    'status' => $status,
                    'description' => $description,
                ]);
            }
        }

        $this->command->info("Successfully seeded reports for completed bookings!");
    }
}
