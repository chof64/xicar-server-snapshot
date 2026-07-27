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
        summary: "Get customer runtime context",
        description: "Resolves current customer runtime context (app configuration and active booking state)",
        tags: ["Customer Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Customer context resolved",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Context_Fetched"),
                        new OA\Property(property: "data", type: "object")
                    ]
                )
            )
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

