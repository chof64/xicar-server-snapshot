<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Http\Resources\Client\CreditTransactionResource;
use Illuminate\Http\Request;
use App\Models\Booking;

class DriverCreditsController extends Controller
{
    public function dashboard()
    {
        $user = auth('api')->user()->load(['driverProfile.credit']);
        $driverProfile = $user->driverProfile;

        $balance = $driverProfile->credit ? (float)$driverProfile->credit->balance : 0.00;

        $today = now()->startOfDay();
        $startOfWeek = now()->startOfWeek();
        $startOfMonth = now()->startOfMonth();

        $stats = Booking::where('driver_profile_id', $driverProfile->id)
            ->where('status', 'completed')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN completed_at >= ? THEN fare ELSE 0 END), 0) as today_earnings,
                COUNT(CASE WHEN completed_at >= ? THEN 1 END) as today_trips,
                COALESCE(SUM(CASE WHEN completed_at >= ? THEN fare ELSE 0 END), 0) as weekly_earnings,
                COUNT(CASE WHEN completed_at >= ? THEN 1 END) as weekly_trips,
                COALESCE(SUM(CASE WHEN completed_at >= ? THEN fare ELSE 0 END), 0) as monthly_earnings,
                COUNT(CASE WHEN completed_at >= ? THEN 1 END) as monthly_trips
            ", [$today, $today, $startOfWeek, $startOfWeek, $startOfMonth, $startOfMonth])
            ->first();

        return response()->json([
            'balance' => $balance,
            'earnings' => [
                'today' => [
                    'amount' => (float)($stats->today_earnings ?? 0),
                    'completed_trips' => (int)($stats->today_trips ?? 0),
                ],
                'weekly' => [
                    'amount' => (float)($stats->weekly_earnings ?? 0),
                    'completed_trips' => (int)($stats->weekly_trips ?? 0),
                ],
                'monthly' => [
                    'amount' => (float)($stats->monthly_earnings ?? 0),
                    'completed_trips' => (int)($stats->monthly_trips ?? 0),
                ],
            ],
        ], 200);
    }

    public function transactionHistory()
    {
        $user = auth('api')->user()->load('customerProfile.credit');

        $ledgers = $user->customerProfile->credit->ledgers()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(20);

        return CreditTransactionResource::collection($ledgers);
    }
}
