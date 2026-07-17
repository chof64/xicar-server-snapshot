<?php

namespace App\Http\Controllers\DriverData;

use App\Http\Controllers\Controller;
use App\Http\Requests\VehicleRequest;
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

    public function createVehicle(VehicleRequest $request, DriverSettings $driverSettings)
    {
        $user = auth('api')->user();
        $vehicleCount = $user->driverApplication->vehicles()->whereNull('parent_vehicle_id')->count();

        if ($vehicleCount >= $driverSettings->maxVehicleCount) {
            return response()->json([
                'type' => 'Create_Vehicle_Error',
                'message' => 'Vehicle count limit reached.',
            ], 422);
        }

        $validated = $request->validated();
        DB::transaction(function () use ($validated, $user) {
            $vehicle = $user->driverApplication->vehicles()->create($validated);
            $this->saveAttachments($vehicle, $validated);
        });

        return response()->json([
            'type' => 'Vehicle_Created',
            'message' => 'The vehicle has been created successfully.',
        ], 200);
    }

    public function updateVehicle(VehicleRequest $request, int $vehicleID)
    {
        $vehicle = Vehicle::with(['driverApplication.user', 'attachments'])->find($vehicleID);
        $user = auth('api')->user();

        if (!$vehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to update doesn't exist.",
            ], 404);
        }

        if ($vehicle->driverApplication->user->id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_Update_Unauthorized',
                'message' => 'Updating not owned vehicles is not allowed.',
            ], 401);
        }

        $validated = $request->validated();

        if ($vehicle->status === 'approved') {
            DB::transaction(function () use ($validated, $user, $vehicle) {
                $newVehicle = $user->driverApplication->vehicles()->updateOrCreate(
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
            foreach ($vehicle->attachments as $attachment) {
                $this->attachmentService->delete($attachment);
            }

            DB::transaction(function () use ($validated, $vehicle) {
                $vehicle->update($validated);
                $this->saveAttachments($vehicle, $validated);
            });
        } else if ($vehicle->status === 'rejected') {
            return response()->json([
                'type' => 'Invalid_Vehicle_State',
                'message' => 'Updating rejected vehicle is not allowed.',
            ], 401);
        }
        
        return response()->json([
            'type' => 'Vehicle_Updated',
            'message' => 'The vehicle has been updated successfully.',
        ], 200);
    }

    public function deleteVehicle(int $vehicleID)
    {
        $vehicle = Vehicle::with('driverApplication.user')->find($vehicleID);
        $user = auth('api')->user();

        if (!$vehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to delete doesn't exist.",
            ], 404);
        }

        if ($vehicle->driverApplication->user->id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_Delete_Unauthorized',
                'message' => 'Deleting not owned vehicles is not allowed.',
            ], 401);
        }

        if (in_array($vehicle->status, ['pending', 'rejected'])) {
            $vehicle->forceDelete();
        } else if ($vehicle->status === 'approved') {
            DB::transaction(function () use ($vehicle) {
                Vehicle::where('parent_vehicle_id', $vehicle->id)->forceDelete();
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
        $user = auth('api')->user()->fresh('driverApplication.vehicles');
        $vehicles = $user->driverApplication->vehicles;
        return VehiclesResource::collection($vehicles);
    }

    public function viewVehicle(int $vehicleID)
    {
        $vehicle = Vehicle::with(['driverApplication.user', 'attachments'])->find($vehicleID);
        $user = auth('api')->user();

        if (!$vehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to view doesn't exist.",
            ], 404);
        }

        if ($vehicle->driverApplication->user->id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_View_Unauthorized',
                'message' => 'Viewing not owned vehicles is not allowed.',
            ], 401);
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
