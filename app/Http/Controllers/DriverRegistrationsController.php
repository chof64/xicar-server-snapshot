<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DriverApplication;
use Inertia\Inertia;
use App\Http\Resources\DriverApplicationResource;

class DriverRegistrationsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min($request->input('limit', 10), 30);

        $model = DriverApplication::with('driverProfile.user')->whereHas('driverProfile.user');

        if (isset($request['basicSearch'])) {
            $search = $request['basicSearch'];
            $model->where(function ($query) use ($search) {
                $query->whereHas('driverProfile.user', function ($q) use ($search) {
                    $q->where('first_name', 'ilike', "%$search%")
                    ->orWhere('middle_name', 'ilike', "%$search%")
                    ->orWhere('last_name', 'ilike', "%$search%");
                })
                ->orWhereHas('driverProfile', function ($q) use ($search) {
                    $q->where('driver_license_number', 'ilike', "%$search%")
                    ->orWhere('license_plate_number', 'ilike', "%$search%");
                });
            });
        }

        $status = $request->input('status', 'pending');

        if ($status !== 'all') $model->where('status', $status);

        $model = $model->paginate($perPage);

        return Inertia::render('Driver/Index', [
            'driverApplication' => DriverApplicationResource::collection($model),
        ]);
    }

    public function show(Request $request)
    {
        return Inertia::render('Driver/Show');
    }
}
