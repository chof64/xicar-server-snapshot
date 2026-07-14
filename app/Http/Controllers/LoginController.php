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

        $today = now()->format('Y-m-d');
        $peakDriversKey = "peak:drivers:{$today}";
        $peakDrivers = 0;

        // Active drivers — drivers whose last heartbeat arrived within the last 30 seconds.
        try {
            $onlineWindowStart = now()->subSeconds(30)->timestamp;
            $activeDrivers = Redis::zcount(DriverKeys::getOnlineZSetKey(), $onlineWindowStart, '+inf');

            // Get & update peak online drivers for today
            $peakDrivers = (int) Redis::get($peakDriversKey);
            if ($activeDrivers > $peakDrivers) {
                Redis::set($peakDriversKey, $activeDrivers);
                Redis::expire($peakDriversKey, 86400 * 2); // Keep for 2 days
                $peakDrivers = $activeDrivers;
            }
        } catch (\Exception $e) {
            \Log::warning("Redis connection failed on dashboard query: " . $e->getMessage());
            $activeDrivers = User::where('role', 'driver')
                ->whereHas('driverProfile', fn($q) => $q->active())
                ->count();
        }

        $approvedDrivers = DriverApplication::where('status', 'approved')->count();
        $driverApplicantsToday = DriverApplication::whereDate('created_at', now()->toDateString())->count();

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
            'driver_applicants_today' => (int) $driverApplicantsToday,
            'peak_online_drivers' => (int) $peakDrivers,
        ];

        // ── 2. Chart Data ─────────────────────────────────────────────────────
        $chartView = $validated['chart_view'] ?? 'day';
        $chartData = [];
        $dbDriver = \DB::connection()->getDriverName();

        if ($chartView === 'year') {
            if ($dbDriver === 'sqlite') {
                $yearSql = "CAST(strftime('%Y', created_at) AS INTEGER)";
            } else {
                $yearSql = "CAST(EXTRACT(YEAR FROM created_at) AS INTEGER)";
            }

            $yearlyBookings = Booking::selectRaw("{$yearSql} AS year, status, COUNT(*) AS count")
                ->groupByRaw("{$yearSql}, status")
                ->orderBy('year', 'asc')
                ->get()
                ->groupBy('year');

            $startYear = 2024;
            $endYear = (int) now()->year;
            if ($endYear < 2026) {
                $endYear = 2026;
            }

            for ($y = $startYear; $y <= $endYear; $y++) {
                $completedCount = 0;
                $cancelledCount = 0;
                $otherCount = 0;

                foreach (($yearlyBookings[$y] ?? []) as $row) {
                    match ($row->status) {
                        'completed' => $completedCount = (int) $row->count,
                        'cancelled' => $cancelledCount = (int) $row->count,
                        default => $otherCount += (int) $row->count,
                    };
                }

                $chartData[] = [
                    'date' => (string) $y,
                    'label' => (string) $y,
                    'completed' => $completedCount,
                    'cancelled' => $cancelledCount,
                    'other' => $otherCount,
                    'total' => $completedCount + $cancelledCount + $otherCount,
                ];
            }
        } elseif ($chartView === 'month') {
            if ($dbDriver === 'sqlite') {
                $monthSql = "CAST(strftime('%m', created_at) AS INTEGER)";
            } else {
                $monthSql = "CAST(EXTRACT(MONTH FROM created_at) AS INTEGER)";
            }

            $monthlyBookings = Booking::selectRaw("{$monthSql} AS month, status, COUNT(*) AS count")
                ->whereYear('created_at', now()->year)
                ->groupByRaw("{$monthSql}, status")
                ->get()
                ->groupBy('month');

            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            for ($m = 1; $m <= 12; $m++) {
                $completedCount = 0;
                $cancelledCount = 0;
                $otherCount = 0;

                foreach (($monthlyBookings[$m] ?? []) as $row) {
                    match ($row->status) {
                        'completed' => $completedCount = (int) $row->count,
                        'cancelled' => $cancelledCount = (int) $row->count,
                        default => $otherCount += (int) $row->count,
                    };
                }

                $chartData[] = [
                    'date' => now()->format('Y-') . sprintf('%02d', $m),
                    'label' => $monthNames[$m - 1],
                    'completed' => $completedCount,
                    'cancelled' => $cancelledCount,
                    'other' => $otherCount,
                    'total' => $completedCount + $cancelledCount + $otherCount,
                ];
            }
        } else { // default to 'day' (daily bookings for the current month)
            if ($dbDriver === 'sqlite') {
                $daySql = "CAST(strftime('%d', created_at) AS INTEGER)";
            } else {
                $daySql = "CAST(EXTRACT(DAY FROM created_at) AS INTEGER)";
            }

            $dailyBookings = Booking::selectRaw("{$daySql} AS day, status, COUNT(*) AS count")
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->groupByRaw("{$daySql}, status")
                ->get()
                ->groupBy('day');

            $daysInMonth = now()->daysInMonth;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $completedCount = 0;
                $cancelledCount = 0;
                $otherCount = 0;

                foreach (($dailyBookings[$d] ?? []) as $row) {
                    match ($row->status) {
                        'completed' => $completedCount = (int) $row->count,
                        'cancelled' => $cancelledCount = (int) $row->count,
                        default => $otherCount += (int) $row->count,
                    };
                }

                $chartData[] = [
                    'date' => now()->format('Y-m-') . sprintf('%02d', $d),
                    'label' => (string) $d,
                    'completed' => $completedCount,
                    'cancelled' => $cancelledCount,
                    'other' => $otherCount,
                    'total' => $completedCount + $cancelledCount + $otherCount,
                ];
            }
        }

        return Inertia::render('Dashboard', [
            'stats'     => fn() => $stats,
            'chartData' => fn() => $chartData,
            'filters'   => [
                'chart_view' => $chartView,
            ],
        ]);
    }
}
