<?php

namespace App\Http\Controllers\Driver;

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
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Profile", description: "Endpoints for managing driver application and profile details")]
class DriverProfileController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

    #[OA\Post(
        path: "/driver/me/submit-profile",
        summary: "Submit driver profile and application",
        description: "Submits new driver profile information along with license and profile picture attachments",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["first_name", "last_name", "driver_license_number", "driver_license_expiration_date", "home_address", "city", "province", "zip_code", "profile_picture_attachment", "driver_license_front_attachment", "driver_license_back_attachment"],
                    properties: [
                        new OA\Property(property: "first_name", type: "string", example: "Juan"),
                        new OA\Property(property: "middle_name", type: "string", example: "Dela"),
                        new OA\Property(property: "last_name", type: "string", example: "Cruz"),
                        new OA\Property(property: "suffix", type: "string", example: "Jr."),
                        new OA\Property(property: "driver_license_number", type: "string", example: "N01-12-345678"),
                        new OA\Property(property: "driver_license_expiration_date", type: "string", format: "date", example: "2028-12-31"),
                        new OA\Property(property: "home_address", type: "string", example: "123 Main St"),
                        new OA\Property(property: "city", type: "string", example: "Manila"),
                        new OA\Property(property: "province", type: "string", example: "Metro Manila"),
                        new OA\Property(property: "zip_code", type: "integer", example: 1000),
                        new OA\Property(property: "profile_picture_attachment", type: "string", format: "binary"),
                        new OA\Property(property: "driver_license_front_attachment", type: "string", format: "binary"),
                        new OA\Property(property: "driver_license_back_attachment", type: "string", format: "binary")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Profile submitted successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Submitted"),
                        new OA\Property(property: "message", type: "string", example: "The driver's profile has been submitted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 409, description: "Profile already exists"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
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
        });

        return response()->json([
            'code' => 'Profile_Submitted',
            'message' => "The driver's profile has been submitted successfully.",
        ], 200);
    }

    #[OA\Post(
        path: "/driver/me/update-application",
        summary: "Update driver application",
        description: "Updates an existing pending or resubmitted driver application details and attachments",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["driver_license_number", "driver_license_expiration_date", "profile_picture_attachment", "driver_license_front_attachment", "driver_license_back_attachment"],
                    properties: [
                        new OA\Property(property: "driver_license_number", type: "string", example: "N01-12-345678"),
                        new OA\Property(property: "driver_license_expiration_date", type: "string", format: "date", example: "2028-12-31"),
                        new OA\Property(property: "profile_picture_attachment", type: "string", format: "binary"),
                        new OA\Property(property: "driver_license_front_attachment", type: "string", format: "binary"),
                        new OA\Property(property: "driver_license_back_attachment", type: "string", format: "binary")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Application updated successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Application_Updated"),
                        new OA\Property(property: "message", type: "string", example: "The driver's application has been submitted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Profile missing"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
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

    #[OA\Get(
        path: "/driver/me",
        summary: "Get basic driver details",
        description: "Retrieves basic profile and current application summary for the authenticated driver",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Basic driver details returned"),
            new OA\Response(response: 404, description: "Driver profile missing")
        ]
    )]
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

    #[OA\Get(
        path: "/driver/me/full",
        summary: "Get full driver profile details",
        description: "Retrieves complete profile details including application status and document attachments",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Full driver details returned"),
            new OA\Response(response: 404, description: "Driver profile missing")
        ]
    )]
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

    #[OA\Get(
        path: "/driver/me/profile-card",
        summary: "Get driver profile card",
        description: "Retrieves approved driver profile card information for active display",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Driver profile card returned or application status"),
            new OA\Response(response: 404, description: "Driver profile missing")
        ]
    )]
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

    #[OA\Get(
        path: "/driver/me/context",
        summary: "Get driver runtime context",
        description: "Resolves dynamic runtime context for driver (app settings, active vehicle, state)",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Context resolved successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Context_Fetched"),
                        new OA\Property(property: "data", type: "object")
                    ]
                )
            )
        ]
    )]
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

