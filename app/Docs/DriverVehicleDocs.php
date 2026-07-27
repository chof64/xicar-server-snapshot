<?php

namespace App\Docs;

use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Vehicles", description: "Endpoints for managing driver registered vehicles")]
class DriverVehicleDocs
{
    #[OA\Get(
        path: "/driver/me/vehicles",
        summary: "List driver vehicles",
        description: "Retrieves all registered vehicles for the authenticated driver",
        tags: ["Driver Vehicles"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "List of driver vehicles")
        ]
    )]
    public function getVehicles() {}

    #[OA\Post(
        path: "/driver/me/vehicles",
        summary: "Register new vehicle",
        description: "Creates a new vehicle profile under driver's service type with necessary document attachments",
        tags: ["Driver Vehicles"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["service_type", "ltfrb_case_number", "vehicle_type", "license_plate_number", "vehicle_color", "vehicle_registration_date", "license_plate_attachment", "ltfrb_franchise_attachments", "orcr_attachments", "vehicle_photo_attachments"],
                    properties: [
                        new OA\Property(property: "service_type", type: "string", enum: ["four-wheels", "two-wheels"], example: "four-wheels"),
                        new OA\Property(property: "ltfrb_case_number", type: "string", example: "CASE-2026-001"),
                        new OA\Property(property: "vehicle_type", type: "string", example: "Sedan"),
                        new OA\Property(property: "license_plate_number", type: "string", example: "ABC-1234"),
                        new OA\Property(property: "vehicle_color", type: "string", example: "Black"),
                        new OA\Property(property: "vehicle_registration_date", type: "string", format: "date", example: "2024-01-15"),
                        new OA\Property(property: "license_plate_attachment", type: "string", format: "binary"),
                        new OA\Property(property: "ltfrb_franchise_attachments[]", type: "array", items: new OA\Items(type: "string", format: "binary")),
                        new OA\Property(property: "orcr_attachments[]", type: "array", items: new OA\Items(type: "string", format: "binary")),
                        new OA\Property(property: "vehicle_photo_attachments[]", type: "array", items: new OA\Items(type: "string", format: "binary"))
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Vehicle created successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "Vehicle_Created"),
                        new OA\Property(property: "message", type: "string", example: "The vehicle has been created successfully.")
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Driver not registered"),
            new OA\Response(response: 422, description: "Vehicle limit reached or validation error")
        ]
    )]
    public function createVehicle() {}

    #[OA\Get(
        path: "/driver/me/vehicles/{vehicleID}",
        summary: "View vehicle details",
        description: "Retrieves details of a specific vehicle owned by the authenticated driver",
        tags: ["Driver Vehicles"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "vehicleID", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1)
        ],
        responses: [
            new OA\Response(response: 200, description: "Vehicle details returned"),
            new OA\Response(response: 403, description: "Unauthorized access to vehicle"),
            new OA\Response(response: 404, description: "Vehicle not found")
        ]
    )]
    public function viewVehicle() {}

    #[OA\Put(
        path: "/driver/me/vehicles/{vehicleID}",
        summary: "Update vehicle details",
        description: "Updates an existing vehicle owned by the driver",
        tags: ["Driver Vehicles"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "vehicleID", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1)
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["service_type", "ltfrb_case_number", "vehicle_type", "license_plate_number", "vehicle_color", "vehicle_registration_date", "license_plate_attachment", "ltfrb_franchise_attachments", "orcr_attachments", "vehicle_photo_attachments"],
                    properties: [
                        new OA\Property(property: "service_type", type: "string", enum: ["four-wheels", "two-wheels"]),
                        new OA\Property(property: "ltfrb_case_number", type: "string"),
                        new OA\Property(property: "vehicle_type", type: "string"),
                        new OA\Property(property: "license_plate_number", type: "string"),
                        new OA\Property(property: "vehicle_color", type: "string"),
                        new OA\Property(property: "vehicle_registration_date", type: "string", format: "date"),
                        new OA\Property(property: "license_plate_attachment", type: "string", format: "binary"),
                        new OA\Property(property: "ltfrb_franchise_attachments[]", type: "array", items: new OA\Items(type: "string", format: "binary")),
                        new OA\Property(property: "orcr_attachments[]", type: "array", items: new OA\Items(type: "string", format: "binary")),
                        new OA\Property(property: "vehicle_photo_attachments[]", type: "array", items: new OA\Items(type: "string", format: "binary"))
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Vehicle updated successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "Vehicle_Updated"),
                        new OA\Property(property: "message", type: "string", example: "The vehicle has been updated successfully.")
                    ]
                )
            ),
            new OA\Response(response: 403, description: "Unauthorized or invalid state"),
            new OA\Response(response: 404, description: "Vehicle missing")
        ]
    )]
    public function updateVehicle() {}

    #[OA\Delete(
        path: "/driver/me/vehicles/{vehicleID}",
        summary: "Delete vehicle",
        description: "Deletes a vehicle profile owned by the authenticated driver",
        tags: ["Driver Vehicles"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "vehicleID", in: "path", required: true, schema: new OA\Schema(type: "integer"), example: 1)
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Vehicle deleted successfully",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "type", type: "string", example: "Vehicle_Deleted"),
                        new OA\Property(property: "message", type: "string", example: "The vehicle has been deleted successfully.")
                    ]
                )
            ),
            new OA\Response(response: 403, description: "Unauthorized access"),
            new OA\Response(response: 404, description: "Vehicle missing")
        ]
    )]
    public function deleteVehicle() {}
}
