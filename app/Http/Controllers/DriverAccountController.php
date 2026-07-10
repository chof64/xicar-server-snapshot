<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverProfileRequest;
use App\Http\Requests\UserAccountRequest;
use App\Models\Attachment;
use App\Models\DriverProfile;
use App\Models\User;
use App\Services\CampaignService;
use App\Settings\GeneralSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Exception\Auth\EmailExists;
use Kreait\Firebase\Exception\AuthException;
use Kreait\Firebase\Exception\FirebaseException;
use App\Models\Appeal;

class DriverAccountController extends Controller
{
    public function createProfile(DriverProfileRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];
        $validated['user_id'] = $driverID;

        DB::transaction(function () use ($validated, $driverID) {
            $driverProfile = DriverProfile::where('user_id', $driverID)->first();
            $isUpdate = $driverProfile !== null;

            if ($isUpdate) {
                $driverProfile->update($validated);
            } else {
                $driverProfile = DriverProfile::create($validated);
            }

            $driverApplication = $driverProfile->driverApplication;
            if (!$driverApplication) {
                $driverApplication = $driverProfile->driverApplication()->create();
            } elseif ($isUpdate && $driverApplication->status === 'approved') {
                $driverApplication->update(['status' => 're-approval']);
            }

            Attachment::saveAttachment(
                $driverProfile,
                $validated['profile_picture_attachment'],
                "image/{$driverID}",
                'profile_picture',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['driver_license_attachment'],
                "image/{$driverID}/documents",
                'driver_license',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['license_plate_attachment'],
                "image/{$driverID}/documents",
                'license_plate',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['vehicle_photo_attachment'],
                "image/{$driverID}/documents",
                'vehicle_photo',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['ltfrb_franchise_attachment'],
                "image/{$driverID}/documents",
                'ltfrb_franchise',
            );
            Attachment::saveAttachment(
                $driverProfile,
                $validated['orcr_attachment'],
                "image/{$driverID}/documents",
                'orcr',
            );
        });

        return response()->json([
            'code' => 'Profile_Updated',
            'message' => "The driver's profile has been updated",
        ], 200);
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

