<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attachment;
use App\Models\DriverProfile;
use App\Models\User;
use App\Http\Requests\DriverProfileRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UserAccountRequest;
use Illuminate\Support\Arr;
use Kreait\Firebase\Exception\Auth\EmailExists;
use Kreait\Firebase\Exception\AuthException;
use Kreait\Firebase\Exception\FirebaseException;
use App\Services\CampaignService;


class DriverAccountController extends Controller
{
    public function createProfile(DriverProfileRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();
        $driverID = $user['user_id'];
        $validated['user_id'] = $driverID;

        DB::transaction(function () use ($validated, $driverID) {
            $driverProfile = DriverProfile::create($validated);
            $driverProfile->driverApplication()->create();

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
            'code'    => 'Profile_Updated',
            'message' => "The driver's profile has been updated",
        ], 200);
    }

    public function getProfileCard(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.driverApplication')->find($user['user_id']);
        $driverProfile    = $user->driverProfile;
        $driverApplication = $driverProfile?->driverApplication ?? null;

        return response()->json([
            'data' => $driverProfile ? [
                'user_id' => $user->user_id,
                'name'    => "{$user->first_name} {$user->last_name}",
                'rating'  => $driverProfile->rating,
                'plate'   => $driverProfile->license_plate_number,
                'body'    => $driverProfile->body_number,
                'color'   => $driverProfile->vehicle_color,
                'type'    => $driverProfile->vehicle_type,
                'status'  => $driverApplication->status,
            ] : null,
        ], 200);
    }

    /**
     * Returns all user + driver profile fields needed by MyDocumentsPage.
     *
     * Fields added vs original:
     *   - driver_license_number
     *   - ltfrb_case_number
     *   - vehicle_registration_date
     *   - vehicle_registration_expiry
     */
    public function getUserInfo(Request $request)
    {
        $user  = $request->user();
        $email = $user['email'];
        $user  = User::with('driverProfile')->find($user['user_id']);

        return response()->json([
            // Personal
            'first_name'   => $user->first_name,
            'middle_name'  => $user->middle_name,
            'last_name'    => $user->last_name,
            'email'        => $email,
            'phone_number' => $user->phone_number,

            // Address (lives on driverProfile)
            'home_address' => $user->driverProfile?->home_address             ?? null,
            'city'         => $user->driverProfile?->city                     ?? null,
            'province'     => $user->driverProfile?->province                 ?? null,
            'zip_code'     => $user->driverProfile?->zip_code                 ?? null,

            // License & franchise numbers — previously missing
            'driver_license_number' => $user->driverProfile?->driver_license_number ?? null,
            'ltfrb_case_number'     => $user->driverProfile?->ltfrb_case_number     ?? null,

            // Vehicle registration dates — previously missing
            'vehicle_registration_date'   => $user->driverProfile?->vehicle_registration_date   ?? null,
            'vehicle_registration_expiry' => $user->driverProfile?->vehicle_registration_expiry ?? null,
        ]);
    }

    public function createDriverAccount(UserAccountRequest $request)
    {
        $validated = $request->validated();

        $auth = app('firebase.auth');

        try {
            $user = $auth->createUser([
                'email'         => $validated['email'],
                'emailVerified' => false,
                'password'      => $validated['password'],
                'disabled'      => false,
            ]);
        } catch (EmailExists $e) {
            return response()->json([
                'error'   => 'Email_Exists',
                'message' => 'Email already exists',
            ], 422);
        } catch (AuthException $e) {
            return response()->json([
                'error'   => 'Auth_Error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (FirebaseException $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'type'  => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'type'  => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        }

        $userData              = Arr::only($validated, ['first_name', 'middle_name', 'last_name', 'phone_number']);
        $userData['user_id']   = $user->uid;
        $userData['role']      = 'driver';

        $driver  = User::create($userData);
        $rewards = CampaignService::redeemSignupReward($driver);

        return response()->json([
            'type'    => 'Account_Created',
            'message' => 'User account created successfully',
            'rewards' => $rewards,
        ], 201);
    }

    public function verifyLogin(Request $request)
    {
        $user    = $request->user();
        $user    = User::find($user['user_id']);
        $rewards = CampaignService::redeemLoginReward($user);

        return response()->json([
            'type'    => 'Login_Success',
            'message' => 'Account logged in successfully',
            'rewards' => $rewards,
        ], 200);
    }

    // ── Document image endpoints ─────────────────────────────────────────────
    //
    // All six follow the exact same pattern:
    //   1. Authenticate the user via $request->user()
    //   2. Eager-load the specific attachment relationship
    //   3. Return 404 JSON if the profile / attachment / file is missing
    //   4. Stream the file with response()->file() so Content-Disposition is
    //      "inline" — Dio ResponseType.bytes reads it the same way but it
    //      avoids the browser triggering a download when tested via curl/Postman.
    //      Switch back to response()->download() if you prefer forced download.

    public function getProfilePicture(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.profilePictureAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type'    => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->profilePictureAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type'    => 'Missing_Profile_Picture',
                'message' => "Requested driver doesn't have a profile picture attachment",
            ], 404);
        }

        $filepath = storage_path('app/private/attachments/' . $attachment->file_path);
        if (!file_exists($filepath)) {
            return response()->json([
                'type'    => 'File_Not_Found',
                'message' => "The profile picture file was not found on the server",
            ], 404);
        }

        return response()->file($filepath);
    }

