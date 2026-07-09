<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\Booking;
use App\Models\DriverApplication;
use App\Models\User;
use App\RedisKeys\DriverKeys;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function login(): Response
    {
        return Inertia::render('Login');
    }

    public function dashboard(DashboardRequest $request): Response
    {
        $validated = $request->validated();

        // ── 1. Core Stats ─────────────────────────────────────────────────────
        // Single query: all user counts in one pass
        $userCounts = User::selectRaw("
            COUNT(*)                                                  AS total,
            COUNT(CASE WHEN role = 'customer' THEN 1 END)             AS total_customers,
            COUNT(CASE WHEN role = 'driver'   THEN 1 END)             AS total_drivers
        ")->first();

        // Active drivers — drivers whose last heartbeat arrived within the last 30 seconds.
        try {
            $onlineWindowStart = now()->subSeconds(30)->timestamp;
            $activeDrivers = Redis::zcount(DriverKeys::getOnlineZSetKey(), $onlineWindowStart, '+inf');
        } catch (\Exception $e) {
            \Log::warning("Redis connection failed on dashboard query: " . $e->getMessage());
            $activeDrivers = User::where('role', 'driver')
                ->whereHas('driverProfile', fn($q) => $q->active())
                ->count();
        }

        $approvedDrivers = DriverApplication::where('status', 'approved')->count();

        // Single query: all booking counts in one pass
        $bookingCounts = Booking::selectRaw("
            COUNT(*)                                                   AS total,
            COUNT(CASE WHEN status = 'completed' THEN 1 END)           AS completed,
            COUNT(CASE WHEN status = 'cancelled' THEN 1 END)           AS cancelled
        ")->first();

        $stats = [
            'total_accounts' => (int) $userCounts->total,
            'total_customers' => (int) $userCounts->total_customers,
            'total_drivers' => (int) $userCounts->total_drivers,
            'active_drivers' => (int) $activeDrivers,
            'approved_drivers' => (int) $approvedDrivers,
            'total_trips' => (int) $bookingCounts->total,
            'completed_trips' => (int) $bookingCounts->completed,
            'cancelled_trips' => (int) $bookingCounts->cancelled,
        ];

        // ── 2. Chart Data ─────────────────────────────────────────────────────
        // Historical data is gathered dynamically for the last 14 days.
        $daysCount = 14;
        $startDate = Carbon::now()->subDays($daysCount - 1)->startOfDay();

        $dailyBookings = Booking::selectRaw('DATE(created_at) AS date, status, COUNT(*) AS count')
            ->where('created_at', '>=', $startDate)
            ->groupByRaw('DATE(created_at), status')
            ->get()
            ->groupBy('date');

        $chartData = [];
        for ($i = 0; $i < $daysCount; $i++) {
            $day = (clone $startDate)->addDays($i);
            $dateStr = $day->format('Y-m-d');
            $completedCount = 0;
            $cancelledCount = 0;
            $otherCount = 0;

            foreach (($dailyBookings[$dateStr] ?? []) as $row) {
                match ($row->status) {
                    'completed' => $completedCount = (int) $row->count,
                    'cancelled' => $cancelledCount = (int) $row->count,
                    default => $otherCount += (int) $row->count,
                };
            }

            $chartData[] = [
                'date' => $dateStr,
                'label' => $day->format('M d'),
                'completed' => $completedCount,
                'cancelled' => $cancelledCount,
                'other' => $otherCount,
                'total' => $completedCount + $cancelledCount + $otherCount,
            ];
        }

        return Inertia::render('Dashboard', [
            'stats'     => fn() => $stats,
            'chartData' => fn() => $chartData,
        ]);
    }
}
