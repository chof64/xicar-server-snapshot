<?php

namespace Database\Seeders;

use App\Models\DriverApplication;
use App\Models\DriverProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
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
            $driverApplication = DriverApplication::create([
                'driver_profile_id' => $driverProfile->id,
                'status' => 'pending',
                'rejected_reason' => null,
            ]);

            // 4. Create Driver Attachments (Proxy placeholder images for validation)
            $attachments = [
                'profile_picture' => ['name' => 'Profile Picture', 'color' => '3b82f6', 'path' => "image/{$user->user_id}/profile_picture.png"],
                'driver_license' => ['name' => 'Driver License', 'color' => '10b981', 'path' => "image/{$user->user_id}/documents/driver_license.png"],
                'license_plate' => ['name' => 'License Plate', 'color' => '6366f1', 'path' => "image/{$user->user_id}/documents/license_plate.png"],
                'vehicle_photo' => ['name' => 'Vehicle Photo', 'color' => '8b5cf6', 'path' => "image/{$user->user_id}/documents/vehicle_photo.png"],
                'ltfrb_franchise' => ['name' => 'LTFRB Franchise', 'color' => 'ef4444', 'path' => "image/{$user->user_id}/documents/ltfrb_franchise.png"],
                'orcr' => ['name' => 'OR / CR Document', 'color' => 'f59e0b', 'path' => "image/{$user->user_id}/documents/orcr.png"],
            ];

            $disk = config('filesystems.default', 'local');

            foreach ($attachments as $filename => $info) {
                $fullPath = 'attachments/' . $info['path'];
                $imageContent = $this->generateImage($info['name'], $info['color']);

                Storage::disk($disk)->put($fullPath, $imageContent);

                $driverProfile->attachments()->create([
                    'filename' => $filename,
                    'file_path' => $info['path'],
                ]);
            }

            if ($i === 50) {
                $user->update([
                    'status' => 'suspended',
                    'suspended_until' => now()->addDays(5),
                ]);
                $driverApplication->update([
                    'status' => 'approved',
                ]);
                \App\Models\Appeal::create([
                    'user_id' => $user->user_id,
                    'message' => 'Dear Admin, I apologize for canceling late. My car broke down and I had to repair it. Please unsuspend me.',
                    'status' => 'pending',
                ]);
            }
        }
    }

    /**
     * Generate a simple solid color PNG image with text labels using GD library (or base64 fallback).
     */
    private function generateImage(string $text, string $backgroundColorHex): string
    {
        $fallback = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkWPifgQkAAAHzAPFcf54cAAAAAElFTkSuQmCC');

        if (!extension_loaded('gd')) {
            return $fallback;
        }

        try {
            $width = 400;
            $height = 250;
            $image = imagecreate($width, $height);

            $hex = ltrim($backgroundColorHex, '#');
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));

            $bg = imagecolorallocate($image, $r, $g, $b);
            $textColor = imagecolorallocate($image, 255, 255, 255);

            // Draw dummy details on placeholder
            imagestring($image, 5, 30, 80, 'XICAR FLEET VALIDATION', $textColor);
            imagestring($image, 5, 30, 110, strtoupper($text), $textColor);
            imagestring($image, 3, 30, 140, 'Status: Seeded Preview', $textColor);

            ob_start();
            imagepng($image);
            $data = ob_get_clean();

            return $data;
        } catch (\Exception $e) {
            return $fallback;
        }
    }
}
