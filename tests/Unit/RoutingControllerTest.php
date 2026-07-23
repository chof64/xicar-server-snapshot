<?php

declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use App\Settings\FareSettings;

class RoutingControllerTest extends TestCase
{
    public function test_get_estimates_returns_correct_response(): void
    {
        // Fake HTTP requests for OpenRouteService endpoints
        Http::fake([
            'https://xicar-ors.parenthesis.app/ors/v2/directions/driving-car*' => Http::response([
                'features' => [
                    [
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => [[122.539362, 10.742415], [122.561591, 10.709305]]
                        ],
                        'properties' => [
                            'summary' => [
                                'distance' => 4800.0,
                                'duration' => 600.0,
                            ]
                        ]
                    ]
                ]
            ], 200),
            'https://xicar-ors.parenthesis.app/ors/v2/directions/cycling-electric*' => Http::response([
                'features' => [
                    [
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => [[122.539362, 10.742415], [122.561591, 10.709305]]
                        ],
                        'properties' => [
                            'summary' => [
                                'distance' => 4500.0,
                                'duration' => 480.0,
                            ]
                        ]
                    ]
                ]
            ], 200),
        ]);

        // Mock FareSettings values for test consistency
        $settings = $this->mock(FareSettings::class);
        $settings->twoWheelsBaseFare = 20.0;
        $settings->twoWheelsMinimumFare = 44.0;
        $settings->twoWheelsRateBelow8Km = 16.0;
        $settings->twoWheelsRateAbove8Km = 20.0;
        $settings->twoWheelsRatePerMinute = 0.0;
        $settings->fourWheelsBaseFare = 50.0;
        $settings->fourWheelsMinimumFare = 70.0;
        $settings->fourWheelsRateBelow8Km = 20.0;
        $settings->fourWheelsRateAbove8Km = 30.0;
        $settings->fourWheelsRatePerMinute = 2.0;
        $settings->surgeMultiplier = 1.0;
        $settings->extraFee = 0.0;

        $response = $this->withoutMiddleware()
            ->postJson(route('customer.routeEstimates'), [
                'pickup_latitude' => 10.742415,
                'pickup_longitude' => 122.539362,
                'destination_latitude' => 10.709305,
                'destination_longitude' => 122.561591,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'pickup',
                'destination',
                'options' => [
                    '*' => [
                        'service_type',
                        'display_name',
                        'profile',
                        'distance_meters',
                        'duration_seconds',
                        'estimated_fare',
                        'geometry',
                    ]
                ]
            ]);

        $data = $response->json();
        
        $this->assertCount(2, $data['options']);
        
        // Assert Car calculations:
        // distance: 4.8 km * 20 + duration: 10 min * 2 + base: 50 = 50 + 96 + 20 = 166.00, compared to min: 70
        $this->assertEquals('car', $data['options'][0]['service_type']);
        $this->assertEquals(166.00, $data['options'][0]['estimated_fare']);

        // Assert Motorcycle calculations:
        // distance: 4.5 km * 16 + duration: 8 min * 0 + base: 20 = 20 + 72 + 0 = 92.00, compared to min: 44
        $this->assertEquals('motorcycle', $data['options'][1]['service_type']);
        $this->assertEquals(92.00, $data['options'][1]['estimated_fare']);
    }

    public function test_calculate_eta_returns_correct_response(): void
    {
        Http::fake([
            'https://xicar-ors.parenthesis.app/ors/v2/directions/cycling-electric*' => Http::response([
                'features' => [
                    [
                        'properties' => [
                            'summary' => [
                                'distance' => 4500.0,
                                'duration' => 480.0,
                            ]
                        ]
                    ]
                ]
            ], 200),
        ]);

        $response = $this->withoutMiddleware()
            ->postJson(route('customer.routeEta'), [
                'start_latitude' => 10.742415,
                'start_longitude' => 122.539362,
                'end_latitude' => 10.709305,
                'end_longitude' => 122.561591,
                'profile' => 'motorcycle',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'distance_meters' => 4500.0,
                'duration_seconds' => 216.0, // 480 * 0.45 = 216
            ]);
    }
}