    public function getDriverLicense(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.driverLicenseAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type'    => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->driverLicenseAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type'    => 'Missing_Driver_License',
                'message' => "Requested driver doesn't have a driver's license attachment",
            ], 404);
        }

        $filepath = storage_path('app/private/attachments/' . $attachment->file_path);
        if (!file_exists($filepath)) {
            return response()->json([
                'type'    => 'File_Not_Found',
                'message' => "The driver's license file was not found on the server",
            ], 404);
        }

        return response()->file($filepath);
    }

    public function getLicensePlate(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.licensePlateAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type'    => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->licensePlateAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type'    => 'Missing_License_Plate',
                'message' => "Requested driver doesn't have a license plate photo attachment",
            ], 404);
        }

        $filepath = storage_path('app/private/attachments/' . $attachment->file_path);
        if (!file_exists($filepath)) {
            return response()->json([
                'type'    => 'File_Not_Found',
                'message' => "The license plate photo file was not found on the server",
            ], 404);
        }

        return response()->file($filepath);
    }

    public function getVehiclePhoto(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.vehiclePhotoAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type'    => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->vehiclePhotoAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type'    => 'Missing_Vehicle_Photo',
                'message' => "Requested driver doesn't have a vehicle photo attachment",
            ], 404);
        }

        $filepath = storage_path('app/private/attachments/' . $attachment->file_path);
        if (!file_exists($filepath)) {
            return response()->json([
                'type'    => 'File_Not_Found',
                'message' => "The vehicle photo file was not found on the server",
            ], 404);
        }

        return response()->file($filepath);
    }

    public function getLtfrbFranchise(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.ltfrbFranchiseAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type'    => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->ltfrbFranchiseAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type'    => 'Missing_Ltfrb_Franchise',
                'message' => "Requested driver doesn't have an LTFRB franchise attachment",
            ], 404);
        }

        $filepath = storage_path('app/private/attachments/' . $attachment->file_path);
        if (!file_exists($filepath)) {
            return response()->json([
                'type'    => 'File_Not_Found',
                'message' => "The LTFRB franchise file was not found on the server",
            ], 404);
        }

        return response()->file($filepath);
    }

    public function getOrcr(Request $request)
    {
        $user = $request->user();
        $user = User::with('driverProfile.orcrAttachment')->find($user['user_id']);

        if (!$user->driverProfile) {
            return response()->json([
                'type'    => 'Missing_Driver_Profile',
                'message' => "Requested driver doesn't have a driver profile",
            ], 404);
        }

        $attachment = $user->driverProfile->orcrAttachment;
        if (!$attachment || !$attachment->file_path) {
            return response()->json([
                'type'    => 'Missing_Orcr',
                'message' => "Requested driver doesn't have an OR/CR attachment",
            ], 404);
        }

        $filepath = storage_path('app/private/attachments/' . $attachment->file_path);
        if (!file_exists($filepath)) {
            return response()->json([
                'type'    => 'File_Not_Found',
                'message' => "The OR/CR file was not found on the server",
            ], 404);
        }

        return response()->file($filepath);
    }
}