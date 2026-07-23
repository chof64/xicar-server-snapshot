<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\RouteEstimateRequest;
use App\Services\OrsService;
use App\Enums\OrsProfile;
use App\Settings\FareSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

final class RoutingController extends Controller
{
    public function __construct(
        private readonly OrsService $orsService,
        private readonly FareSettings $fareSettings,
    ) {
    }

    /**
     * Get route estimates and geometries for multiple ride profiles.
     */
    public function getEstimates(RouteEstimateRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $pickup = [
            (float) $validated['pickup_longitude'],
            (float) $validated['pickup_latitude'],
        ];

        $destination = [
            (float) $validated['destination_longitude'],
            (float) $validated['destination_latitude'],
        ];

        $coordinates = [$pickup, $destination];

        // Define our ride categories (Car and Motorcycle Proxy)
        $categories = [
            [
                'service_type' => 'car',
                'display_name' => 'Xicar Cab (4-Seater)',
                'profile' => OrsProfile::DrivingCar,
            ],
            [
                'service_type' => 'motorcycle',
                'display_name' => 'Xicar Moto (2-Wheel)',
                'profile' => OrsProfile::CyclingElectric, // Using cycling-electric as motorcycle proxy
            ],
        ];

        $results = [];

        foreach ($categories as $category) {
            try {
                try {
                    $response = $this->orsService->getDirections(
                        coordinates: $coordinates,
                        profile: $category['profile'],
                        options: [
                            'instructions' => false,
                        ]
                    );
                } catch (\Exception $e) {
                    if (str_contains($e->getMessage(), 'profile') || str_contains($e->getMessage(), '2003')) {
                        $response = $this->orsService->getDirections(
                            coordinates: $coordinates,
                            profile: OrsProfile::DrivingCar,
                            options: [
                                'instructions' => false,
                            ]
                        );
                    } else {
                        throw $e;
                    }
                }

                $feature = $response['features'][0] ?? null;

                if ($feature) {
                    $distanceMeters = (float) ($feature['properties']['summary']['distance'] ?? 0.0);
                    $durationSeconds = (float) ($feature['properties']['summary']['duration'] ?? 0.0);
                    $geometry = $feature['geometry'] ?? null;
                } else {
                    $route = $response['routes'][0] ?? null;
                    if (!$route) {
                        continue;
                    }
                    $distanceMeters = (float) ($route['summary']['distance'] ?? 0.0);
                    $durationSeconds = (float) ($route['summary']['duration'] ?? 0.0);
                    $geometry = null;
                    if (isset($route['geometry']) && is_string($route['geometry'])) {
                        $geometry = [
                            'type' => 'LineString',
                            'coordinates' => $this->decodePolyline($route['geometry']),
                        ];
                    }
                }

                // Adjust duration for motorcycle proxy (scale down e-bike travel duration to approximate motorcycle speed ~45km/h)
                if ($category['service_type'] === 'motorcycle') {
                    $durationSeconds *= 0.45;
                }

                // Calculate fare estimation based on dynamic settings
                $distanceKm = $distanceMeters / 1000.0;
                $durationMin = $durationSeconds / 60.0;

                if ($category['service_type'] === 'car') {
                    $baseFare = $this->fareSettings->fourWheelsBaseFare;
                    $minimumFare = $this->fareSettings->fourWheelsMinimumFare;
                    $ratePerKm = $distanceKm < 8.0
                        ? $this->fareSettings->fourWheelsRateBelow8Km
                        : $this->fareSettings->fourWheelsRateAbove8Km;
                    $ratePerMin = $this->fareSettings->fourWheelsRatePerMinute;
                    $calculatedFare = $baseFare + ($distanceKm * $ratePerKm) + ($durationMin * $ratePerMin);
                    $rawFare = max($calculatedFare, $minimumFare);
                } else {
                    $baseFare = $this->fareSettings->twoWheelsBaseFare;
                    $minimumFare = $this->fareSettings->twoWheelsMinimumFare;
                    $ratePerKm = $distanceKm < 8.0
                        ? $this->fareSettings->twoWheelsRateBelow8Km
                        : $this->fareSettings->twoWheelsRateAbove8Km;
                    $ratePerMin = $this->fareSettings->twoWheelsRatePerMinute;
                    $calculatedFare = $baseFare + ($distanceKm * $ratePerKm) + ($durationMin * $ratePerMin);
                    $rawFare = max($calculatedFare, $minimumFare);
                }

                $estimatedFare = ($rawFare * $this->fareSettings->surgeMultiplier) + $this->fareSettings->extraFee;

                $results[] = [
                    'service_type' => $category['service_type'],
                    'display_name' => $category['display_name'],
                    'profile' => $category['profile']->value,
                    'distance_meters' => $distanceMeters,
                    'duration_seconds' => round($durationSeconds, 2),
                    'estimated_fare' => round($estimatedFare, 2),
                    'geometry' => $geometry,
                ];
            } catch (\Exception $e) {
                Log::error("Failed to fetch route estimate for service type {$category['service_type']}: " . $e->getMessage(), [
                    'pickup' => $pickup,
                    'destination' => $destination,
                ]);
            }
        }

        if (empty($results)) {
            return response()->json([
                'message' => 'Unable to calculate routing directions between the chosen locations.',
            ], 422);
        }

        return response()->json([
            'pickup' => $pickup,
            'destination' => $destination,
            'options' => $results,
        ]);
    }

