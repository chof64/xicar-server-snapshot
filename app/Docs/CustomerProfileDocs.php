<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Customer Profile", description: "Endpoints for managing customer profile and details")]
class CustomerProfileDocs
{
    #[OA\Get(
        path: "/customer/me",
        summary: "Get customer profile details",
        description: "Retrieves profile information for the authenticated customer",
        tags: ["Customer Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Customer profile details returned",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "first_name", type: "string", example: "Maria"),
                                new OA\Property(property: "middle_name", type: "string", nullable: true, example: "Santos"),
                                new OA\Property(property: "last_name", type: "string", example: "Clara"),
                                new OA\Property(property: "phone_number", type: "string", example: "09123456789"),
                                new OA\Property(property: "profile_picture_link", type: "string", nullable: true, example: "https://example.com/storage/profile.jpg")
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Profile missing",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Missing"),
                        new OA\Property(property: "message", type: "string", example: "Cannot get missing user profile details.")
                    ]
                )
            )
        ]
    )]
    public function details() {}

    #[OA\Get(
        path: "/customer/me/context",
        summary: "Get customer global status & runtime context",
        description: "Serves as the global status API for the customer mobile app. Resolves active booking state (booking ID, trip status, assigned driver ID, pickup/dropoff coordinates) and system app config.",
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
                                                new OA\Property(property: "profile_picture_url", type: "string", nullable: true, example: "https://example.com/storage/photo.jpg"),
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
    public function getContext() {}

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
                description: "Profile updated successfully",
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
    public function updateOrCreateProfile() {}
}
