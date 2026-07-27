<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vehicle\VehicleCreateRequest;
use App\Http\Requests\Vehicle\VehicleUpdateRequest;
use App\Http\Resources\Client\VehiclesResource;
use App\Http\Resources\Client\VehicleResource;
use App\Settings\DriverSettings;
use App\Services\AttachmentService;
use Illuminate\Http\Request;
use App\Models\DriverData\Vehicle;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Driver Vehicles", description: "Endpoints for managing driver registered vehicles")]
class VehicleController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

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
    public function getVehicles()
    {
        $user = auth('api')->user()->load('driverProfile.driverServices.vehicles');
        $vehicles = $user->driverProfile->driverServices->flatMap->vehicles;
        return VehiclesResource::collection($vehicles);
    }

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
    public function createVehicle(VehicleCreateRequest $request, DriverSettings $driverSettings)
    {
        $user = auth('api')->user()->load('driverProfile');

        if (!$user->driverProfile) {
            return response()->json([
                'type' => 'Driver_Not_Registered',
                'message' => 'Cannot create vehicle on a missing driver profile.',
            ], 404);
        }
        $validated = $request->validated();
        $driverService = $user->driverProfile->driverServices()->firstOrCreate(
            ['service_type' => $validated['service_type']],
        );
        
        if ($driverService->wasRecentlyCreated && $validated['service_type'] === 'two_wheels') {
            // generate rider id
        }

        $vehicleCount = $driverService->vehicles()->count();

        if ($vehicleCount >= $driverSettings->MaxVehicleCount) {
            return response()->json([
                'type' => 'Create_Vehicle_Error',
                'message' => 'Vehicle count limit reached.',
            ], 422);
        }

        DB::transaction(function () use ($validated, $driverService) {
            $vehicle = $driverService->vehicles()->create($validated);
            $this->saveAttachments($vehicle, $validated);
        });

        return response()->json([
            'type' => 'Vehicle_Created',
            'message' => 'The vehicle has been created successfully.',
        ], 200);
    }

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
    public function viewVehicle(int $vehicleID)
    {
        $vehicle = Vehicle::with(['driverService.driverProfile.user', 'attachments'])->find($vehicleID);
        $user = auth('api')->user();

        if (!$vehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to view doesn't exist.",
            ], 404);
        }

        if ($vehicle->driverService->driverProfile->user_id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_View_Unauthorized',
                'message' => 'Viewing not owned vehicles is not allowed.',
            ], 403);
        }

        return new VehicleResource($vehicle);
    }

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
    public function updateVehicle(VehicleUpdateRequest $request, int $vehicleID)
    {
        $user = auth('api')->user();
        $vehicle = Vehicle::with(['driverService.user', 'attachments'])->find($vehicleID);

        if (!$vehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to update doesn't exist.",
            ], 404);
        }

        if ($vehicle->driverService->driverProfile->user_id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_Update_Unauthorized',
                'message' => 'Updating not owned vehicles is not allowed.',
            ], 403);
        }

        $validated = $request->validated();

        if ($vehicle->status === 'approved') {
            DB::transaction(function () use ($validated, $vehicle) {
                $newVehicle = $vehicle->driverService->vehicles()->updateOrCreate(
                    [
                        'parent_vehicle_id' => $vehicle->id,
                        'status' => 'pending'
                    ],
                    $validated
                );
                if (!$newVehicle->wasRecentlyCreated) {
                    foreach ($newVehicle->attachments as $attachment) {
                        $this->attachmentService->delete($attachment);
                    }
                }
                $this->saveAttachments($newVehicle, $validated);
            });
        } else if ($vehicle->status === 'pending') {
            DB::transaction(function () use ($validated, $vehicle) {
                foreach ($vehicle->attachments as $attachment) {
                    $this->attachmentService->delete($attachment);
                }

                $vehicle->update($validated);
                $this->saveAttachments($vehicle, $validated);
            });
        } else if ($vehicle->status === 'rejected') {
            return response()->json([
                'type' => 'Invalid_Vehicle_State',
                'message' => 'Updating rejected vehicle is not allowed.',
            ], 403);
        }
        
        return response()->json([
            'type' => 'Vehicle_Updated',
            'message' => 'The vehicle has been updated successfully.',
        ], 200);
    }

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
    public function deleteVehicle(int $vehicleID)
    {
        $vehicle = Vehicle::with('driverService.driverProfile.user')->find($vehicleID);
        $user = auth('api')->user();

        if (!$vehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to delete doesn't exist.",
            ], 404);
        }

        if ($vehicle->driverService->driverProfile->user_id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_Delete_Unauthorized',
                'message' => 'Deleting not owned vehicles is not allowed.',
            ], 403);
        }

        if (in_array($vehicle->status, ['pending', 'rejected'])) {
            DB::transaction(function () use ($vehicle) {
                foreach ($vehicle->attachments as $attachment) {
                    $this->attachmentService->delete($attachment, true);
                }
                $vehicle->forceDelete();
            });
        } else if ($vehicle->status === 'approved') {
            DB::transaction(function () use ($vehicle) {
                $pendingVehicle = Vehicle::where('parent_vehicle_id', $vehicle->id)->first();

                if ($pendingVehicle) {
                    foreach ($pendingVehicle->attachments as $attachment) {
                        $this->attachmentService->delete($attachment, true);
                    }
                    $pendingVehicle->forceDelete();
                }

                $vehicle->delete();
            });
        }

        return response()->json([
            'type' => 'Vehicle_Deleted',
            'message' => 'The vehicle has been deleted successfully.',
        ], 200);
    }

    private function saveAttachments(Vehicle $vehicle, $validated)
    {
        $this->attachmentService->store(
            $vehicle,
            $validated['license_plate_attachment'],
            'license_plate',
        );

        foreach ($validated['ltfrb_franchise_attachments'] as $index => $value) {
            $this->attachmentService->store(
                $vehicle,
                $value,
                "ltfrb_franchise_{$index}",
            );
        }

        foreach ($validated['orcr_attachments'] as $index => $value) {
            $this->attachmentService->store(
                $vehicle,
                $value,
                "orcr_attachment_{$index}",
            );
        }

        foreach ($validated['vehicle_photo_attachments'] as $index => $value) {
            $this->attachmentService->store(
                $vehicle,
                $value,
                "vehicle_photo_attachment_{$index}",
            );
        }
    }
}

