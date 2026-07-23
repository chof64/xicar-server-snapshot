<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrsProfile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final readonly class OrsService
{
    public function __construct(
        private string $baseUrl,
        private ?string $apiKey = null,
    ) {}

    /**
     * Get routing directions from OpenRouteService.
     *
     * @param array<int, array{0: float, 1: float}> $coordinates An array of [longitude, latitude] coordinates (minimum 2).
     * @param OrsProfile $profile The routing profile to use (default: OrsProfile::DrivingCar).
     * @param array<string, mixed> $options Additional request payload parameters (e.g., instructions, units).
     * @return array<string, mixed> The GeoJSON response from the routing service.
     *
     * @throws \Illuminate\Http\Client\RequestException On HTTP errors.
     * @throws \InvalidArgumentException If coordinates are invalid.
     */
    public function getDirections(
        array $coordinates,
        OrsProfile $profile = OrsProfile::DrivingCar,
        array $options = []
    ): array {
        if (count($coordinates) < 2) {
            throw new \InvalidArgumentException('At least 2 coordinates (start and end) are required.');
        }

        foreach ($coordinates as $index => $coordinate) {
            if (count($coordinate) !== 2 || !is_numeric($coordinate[0]) || !is_numeric($coordinate[1])) {
                throw new \InvalidArgumentException("Coordinate at index {$index} must be an array of [longitude, latitude].");
            }
        }

        $url = sprintf('%s/v2/directions/%s', rtrim($this->baseUrl, '/'), $profile->value);

        $payload = array_merge([
            'coordinates' => $coordinates,
        ], $options);

        $request = Http::acceptJson()->asJson();

        if ($this->apiKey) {
            $request = $request->withHeaders([
                'Authorization' => $this->apiKey,
            ]);
        }

        $response = $request->post($url, $payload);

        if ($response->failed()) {
            Log::error('ORS Directions API request failed', [
                'url' => $url,
                'status' => $response->status(),
                'response' => $response->body(),
                'coordinates' => $coordinates,
            ]);

            $response->throw();
        }

        return $response->json();
    }

    /**
     * Get routing directions using GET request (useful for simple start/end points).
     *
     * @param array{0: float, 1: float} $start [longitude, latitude] of start point.
     * @param array{0: float, 1: float} $end [longitude, latitude] of end point.
     * @param OrsProfile $profile The routing profile to use (default: OrsProfile::DrivingCar).
     * @param array<string, mixed> $options Additional query parameters.
     * @return array<string, mixed> The GeoJSON response from the routing service.
     *
     * @throws \Illuminate\Http\Client\RequestException On HTTP errors.
     * @throws \InvalidArgumentException If coordinates are invalid.
     */
    public function getDirectionsGet(
        array $start,
        array $end,
        OrsProfile $profile = OrsProfile::DrivingCar,
        array $options = []
    ): array {
        if (count($start) !== 2 || !is_numeric($start[0]) || !is_numeric($start[1])) {
            throw new \InvalidArgumentException('Start coordinate must be an array of [longitude, latitude].');
        }

        if (count($end) !== 2 || !is_numeric($end[0]) || !is_numeric($end[1])) {
            throw new \InvalidArgumentException('End coordinate must be an array of [longitude, latitude].');
        }

        $url = sprintf('%s/v2/directions/%s', rtrim($this->baseUrl, '/'), $profile->value);

        $queryParams = array_merge([
            'start' => sprintf('%s,%s', (string)$start[0], (string)$start[1]),
            'end' => sprintf('%s,%s', (string)$end[0], (string)$end[1]),
        ], $options);

        $request = Http::acceptJson();

        if ($this->apiKey) {
            $request = $request->withHeaders([
                'Authorization' => $this->apiKey,
            ]);
        }

        $response = $request->get($url, $queryParams);

        if ($response->failed()) {
            Log::error('ORS Directions GET API request failed', [
                'url' => $url,
                'status' => $response->status(),
                'response' => $response->body(),
                'queryParams' => $queryParams,
            ]);

            $response->throw();
        }

        return $response->json();
    }

    /**
     * Get distance and duration matrix between locations using OpenRouteService.
     *
     * @param array<int, array{0: float, 1: float}> $locations An array of [longitude, latitude] coordinates.
     * @param OrsProfile $profile The routing profile to use (default: OrsProfile::DrivingCar).
     * @param array<int, int>|null $sources Indices of locations to use as sources (null for all).
     * @param array<int, int>|null $destinations Indices of locations to use as destinations (null for all).
     * @param array<string, mixed> $options Additional request payload parameters.
     * @return array<string, mixed> The matrix response containing durations, distances, etc.
     *
     * @throws \Illuminate\Http\Client\RequestException On HTTP errors.
     * @throws \InvalidArgumentException If locations are invalid.
     */
    public function getMatrix(
        array $locations,
        OrsProfile $profile = OrsProfile::DrivingCar,
        ?array $sources = null,
        ?array $destinations = null,
        array $options = []
    ): array {
        if (count($locations) < 2) {
            throw new \InvalidArgumentException('At least 2 locations are required to build a matrix.');
        }

        foreach ($locations as $index => $location) {
            if (count($location) !== 2 || !is_numeric($location[0]) || !is_numeric($location[1])) {
                throw new \InvalidArgumentException("Location at index {$index} must be an array of [longitude, latitude].");
            }
        }

        $url = sprintf('%s/v2/matrix/%s', rtrim($this->baseUrl, '/'), $profile->value);

        $payload = array_merge([
            'locations' => $locations,
            'metrics' => ['distance', 'duration'],
        ], $options);

        if ($sources !== null) {
            $payload['sources'] = $sources;
        }

        if ($destinations !== null) {
            $payload['destinations'] = $destinations;
        }

        $request = Http::acceptJson()->asJson();

        if ($this->apiKey) {
            $request = $request->withHeaders([
                'Authorization' => $this->apiKey,
            ]);
        }

        $response = $request->post($url, $payload);

        if ($response->failed()) {
            Log::error('ORS Matrix API request failed', [
                'url' => $url,
                'status' => $response->status(),
                'response' => $response->body(),
                'locations' => $locations,
            ]);

            $response->throw();
        }

        return $response->json();
    }
}
