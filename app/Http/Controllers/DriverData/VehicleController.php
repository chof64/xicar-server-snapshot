<?php

namespace App\Http\Controllers\DriverData;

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

class VehicleController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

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

    public function getVehicles()
    {
        $user = auth('api')->user()->load('driverProfile.driverServices.vehicles');
        $vehicles = $user->driverProfile->driverServices->flatMap->vehicles;
        return VehiclesResource::collection($vehicles);
    }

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
