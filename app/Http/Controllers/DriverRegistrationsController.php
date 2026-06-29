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

        if ($status !== 'all')
            $model->where('status', $status);

        $model = $model->paginate($perPage);

        return Inertia::render('Driver/Index', [
            'driverApplication' => DriverApplicationResource::collection($model),
        ]);
    }

    public function show(Request $request, $uid)
    {
        $application = DriverApplication::whereHas('driverProfile', function ($query) use ($uid) {
            $query->where('user_id', $uid);
        })->with('driverProfile.user')->firstOrFail();

        $profile = $application->driverProfile;
        $user = $profile->user;

        return Inertia::render('Driver/Show', [
            'driverApplication' => [
                'uid' => $user->user_id,
                'id' => $user->user_id, // keep id mapping to user_id for compatibility
                'application_status' => $application->status, // driver application status
                'active_status' => null, // null active status (online status) for now
                'status' => $application->status,
                'rejected_reason' => $application->rejected_reason,
                'submitted_at' => $application->created_at,
                'user' => [
                    'user_id' => $user->user_id,
                    'first_name' => $user->first_name,
                    'middle_name' => $user->middle_name,
                    'last_name' => $user->last_name,
                    'phone_number' => $user->phone_number,
                    'role' => $user->role,
                    'status' => $user->status,
                    'registered_at' => $user->created_at,
                ],
                'driver_profile' => [
                    'driver_license_number' => $profile->driver_license_number,
                    'ltfrb_case_number' => $profile->ltfrb_case_number,
                    'home_address' => $profile->home_address,
                    'city' => $profile->city,
                    'province' => $profile->province,
                    'zip_code' => $profile->zip_code,
                    'vehicle_type' => $profile->vehicle_type,
                    'license_plate_number' => $profile->license_plate_number,
                    'vehicle_color' => $profile->vehicle_color,
                    'body_number' => $profile->body_number,
                    'vehicle_registration_date' => $profile->vehicle_registration_date,
                    'rating' => $profile->rating,
                ],
            ],
        ]);
    }

    public function updateStatus(Request $request, $uid)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending,re-approval',
        ]);

        $application = DriverApplication::whereHas('driverProfile', function ($query) use ($uid) {
            $query->where('user_id', $uid);
        })->firstOrFail();

        $application->update([
            'status' => $request->status,
        ]);

        return redirect()->back();
    }
}
