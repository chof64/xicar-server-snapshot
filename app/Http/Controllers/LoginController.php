<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\DriverApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function login()
    {
        return Inertia::render('Login');
    }

    public function dashboard(Request $request)
    {
        // 1. Core Accounts Statistics
        $totalAccounts = User::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalDrivers = User::where('role', 'driver')->count();

        // Active drivers = user is a driver AND profile is not suspended
        $activeDrivers = User::where('role', 'driver')
            ->whereHas('driverProfile', function ($query) {
                $query->active();
            })
            ->count();

        // Approved drivers = application status is approved
        $approvedDrivers = DriverApplication::where('status', 'approved')->count();

        // Core Trips Statistics
        $totalTrips = Booking::count();
        $completedTrips = Booking::where('status', 'completed')->count();
        $cancelledTrips = Booking::where('status', 'cancelled')->count();

        // 2. Daily Trips Data for Visual Chart (Last 14 Days)
        $daysCount = 14;
        $startDate = Carbon::now()->subDays($daysCount - 1)->startOfDay();

        $dailyBookings = Booking::selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
            ->where('created_at', '>=', $startDate)
            ->groupByRaw('DATE(created_at), status')
            ->get()
            ->groupBy('date');

        $chartData = [];
        for ($i = 0; $i < $daysCount; $i++) {
            $dateStr = (clone $startDate)->addDays($i)->format('Y-m-d');
            $dateLabel = (clone $startDate)->addDays($i)->format('M d');

            $completedCount = 0;
            $cancelledCount = 0;
            $otherCount = 0;

            if (isset($dailyBookings[$dateStr])) {
                foreach ($dailyBookings[$dateStr] as $row) {
                    if ($row->status === 'completed') {
                        $completedCount = $row->count;
                    } elseif ($row->status === 'cancelled') {
                        $cancelledCount = $row->count;
                    } else {
                        $otherCount += $row->count;
                    }
                }
            }

            $chartData[] = [
                'date' => $dateStr,
                'label' => $dateLabel,
                'completed' => $completedCount,
                'cancelled' => $cancelledCount,
                'other' => $otherCount,
                'total' => $completedCount + $cancelledCount + $otherCount,
            ];
        }

        // 3. Dynamic Filtered & Paginated Bookings List
        $query = Booking::with(['customer', 'driver']);

        // Filter by a specific date (from chart bar click)
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'closed') {
                $query->whereIn('status', ['completed', 'cancelled']);
            } else {
                $query->where('status', $status);
            }
        }

        // Filter by Search (customer/driver name)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', function ($sub) use ($search) {
                    $sub->where('first_name', 'ilike', "%{$search}%")
                        ->orWhere('last_name', 'ilike', "%{$search}%");
                })->orWhereHas('driver', function ($sub) use ($search) {
                    $sub->where('first_name', 'ilike', "%{$search}%")
                        ->orWhere('last_name', 'ilike', "%{$search}%");
                });
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')
            ->paginate(8)
            ->withQueryString();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_accounts' => $totalAccounts,
                'total_customers' => $totalCustomers,
                'total_drivers' => $totalDrivers,
                'active_drivers' => $activeDrivers,
                'approved_drivers' => $approvedDrivers,
                'total_trips' => $totalTrips,
                'completed_trips' => $completedTrips,
                'cancelled_trips' => $cancelledTrips,
            ],
            'chartData' => $chartData,
            'bookings' => $bookings,
            'filters' => [
                'status' => $request->input('status', ''),
                'search' => $request->input('search', ''),
                'date' => $request->input('date', ''),
            ],
        ]);
    }
}
