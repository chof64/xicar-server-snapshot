<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Profile", description: "Endpoints for managing driver application and profile details")]
class DriverProfileDocs
{
    #[OA\Get(
        path: "/driver/me",
        summary: "Get basic driver details",
        description: "Retrieves basic profile summary and application status for the authenticated driver",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Basic driver details returned",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "profile_picture_link", type: "string", example: "https://example.com/storage/profile.jpg"),
                                new OA\Property(property: "first_name", type: "string", example: "Juan"),
                                new OA\Property(property: "middle_name", type: "string", example: "Dela"),
                                new OA\Property(property: "last_name", type: "string", example: "Cruz"),
                                new OA\Property(property: "suffix", type: "string", nullable: true, example: "Jr."),
                                new OA\Property(property: "phone_number", type: "string", example: "09123456789"),
                                new OA\Property(property: "status", type: "string", example: "approved", description: "approved | pending | rejected")
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Driver profile missing",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Missing"),
                        new OA\Property(property: "message", type: "string", example: "Cannot get missing driver profile details.")
                    ]
                )
            )
        ]
    )]
    public function basicDetails() {}

    #[OA\Get(
        path: "/driver/me/context",
        summary: "Get driver global status & runtime context",
        description: "Serves as the primary global status API for the driver mobile app. Resolves application approval status, duty status (online/offline state, vehicle ID, live coordinates, active booking details if any), and system configuration.",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver runtime context resolved successfully",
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
                                    property: "driver_application_status",
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "status", type: "string", enum: ["approved", "pending", "rejected", "profile_incomplete", "unsubmitted"], example: "approved"),
                                        new OA\Property(property: "can_go_online", type: "boolean", example: true),
                                        new OA\Property(property: "rejection_reason", type: "string", nullable: true, example: null)
                                    ]
                                ),
                                new OA\Property(
                                    property: "duty_status",
                                    type: "object",
                                    nullable: true,
                                    description: "Driver online duty status & active booking details. Returns null if driver is offline.",
                                    properties: [
                                        new OA\Property(property: "is_online", type: "boolean", example: true),
                                        new OA\Property(property: "status", type: "string", example: "occupied", description: "available | notified | occupied"),
                                        new OA\Property(property: "vehicle_id", type: "integer", nullable: true, example: 1),
                                        new OA\Property(
                                            property: "location",
                                            type: "object",
                                            nullable: true,
                                            properties: [
                                                new OA\Property(property: "latitude", type: "number", format: "float", example: 14.5995),
                                                new OA\Property(property: "longitude", type: "number", format: "float", example: 120.9842)
                                            ]
                                        ),
                                        new OA\Property(
                                            property: "active_booking",
                                            type: "object",
                                            nullable: true,
                                            description: "Active booking assigned to driver, if any",
                                            properties: [
                                                new OA\Property(property: "booking_id", type: "integer", example: 101),
                                                new OA\Property(property: "status", type: "string", example: "on_the_way", description: "offered | on_the_way | trip_started | trip_ended"),
                                                new OA\Property(property: "service_type", type: "string", example: "four-wheels"),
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
                                                        new OA\Property(property: "profile_picture_url", type: "string", nullable: true, example: "https://example.com/storage/customer.jpg"),
                                                        new OA\Property(property: "phone_number", type: "string", example: "09123456789")
                                                    ]
                                                )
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
                        new OA\Property(property: "home_address", type: "string", example: "123 Rizal Ave"),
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
            new OA\Response(
                response: 409,
                description: "Profile already exists",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Already_Exist"),
                        new OA\Property(property: "message", type: "string", example: "The Driver Profile was already submitted.")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function submitProfile() {}

    #[OA\Get(
        path: "/driver/me/full",
        summary: "Get full driver profile details",
        description: "Retrieves complete driver profile details including address, license documents, and rider number",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Full driver details returned",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "user_id", type: "integer", example: 10),
                                new OA\Property(property: "first_name", type: "string", example: "Juan"),
                                new OA\Property(property: "middle_name", type: "string", example: "Dela"),
                                new OA\Property(property: "last_name", type: "string", example: "Cruz"),
                                new OA\Property(property: "suffix", type: "string", nullable: true, example: "Jr."),
                                new OA\Property(property: "phone_number", type: "string", example: "09123456789"),
                                new OA\Property(property: "home_address", type: "string", example: "123 Rizal Ave"),
                                new OA\Property(property: "city", type: "string", example: "Manila"),
                                new OA\Property(property: "province", type: "string", example: "Metro Manila"),
                                new OA\Property(property: "zip_code", type: "integer", example: 1000),
                                new OA\Property(property: "rider_number", type: "string", nullable: true, example: "RIDER-2026-888"),
                                new OA\Property(property: "driver_license_number", type: "string", example: "N01-12-345678"),
                                new OA\Property(property: "driver_license_expiration_date", type: "string", format: "date", example: "2028-12-31"),
                                new OA\Property(property: "driver_license_front_link", type: "string", example: "https://example.com/storage/dl_front.jpg"),
                                new OA\Property(property: "driver_license_back_link", type: "string", example: "https://example.com/storage/dl_back.jpg")
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Driver profile missing",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Missing"),
                        new OA\Property(property: "message", type: "string", example: "Cannot get missing driver profile details.")
                    ]
                )
            )
        ]
    )]
    public function fullDetails() {}

    #[OA\Get(
        path: "/driver/me/profile-card",
        summary: "Get driver profile card",
        description: "Retrieves approved driver profile card information along with active services and approved vehicles",
        tags: ["Driver Profile"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Driver profile card returned or application status",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "object",
                            properties: [
                                new OA\Property(property: "first_name", type: "string", example: "Juan"),
                                new OA\Property(property: "middle_name", type: "string", example: "Dela"),
                                new OA\Property(property: "last_name", type: "string", example: "Cruz"),
                                new OA\Property(property: "suffix", type: "string", nullable: true, example: "Jr."),
                                new OA\Property(property: "status", type: "string", example: "approved"),
                                new OA\Property(
                                    property: "driver_services",
                                    type: "array",
                                    items: new OA\Items(
                                        type: "object",
                                        properties: [
                                            new OA\Property(property: "id", type: "integer", example: 1),
                                            new OA\Property(property: "service_type", type: "string", example: "four-wheels"),
                                            new OA\Property(property: "rating", type: "number", format: "float", example: 4.95),
                                            new OA\Property(
                                                property: "vehicles",
                                                type: "array",
                                                items: new OA\Items(
                                                    type: "object",
                                                    properties: [
                                                        new OA\Property(property: "id", type: "integer", example: 1),
                                                        new OA\Property(property: "vehicle_type", type: "string", example: "Sedan"),
                                                        new OA\Property(property: "license_plate_number", type: "string", example: "ABC-1234"),
                                                        new OA\Property(property: "vehicle_color", type: "string", example: "Black"),
                                                        new OA\Property(property: "status", type: "string", example: "approved")
                                                    ]
                                                )
                                            )
                                        ]
                                    )
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Driver profile missing",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Missing"),
                        new OA\Property(property: "message", type: "string", example: "Cannot get missing driver profile details.")
                    ]
                )
            )
        ]
    )]
    public function profileCard() {}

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
            new OA\Response(
                response: 404,
                description: "Profile missing",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "code", type: "string", example: "Profile_Missing"),
                        new OA\Property(property: "message", type: "string", example: "Cannot update missing driver profile.")
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function updateApplication() {}
}