    /**
     * Calculate route distance and duration for a single profile between start and end coordinates.
     */
    public function calculateEta(\Illuminate\Http\Request $request): JsonResponse
    {
        $validated = $request->validate([
            'start_latitude' => ['required', 'numeric', 'between:-90,90'],
            'start_longitude' => ['required', 'numeric', 'between:-180,180'],
            'end_latitude' => ['required', 'numeric', 'between:-90,90'],
            'end_longitude' => ['required', 'numeric', 'between:-180,180'],
            'profile' => ['required', 'string', 'in:motorcycle,driving_car'],
        ]);

        $start = [
            (float) $validated['start_longitude'],
            (float) $validated['start_latitude'],
        ];

        $end = [
            (float) $validated['end_longitude'],
            (float) $validated['end_latitude'],
        ];

        $profileInput = $validated['profile'];
        $profile = $profileInput === 'motorcycle' ? OrsProfile::CyclingElectric : OrsProfile::DrivingCar;

        try {
            try {
                $response = $this->orsService->getDirections(
                    coordinates: [$start, $end],
                    profile: $profile,
                    options: [
                        'instructions' => false,
                    ]
                );
            } catch (\Exception $e) {
                if (str_contains($e->getMessage(), 'profile') || str_contains($e->getMessage(), '2003')) {
                    $response = $this->orsService->getDirections(
                        coordinates: [$start, $end],
                        profile: OrsProfile::DrivingCar,
                        options: [
                            'instructions' => false,
                        ]
                    );
                } else {
                    throw $e;
                }
            }

            $feature = $response['features'][0] ?? null;

            if ($feature) {
                $distanceMeters = (float) ($feature['properties']['summary']['distance'] ?? 0.0);
                $durationSeconds = (float) ($feature['properties']['summary']['duration'] ?? 0.0);
            } else {
                $route = $response['routes'][0] ?? null;
                if (!$route) {
                    return response()->json([
                        'message' => 'Unable to calculate routing directions.',
                    ], 422);
                }
                $distanceMeters = (float) ($route['summary']['distance'] ?? 0.0);
                $durationSeconds = (float) ($route['summary']['duration'] ?? 0.0);
            }

            // Scale down duration for motorcycle proxy (e-bike to motorcycle speed conversion)
            if ($profileInput === 'motorcycle') {
                $durationSeconds *= 0.45;
            }

            return response()->json([
                'distance_meters' => $distanceMeters,
                'duration_seconds' => round($durationSeconds, 2),
            ]);

        } catch (\Exception $e) {
            Log::error("Failed to calculate ETA routing: " . $e->getMessage(), [
                'start' => $start,
                'end' => $end,
                'profile' => $profileInput,
            ]);

            return response()->json([
                'message' => 'Failed to calculate ETA. Service temporarily unavailable.',
            ], 500);
        }
    }

    /**
     * Decode standard Google Polyline (precision 5) to coordinates [longitude, latitude].
     */
    private function decodePolyline(string $encoded): array
    {
        $length = strlen($encoded);
        $index = 0;
        $points = [];
        $lat = 0;
        $lng = 0;

        while ($index < $length) {
            $b = 0;
            $shift = 0;
            $result = 0;
            do {
                if ($index >= $length) {
                    break;
                }
                $b = ord($encoded[$index++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);
            $dlat = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lat += $dlat;

            $shift = 0;
            $result = 0;
            do {
                if ($index >= $length) {
                    break;
                }
                $b = ord($encoded[$index++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);
            $dlng = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lng += $dlng;

            $points[] = [
                $lng * 1e-5,
                $lat * 1e-5
            ];
        }

        return $points;
    }
}
