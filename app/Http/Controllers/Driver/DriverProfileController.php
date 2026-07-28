<?php

namespace App\Http\Controllers\Driver;

use App\Events\DriverRegisteredEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\DriverProfileRequest;
use App\Http\Requests\DriverApplicationRequest;
use App\Models\Attachment;
use App\Models\DriverData\DriverProfile;
use App\Models\User;
use App\Services\CampaignService;
use App\Services\Resolvers\Driver\DriverContextResolver;
use App\Settings\GeneralSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AttachmentService;
use App\Settings\DriverSettings;
use App\Http\Resources\Client\BasicDriverResource;
use App\Http\Resources\Client\FullDriverResource;
use App\Http\Resources\Client\DriverProfileCardResource;

class DriverProfileController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

    public function submitProfile(DriverProfileRequest $request)
    {
        $user = auth('api')->user()->load('driverProfile');

        if ($user->driverProfile && $user->driverProfile->status !== 'rejected') {
            return response()->json([
                'code' => 'Profile_Already_Exist',
                'message' => "The Driver Profile was already submitted.",
            ], 409);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($validated, $user) {
            $driverProfile = $user->driverProfile()->updateOrCreate([], [
                ...$validated,
                'status' => 'pending',
            ]);
            
            $driverApplication = $driverProfile->driverApplications()->updateOrCreate([], [
                ...$validated,
                'status' => 'pending',
            ]);

            $this->updateAttachments($driverApplication, $validated);

            if ($driverProfile->wasRecentlyCreated) {
                DB::afterCommit(function () use ($driverProfile) {
                    DriverRegisteredEvent::dispatch($driverProfile);
                });
            }
        });

        return response()->json([
            'code' => 'Profile_Submitted',
            'message' => "The driver's profile has been submitted successfully.",
        ], 200);
    }

    public function updateApplication(DriverApplicationRequest $request) 
    {
        $user = auth('api')->user()->load('driverProfile');
        $driverProfile = $user->driverProfile;

        if (!$driverProfile || $driverProfile->status === 'rejected') {
            return response()->json([
                'code' => 'Profile_Missing',
                'message' => "Cannot update missing driver profile.",
            ], 404);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($driverProfile, $validated) {
            $driverApplication = $driverProfile->driverApplications()->updateOrCreate(
                ['status' => 'pending'],
                [...$validated]);

            $this->updateAttachments($driverApplication, $validated);
        });

        return response()->json([
            'code' => 'Application_Updated',
            'message' => "The driver's application has been submitted successfully.",
        ], 200);
    }

    public function basicDetails()
    {
        $user = auth('api')->user()->load('driverProfile.driverApplications');

        if (!$user->driverProfile) {
            return response()->json([
                'code' => 'Profile_Missing',
                'message' => "Cannot get missing driver profile details.",
            ], 404);
        }

        $application = $user->driverProfile->current_application;
        return new BasicDriverResource($application);
    }

    public function fullDetails()
    {
        $user = auth('api')->user()->load('driverProfile.driverApplications');

        if (!$user->driverProfile) {
            return response()->json([
                'code' => 'Profile_Missing',
                'message' => "Cannot get missing driver profile details.",
            ], 404);
        }

        $application = $user->driverProfile->current_application;
        return new FullDriverResource($application);
    }

    public function profileCard()
    {
        $user = auth('api')->user()->load('driverProfile.driverApplications');

        if (!$user->driverProfile) {
            return response()->json([
                'code' => 'Profile_Missing',
                'message' => "Cannot get missing driver profile details.",
            ], 404);
        }
        
        $driverProfile = $user->driverProfile;
        $driverApplication = $driverProfile->current_application;

        if ($driverApplication->status !== 'approved') {
            return response()->json([
                'status' => $driverApplication->status,
            ], 200);
        }

        return new DriverProfileCardResource($driverProfile);
    }

    private function updateAttachments($driverApplication, $validated)
    {
        if (!$driverApplication->wasRecentlyCreated) {
            foreach ($driverApplication->attachments as $attachment) {
                $this->attachmentService->delete($attachment);
            }
        }

        $this->attachmentService->store(
            $driverApplication,
            $validated['profile_picture_attachment'],
            'profile_picture',
            'public',
        );

        $this->attachmentService->store(
            $driverApplication,
            $validated['driver_license_front_attachment'],
            'driver_license_front',
        );

        $this->attachmentService->store(
            $driverApplication,
            $validated['driver_license_back_attachment'],
            'driver_license_back',
        );
    }

    public function getContext(DriverContextResolver $resolver)
    {
        $user = auth('api')->user();
        $context = $resolver->resolve($user);
        return response()->json([
            'code' => 'Context_Fetched',
            'data' => $context,
        ], 200);
    }
}