    public function createDriverAccount(UserAccountRequest $request)
    {
        $validated = $request->validated();

        $auth = app('firebase.auth');

        try {
            $user = $auth->createUser([
                'email' => $validated['email'],
                'emailVerified' => false,
                'password' => $validated['password'],
                'disabled' => false,
            ]);
        } catch (EmailExists $e) {
            return response()->json([
                'error' => 'Email_Exists',
                'message' => 'Email already exists',
            ], 422);
        } catch (AuthException $e) {
            return response()->json([
                'error' => 'Auth_Error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (FirebaseException $e) {
            \Log::error($e->getMessage());

            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());

            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        }

        $userData = Arr::only($validated, ['first_name', 'middle_name', 'last_name', 'phone_number']);
        $userData['user_id'] = $user->uid;
        $userData['role'] = 'driver';

        $driver = User::create($userData);
        $rewards = CampaignService::redeemSignupReward($driver);

        return response()->json([
            'type' => 'Account_Created',
            'message' => 'User account created successfully',
            'rewards' => $rewards,
        ], 201);
    }

    public function verifyLogin(Request $request, GeneralSettings $settings)
    {
        $validated = $request->validate([
            'fcm_token' => 'sometimes|string',
        ]);
        $appVersion = $request->input('X-App-Version', '0.0.0');
        $user = $request->user();
        $user = User::find($user['user_id']);
        $rewards = CampaignService::redeemLoginReward($user);

        $updateRequired = version_compare($appVersion, $settings->MinimumDriverAppVersion, '<');

        if ($updateRequired) {
            return response()->json([
                'code' => 'Update_Required',
                'message' => 'Your app is outdated. Please update to continue.',
                'new_version' => $settings->MinimumDriverAppVersion,
            ], 426);
        }

        if(array_key_exists('fcm_token', $validated)) {
            $user->fcmTokens()->firstOrCreate([
                'token' => $validated['fcm_token'],
            ]);
        }

        return response()->json([
            'type' => 'Login_Success',
            'message' => 'Account logged in successfully',
            'rewards' => $rewards,
        ], 200);
    }

    /**
     * Returns the suspension status for the authenticated driver.
     * This route is exempt from the suspension 403 block so the app can
     * always fetch the reason/duration and render a proper suspended screen.
     */
    public function getSuspensionStatus(Request $request)
    {
        $user = $request->user();
        $dbUser = User::with('driverProfile')->find($user['user_id']);

        if (!$dbUser || !$dbUser->driverProfile) {
            return response()->json([
                'type'        => 'No_Profile',
                'is_suspended' => false,
            ], 200);
        }

        $profile = $dbUser->driverProfile;

        // If no suspended_until or it has already passed
        if (!$profile->suspended_until || \Carbon\Carbon::parse($profile->suspended_until)->isPast()) {
            return response()->json([
                'type'        => 'Not_Suspended',
                'is_suspended' => false,
            ], 200);
        }

        $suspendedUntil = \Carbon\Carbon::parse($profile->suspended_until);

        return response()->json([
            'type'             => 'Suspended',
            'is_suspended'     => true,
            'suspension_reason' => $profile->suspension_reason,
            'suspended_until'  => $suspendedUntil->toIso8601String(),
            'remaining_hours'  => (int) now()->diffInHours($suspendedUntil, false),
            'remaining_days'   => (int) now()->diffInDays($suspendedUntil, false),
        ], 200);
    }

    public function getProfilePicture(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.profilePictureAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->profilePictureAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type' => 'Missing_Profile_Picture',
                'message' => "Requested driver doesn't have a profile picture attachment",
            ], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json([
                'type' => 'File_Not_Found',
                'message' => 'The profile picture file was not found in storage',
            ], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function getPublicProfilePicture(Request $request, string $driverID)
    {
        if (!$request->hasValidSignature()) {
            abort(403);
        }
        $user = User::with('driverProfile.profilePictureAttachment')->find($driverID);
        $attachment = $user?->driverProfile?->profilePictureAttachment;

        if (!$attachment || !$attachment->file_path) {
            return response()->json(['code' => 'No_Profile_Picture'], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json(['code' => 'No_Profile_Picture'], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function getDriverLicense(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.driverLicenseAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->driverLicenseAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type' => 'Missing_Driver_License',
                'message' => "Requested driver doesn't have a driver's license attachment",
            ], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json([
                'type' => 'File_Not_Found',
                'message' => "The driver's license file was not found in storage",
            ], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function getLicensePlate(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.licensePlateAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->licensePlateAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type' => 'Missing_License_Plate',
                'message' => "Requested driver doesn't have a license plate photo attachment",
            ], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json([
                'type' => 'File_Not_Found',
                'message' => 'The license plate photo file was not found in storage',
            ], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function getVehiclePhoto(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.vehiclePhotoAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->vehiclePhotoAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type' => 'Missing_Vehicle_Photo',
                'message' => "Requested driver doesn't have a vehicle photo attachment",
            ], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json([
                'type' => 'File_Not_Found',
                'message' => 'The vehicle photo file was not found in storage',
            ], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function getLtfrbFranchise(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.ltfrbFranchiseAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->ltfrbFranchiseAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type' => 'Missing_Ltfrb_Franchise',
                'message' => "Requested driver doesn't have an LTFRB franchise attachment",
            ], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json([
                'type' => 'File_Not_Found',
                'message' => 'The LTFRB franchise file was not found in storage',
            ], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function getOrcr(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.orcrAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->orcrAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type' => 'Missing_Orcr',
                'message' => "Requested driver doesn't have an OR/CR attachment",
            ], 404);
        }

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            return response()->json([
                'type' => 'File_Not_Found',
                'message' => 'The OR/CR file was not found in storage',
            ], 404);
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function submitAppeal(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = $request->user();
        $dbUser = User::with('driverProfile')->findOrFail($user['user_id']);
        $profile = $dbUser->driverProfile;
        $isSuspended = $profile && $profile->suspended_until && \Carbon\Carbon::parse($profile->suspended_until)->isFuture();

        if (!$isSuspended) {
            return response()->json([
                'type' => 'Not_Suspended',
                'message' => 'Only suspended accounts can submit appeals',
            ], 400);
        }

        // Keep track of pending appeals
        $appeal = Appeal::updateOrCreate(
            ['user_id' => $dbUser->user_id, 'status' => 'pending'],
            ['message' => $request->message]
        );

        return response()->json([
            'code' => 'Appeal_Submitted',
            'message' => 'Your appeal has been submitted successfully and is under review.',
        ], 200);
    }
}
