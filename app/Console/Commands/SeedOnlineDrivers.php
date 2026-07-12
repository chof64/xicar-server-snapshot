<?php

namespace App\Console\Commands;

use App\Models\User;
use App\RedisKeys\DriverKeys;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class SeedOnlineDrivers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'xicar:seed-online-drivers 
                            {count=10 : Number of drivers to put online} 
                            {--move : Keep updating locations to simulate moving drivers} 
                            {--interval=3 : Seconds between location updates during simulation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed mock online drivers into Redis and optionally simulate movement';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = (int) $this->argument('count');
        $move = $this->option('move');
        $interval = (int) $this->option('interval');

        // Center coordinates (Iloilo City center)
        $centerLat = 10.7202;
        $centerLng = 122.5621;

        // Fetch drivers from DB
        $drivers = User::where('role', 'driver')
            ->with('driverProfile')
            ->limit($count)
            ->get();

        if ($drivers->isEmpty()) {
            $this->warn('No drivers found in database! Creating temporary mock drivers in Redis directly...');
        }

        $seededCount = 0;
        $seededIds = [];

        // If we have database drivers, use them. If not, generate dummy IDs.
        $totalToSeed = max($count, $drivers->count());

        $this->info("Registering {$totalToSeed} drivers in Redis...");

        for ($i = 0; $i < $totalToSeed; $i++) {
            $driver = $drivers->get($i);

            if ($driver) {
                $driverId = (string) $driver->user_id;
                $name = "{$driver->first_name} {$driver->last_name}";
                $plate = $driver->driverProfile?->license_plate_number ?? 'MOCK-123';
                $vehicleType = $driver->driverProfile?->vehicle_type ?? 'Motorcycle';
                $rating = (string) ($driver->driverProfile?->rating ?? '4.8');
            } else {
                // Generate absolute mock driver
                $driverId = "mock_driver_" . ($i + 1);
                $name = "Mock Driver " . ($i + 1);
                $plate = "MCK-" . rand(100, 999);
                $vehicleType = "Motorcycle";
                $rating = sprintf("%.1f", 4.0 + (rand(0, 10) / 10));
            }

            // Scatter coordinates randomly around center (approx within 2-3 km radius)
            $latOffset = (rand(-150, 150) / 10000); // ±0.015
            $lngOffset = (rand(-150, 150) / 10000); // ±0.015
            $lat = $centerLat + $latOffset;
            $lng = $centerLng + $lngOffset;

            $status = rand(0, 4) === 0 ? 'occupied' : 'available'; // 20% occupied, 80% available
            $now = now()->timestamp;

            // 1. Set details in Redis hash
            Redis::hset(DriverKeys::getStateKey($driverId), [
                'status' => $status,
                'latitude' => $lat,
                'longitude' => $lng,
                'last_seen' => $now,
                'booking' => $status === 'occupied' ? 'mock_booking_' . rand(1000, 9999) : '',
                'name' => $name,
                'rating' => $rating,
                'plate' => $plate,
                'vehicle_type' => $vehicleType,
                'profile_picture' => "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=0D8ABC&color=fff",
                'customer_name' => $status === 'occupied' ? 'Mock Customer' : '',
            ]);

            // Set keys to expire in 1 hour so they self-cleanup
            Redis::expire(DriverKeys::getStateKey($driverId), 3600);

            // 2. Add to GEO index
            Redis::geoadd(
                DriverKeys::getGeoKey(),
                $lng,
                $lat,
                $driverId
            );

            // 3. Add to online ZSet
            Redis::zadd(DriverKeys::getOnlineZSetKey(), $now, $driverId);

            $seededIds[] = $driverId;
            $seededCount++;
        }

        $this->info("Successfully seeded {$seededCount} online drivers into Redis!");

        if ($move) {
            $this->info("Starting movement simulation. Press Ctrl+C to stop...");

            while (true) {
                $now = now()->timestamp;
                foreach ($seededIds as $driverId) {
                    $stateKey = DriverKeys::getStateKey($driverId);
                    $state = Redis::hgetall($stateKey);

                    if (empty($state)) {
                        continue;
                    }

                    $currentLat = (float) $state['latitude'];
                    $currentLng = (float) $state['longitude'];

                    // Random drift offset between -0.0003 and +0.0003
                    $latDrift = (rand(-30, 30) / 100000);
                    $lngDrift = (rand(-30, 30) / 100000);

                    $newLat = $currentLat + $latDrift;
                    $newLng = $currentLng + $lngDrift;

                    // Update redis keys
                    Redis::hset($stateKey, [
                        'latitude' => $newLat,
                        'longitude' => $newLng,
                        'last_seen' => $now,
                    ]);

                    Redis::geoadd(
                        DriverKeys::getGeoKey(),
                        $newLng,
                        $newLat,
                        $driverId
                    );

                    Redis::zadd(DriverKeys::getOnlineZSetKey(), $now, $driverId);
                }

                $this->line("Updated locations for " . count($seededIds) . " drivers at " . now()->toTimeString());
                sleep($interval);
            }
        } else {
            $this->info("Use 'php artisan xicar:seed-online-drivers " . $count . " --move' to make them move!");
        }

        return Command::SUCCESS;
    }
}

