<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CustomerProfileRequest;
use App\Http\Resources\Client\CustomerProfileResource;
use App\Services\Resolvers\Customer\CustomerContextResolver;
use Illuminate\Support\Facades\DB;
use App\Services\AttachmentService;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Customer Profile", description: "Endpoints for managing customer profile and details")]
class CustomerProfileController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

    #[OA\Post(
        path: "/customer/me/update",
        summary: "Create or update customer profile",
        description: "Updates customer first name, last name, and optional profile picture attachment",
        tags: ["Customer Profile"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["first_name", "last_name"],
                    properties: [
                        new OA\Property(property: "first_name", type: "string", example: "Maria"),
                        new OA\Property(property: "middle_name", type: "string", example: "Santos"),
                        new OA\Property(property: "last_name", type: "string", example: "Clara"),
                        new OA\Property(property: "profile_picture", type: "string", format: "binary")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Profile updated",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "Profile_Updated"),
                        new OA\Property(property: "message", type: "string", example: "Customer profile update successfully")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function updateOrCreateProfile(CustomerProfileRequest $request)
    {
        $user = auth('api')->user();
        $validated = $request->validated();
        
        DB::transaction(function () use ($user, $validated) {
            $customerProfile = $user->customerProfile()->updateOrCreate($validated);
            if (!$customerProfile->wasRecentlyCreated) {
                foreach ($customerProfile->attachments as $attachment) {
                    $this->attachmentService->delete($attachment);
                }
            }

            if (isset($validated['profile_picture']) && $validated['profile_picture']) {
                $this->attachmentService->store(
                    $customerProfile,
                    $validated['profile_picture'],
                    'profile_picture',
                    'public',
                );
            }
            
        });

        return response()->json([
            'type' => 'Profile_Updated',
            'message' => 'Customer profile update successfully',
        ], 200);
    }

    #[OA\Get(
        path: "/customer/me",
        summary: "Get customer profile details",
        description: "Retrieves profile information for the authenticated customer",
        tags: ["Customer Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Customer profile details"),
            new OA\Response(response: 404, description: "Profile missing")
        ]
    )]
    public function details()
    {
        $user = auth('api')->user()->load('customerProfile');
        
        if (!$user->customerProfile) {
            return response()->json([
                'code' => 'Profile_Missing',
                'message' => "Cannot get missing user profile details.",
            ], 404);
        }

        return new CustomerProfileResource($user->customerProfile);
    }

    #[OA\Get(
        path: "/customer/me/context",
        summary: "Get customer global status & runtime context",
        description: "Serves as the global status API for the customer mobile app. Resolves active booking state (booking ID, trip status, driver details, pickup/dropoff coordinates) and system app config.",
        tags: ["Customer Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Customer context resolved successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Context_Fetched"),
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "app_config",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "maintenance_mode", type: "boolean", example: false),
                                        new OA\Property(property: "min_customer_version", type: "string", example: "1.0.0"),
                                        new OA\Property(property: "min_driver_version", type: "string", example: "1.0.0")
                                    ]
                                ),
                                new OA\Property(
                                    property: "current_booking",
                                    type: "object",
                                    nullable: true,
                                    description: "Current active booking state for the customer, or null if no active booking exists.",
                                    properties: [
                                        new OA\Property(property: "booking_id", type: "integer", example: 101),
                                        new OA\Property(property: "status", type: "string", example: "searching", description: "searching | offered | on_the_way | trip_started | trip_ended"),
                                        new OA\Property(property: "service_type", type: "string", example: "four-wheels"),
                                        new OA\Property(property: "current_driver", type: "integer", nullable: true, example: 2),
                                        new OA\Property(
                                            property: "location",
                                            type: "object",
                                            properties: [
                                                new OA\Property(property: "pickup_longitude", type: "number", format: "float", example: 120.9842),
                                                new OA\Property(property: "pickup_latitude", type: "number", format: "float", example: 14.5995),
                                                new OA\Property(property: "dropoff_longitude", type: "number", format: "float", example: 121.0123),
                                                new OA\Property(property: "dropoff_latitude", type: "number", format: "float", example: 14.6100)
                                            ]
                                        ),
                                        new OA\Property(
                                            property: "meta",
                                            type: "object",
                                            properties: [
                                                new OA\Property(property: "customer_id", type: "integer", example: 5),
                                                new OA\Property(property: "customer_name", type: "string", example: "Maria Clara"),
                                                new OA\Property(property: "profile_picture_url", type: "string", nullable: true, example: "http://example.com/storage/photo.jpg"),
                                                new OA\Property(property: "phone_number", type: "string", example: "09123456789")
                                            ]
                                        )
                                    ]
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthenticated")
        ]
    )]
    public function getContext(CustomerContextResolver $resolver)
    {
        $user = auth('api')->user();
        $context = $resolver->resolve($user);
        return response()->json([
            'code' => 'Context_Fetched',
            'data' => $context,
        ], 200);
    }
}


