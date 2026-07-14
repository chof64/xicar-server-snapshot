<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\DashboardRequest;
use App\Models\Booking;
use Inertia\Inertia;
use Inertia\Response;

class BookingsController extends Controller
{
    public function index(DashboardRequest $request): Response
    {
        $validated = $request->validated();

        $query = Booking::select([
            'id',
            'customer_id',
            'driver_id',
            'status',
            'fare',
            'created_at',
        ])
            ->with([
                'customer:user_id,first_name,last_name,phone_number',
                'driver:user_id,first_name,last_name,phone_number',
            ]);

        if (!empty($validated['date'])) {
            $query->whereDate('created_at', $validated['date']);
        }

        if (!empty($validated['quarter'])) {
            $quarter = (int) $validated['quarter'];
            if ($quarter === 1) {
                $query->whereTime('created_at', '>=', '00:00:00')
                    ->whereTime('created_at', '<', '06:00:00');
            } elseif ($quarter === 2) {
                $query->whereTime('created_at', '>=', '06:00:00')
                    ->whereTime('created_at', '<', '12:00:00');
            } elseif ($quarter === 3) {
                $query->whereTime('created_at', '>=', '12:00:00')
                    ->whereTime('created_at', '<', '18:00:00');
            } elseif ($quarter === 4) {
                $query->whereTime('created_at', '>=', '18:00:00')
                    ->whereTime('created_at', '<', '24:00:00');
            }
        }

        if (!empty($validated['month'])) {
            $query->whereMonth('created_at', $validated['month']);
        }

        if (!empty($validated['year'])) {
            $query->whereYear('created_at', $validated['year']);
        }

        if (!empty($validated['status'])) {
            $status = $validated['status'];
            if ($status === 'closed') {
                $query->whereIn('status', ['completed', 'cancelled']);
            } else {
                $query->where('status', $status);
            }
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search): void {
                $q->whereHas(
                    'customer',
                    fn($sub) => $sub
                        ->where('first_name', 'ilike', "%{$search}%")
                        ->orWhere('last_name', 'ilike', "%{$search}%")
                )->orWhereHas(
                        'driver',
                        fn($sub) => $sub
                            ->where('first_name', 'ilike', "%{$search}%")
                            ->orWhere('last_name', 'ilike', "%{$search}%")
                    );
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')
            ->paginate(8)
            ->withQueryString();

        return Inertia::render('Bookings/Index', [
            'bookings' => $bookings,
            'filters' => [
                'status' => $validated['status'] ?? '',
                'search' => $validated['search'] ?? '',
                'date' => $validated['date'] ?? '',
            ],
        ]);
    }
}
