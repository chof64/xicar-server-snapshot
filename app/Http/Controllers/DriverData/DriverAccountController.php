<?php

namespace App\Http\Controllers\DriverData;

use App\Http\Controllers\Controller;
use App\Http\Requests\DriverProfileRequest;
use App\Models\Attachment;
use App\Models\DriverData\DriverProfile;
use App\Models\User;
use App\Services\CampaignService;
use App\Settings\GeneralSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AttachmentService;
use App\Settings\DriverSettings;

class DriverAccountController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

    public function createOrUpdateProfile(DriverProfileRequest $request)
    {
        $validated = $request->validated();
        $user = auth('api')->user();

        DB::transaction(function () use ($validated, $user) {
            $driverApplication = $user->driverApplication()->firstOrCreate([],
                ['status' => 'pending'],
            );

            $pendingDriverProfile = $driverApplication->driverProfile()->where('status', 'pending')->first();

            if ($pendingDriverProfile) {
                foreach ($pendingDriverProfile->attachments as $attachment) {
                    $this->attachmentService->delete($attachment);
                }
            }

            $driverProfile = $driverApplication->driverProfile()->updateOrCreate(
                ['status' => 'pending'],
                [
                    'driver_license_number' => $validated['driver_license_number'],
                    'home_address' => $validated['home_address'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                    'zip_code' => $validated['zip_code'],
                ]
            );

            $this->attachmentService->store(
                $driverProfile,
                $validated['profile_picture_attachment'],
                'profile_picture',
                'public',
            );

            $this->attachmentService->store(
                $driverProfile,
                $validated['driver_license_front_attachment'],
                'driver_license_front',
                'private',
            );

            $this->attachmentService->store(
                $driverProfile,
                $validated['driver_license_back_attachment'],
                'driver_license_back',
                'private',
            );
        });

        return response()->json([
            'code' => 'Profile_Updated',
            'message' => "The driver's profile has been updated",
        ], 200);
    }

    public function me()
    {
        $user = auth('api')->user()->load('driverApplication.driverProfiles');
    }

    public function getProfileCard(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.driverApplication')->find($user['user_id']);
        $driverProfile = $user->driverProfile;
        $driverApplication = $driverProfile?->driverApplication ?? null;

        return response()->json([
            'data' => $driverProfile ? [
                'user_id' => $user->user_id,
                'name' => "{$user->first_name} {$user->last_name}",
                'rating' => $driverProfile->rating,
                'plate' => $driverProfile->license_plate_number,
                'body' => $driverProfile->body_number,
                'color' => $driverProfile->vehicle_color,
                'type' => $driverProfile->vehicle_type,
                'status' => $driverApplication?->status,
                'rejected_reason' => $driverApplication?->status === 'rejected'
                    ? $driverApplication->rejected_reason
                    : null,
            ] : null,
        ], 200);
    }

    public function getUserInfo(Request $request)
    {
        $user = $request->user();
        $email = $user['email'];
        $user = User::with(['driverProfile', 'credit'])->find($user['user_id']);

        return response()->json([
            // Personal
            'first_name' => $user->first_name,
            'middle_name' => $user->middle_name,
            'last_name' => $user->last_name,
            'email' => $email,
            'phone_number' => $user->phone_number,

            // Address (lives on driverProfile)
            'home_address' => $user->driverProfile?->home_address ?? null,
            'city' => $user->driverProfile?->city ?? null,
            'province' => $user->driverProfile?->province ?? null,
            'zip_code' => $user->driverProfile?->zip_code ?? null,

            // License & franchise numbers — previously missing
            'driver_license_number' => $user->driverProfile?->driver_license_number ?? null,
            'ltfrb_case_number' => $user->driverProfile?->ltfrb_case_number ?? null,

            // Vehicle registration dates — previously missing
            'vehicle_registration_date' => $user->driverProfile?->vehicle_registration_date ?? null,

            'credit_balance' => $user->credit?->balance ?? null,
        ]);
    }
}
