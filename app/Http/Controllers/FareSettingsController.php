<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Settings\FareSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class FareSettingsController extends Controller
{
    /**
     * Get the current fare settings.
     */
    public function show(FareSettings $settings): JsonResponse
    {
        return response()->json($settings->toArray());
    }

    /**
     * Update the fare settings.
     */
    public function update(Request $request, FareSettings $settings): JsonResponse
    {
        $validated = $request->validate([
            'twoWheelsBaseFare' => ['required', 'numeric', 'min:0'],
            'twoWheelsMinimumFare' => ['required', 'numeric', 'min:0'],
            'twoWheelsRateBelow8Km' => ['required', 'numeric', 'min:0'],
            'twoWheelsRateAbove8Km' => ['required', 'numeric', 'min:0'],
            'twoWheelsRatePerMinute' => ['required', 'numeric', 'min:0'],
            'fourWheelsBaseFare' => ['required', 'numeric', 'min:0'],
            'fourWheelsMinimumFare' => ['required', 'numeric', 'min:0'],
            'fourWheelsRateBelow8Km' => ['required', 'numeric', 'min:0'],
            'fourWheelsRateAbove8Km' => ['required', 'numeric', 'min:0'],
            'fourWheelsRatePerMinute' => ['required', 'numeric', 'min:0'],
            'surgeMultiplier' => ['required', 'numeric', 'min:1.0', 'max:5.0'],
            'extraFee' => ['required', 'numeric', 'min:0'],
        ]);

        $settings->twoWheelsBaseFare = (float) $validated['twoWheelsBaseFare'];
        $settings->twoWheelsMinimumFare = (float) $validated['twoWheelsMinimumFare'];
        $settings->twoWheelsRateBelow8Km = (float) $validated['twoWheelsRateBelow8Km'];
        $settings->twoWheelsRateAbove8Km = (float) $validated['twoWheelsRateAbove8Km'];
        $settings->twoWheelsRatePerMinute = (float) $validated['twoWheelsRatePerMinute'];
        $settings->fourWheelsBaseFare = (float) $validated['fourWheelsBaseFare'];
        $settings->fourWheelsMinimumFare = (float) $validated['fourWheelsMinimumFare'];
        $settings->fourWheelsRateBelow8Km = (float) $validated['fourWheelsRateBelow8Km'];
        $settings->fourWheelsRateAbove8Km = (float) $validated['fourWheelsRateAbove8Km'];
        $settings->fourWheelsRatePerMinute = (float) $validated['fourWheelsRatePerMinute'];
        $settings->surgeMultiplier = (float) $validated['surgeMultiplier'];
        $settings->extraFee = (float) $validated['extraFee'];

        $settings->save();

        return response()->json([
            'message' => 'Fare settings updated successfully.',
            'settings' => $settings->toArray(),
        ]);
    }
}
