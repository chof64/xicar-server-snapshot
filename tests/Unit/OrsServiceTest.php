<?php

declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\OrsService;
use App\Enums\OrsProfile;
use Illuminate\Support\Facades\Http;

class OrsServiceTest extends TestCase
{
    public function test_get_directions_sends_correct_request(): void
    {
        Http::fake([
            'https://xicar-ors.parenthesis.app/ors/v2/directions/driving-car' => Http::response([
                'features' => [
                    [
                        'properties' => [
                            'summary' => [
                                'distance' => 5000,
                                'duration' => 600,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $service = new OrsService(
            baseUrl: 'https://xicar-ors.parenthesis.app/ors',
            apiKey: 'test-key'
        );

        $coordinates = [
            [120.9842, 14.5995],
            [121.0567, 14.5496],
        ];

        $response = $service->getDirections($coordinates);

        Http::assertSent(function ($request) use ($coordinates) {
            return $request->url() === 'https://xicar-ors.parenthesis.app/ors/v2/directions/driving-car'
                && $request->method() === 'POST'
                && $request->header('Authorization')[0] === 'test-key'
                && $request['coordinates'] === $coordinates;
        });

        $this->assertEquals(5000, $response['features'][0]['properties']['summary']['distance']);
        $this->assertEquals(600, $response['features'][0]['properties']['summary']['duration']);
    }

    public function test_get_matrix_sends_correct_request(): void
    {
        Http::fake([
            'https://xicar-ors.parenthesis.app/ors/v2/matrix/driving-car' => Http::response([
                'durations' => [
                    [0, 600],
                    [600, 0],
                ],
            ], 200),
        ]);

        $service = new OrsService(
            baseUrl: 'https://xicar-ors.parenthesis.app/ors',
            apiKey: 'test-key'
        );

        $locations = [
            [120.9842, 14.5995],
            [121.0567, 14.5496],
        ];

        $response = $service->getMatrix($locations, OrsProfile::DrivingCar, [0], [1]);

        Http::assertSent(function ($request) use ($locations) {
            return $request->url() === 'https://xicar-ors.parenthesis.app/ors/v2/matrix/driving-car'
                && $request->method() === 'POST'
                && $request->header('Authorization')[0] === 'test-key'
                && $request['locations'] === $locations
                && $request['sources'] === [0]
                && $request['destinations'] === [1];
        });

        $this->assertEquals(600, $response['durations'][0][1]);
    }

    public function test_get_directions_get_sends_correct_request(): void
    {
        Http::fake([
            'https://xicar-ors.parenthesis.app/ors/v2/directions/driving-car*' => Http::response([
                'features' => [
                    [
                        'properties' => [
                            'summary' => [
                                'distance' => 3800,
                                'duration' => 520,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $service = new OrsService(
            baseUrl: 'https://xicar-ors.parenthesis.app/ors',
            apiKey: 'test-key'
        );

        $start = [122.5393624, 10.7424151];
        $end = [122.5615909, 10.7093052];

        $response = $service->getDirectionsGet($start, $end);

        Http::assertSent(function ($request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY) ?? '', $query);
            return str_contains($request->url(), 'https://xicar-ors.parenthesis.app/ors/v2/directions/driving-car')
                && $request->method() === 'GET'
                && $request->header('Authorization')[0] === 'test-key'
                && isset($query['start']) && str_starts_with($query['start'], '122.539362')
                && isset($query['end']) && str_starts_with($query['end'], '122.56159');
        });

        $this->assertEquals(3800, $response['features'][0]['properties']['summary']['distance']);
        $this->assertEquals(520, $response['features'][0]['properties']['summary']['duration']);
    }
}
