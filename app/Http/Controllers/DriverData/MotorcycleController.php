<?php

namespace App\Http\Controllers\DriverData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MotorcycleRequest;
use App\Http\Resources\Client\MotorcyclesResource;
use App\Http\Resources\Client\MotorcycleResource;
use App\Settings\DriverSettings;
use App\Services\AttachmentService;
use Illuminate\Http\Request;
use App\Models\DriverData\MotorcycleVehicle;
use Illuminate\Support\Facades\DB;

class MotorcycleController extends Controller
{
    public function __construct(
        private AttachmentService $attachmentService,
    ) {}

    public function createVehicle(MotorcycleRequest $request, DriverSettings $driverSettings)
    {
        $user = auth('api')->user();
        $motorcycleCount = $user->driverApplication->motorcycleVehicles()->whereNull('parent_vehicle_id')->count();

        if ($motorcycleCount >= $driverSettings->maxMotorcycleCount) {
            return response()->json([
                'type' => 'Create_Motorcycle_Error',
                'message' => 'Motorcycle count limit reached.',
            ], 422);
        }

        $validated = $request->validated();
        DB::transaction(function () use ($validated, $user) {
            $vehicle = $user->driverApplication->motorcycleVehicles()->create($validated);
            $this->saveAttachments($vehicle, $validated);
        });

        return response()->json([
            'type' => 'Motorcycle_Created',
            'message' => 'The motorcycle has been created successfully.',
        ], 200);
    }

    public function updateVehicle(MotorcycleRequest $request, int $motorcycleID)
    {
        $motorcycleVehicle = MotorcycleVehicle::with(['driverApplication.user', 'attachments'])->find($motorcycleID);
        $user = auth('api')->user();

        if (!$motorcycleVehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to update doesn't exist.",
            ], 404);
        }

        if ($motorcycleVehicle->driverApplication->user->id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_Update_Unauthorized',
                'message' => 'Updating not owned motorcycles is not allowed.',
            ], 401);
        }

        $validated = $request->validated();

        if ($motorcycleVehicle->status === 'approved') {
            DB::transaction(function () use ($validated, $user, $motorcycleVehicle) {
                $newVehicle = $user->driverApplication->motorcycleVehicles()->updateOrCreate(
                    [
                        'parent_vehicle_id' => $motorcycleVehicle->id,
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
        } else if ($motorcycleVehicle->status === 'pending') {
            foreach ($motorcycleVehicle->attachments as $attachment) {
                $this->attachmentService->delete($attachment);
            }

            DB::transaction(function () use ($validated, $motorcycleVehicle) {
                $motorcycleVehicle->update($validated);
                $this->saveAttachments($motorcycleVehicle, $validated);
            });
        } else if ($motorcycleVehicle->status === 'rejected') {
            return response()->json([
                'type' => 'Invalid_Vehicle_State',
                'message' => 'Updating rejected motorcycle is not allowed.',
            ], 401);
        }
        
        return response()->json([
            'type' => 'Motorcycle_Updated',
            'message' => 'The motorcycle has been updated successfully.',
        ], 200);
    }

    public function deleteVehicle(int $motorcycleID)
    {
        $motorcycleVehicle = MotorcycleVehicle::with('driverApplication.user')->find($motorcycleID);
        $user = auth('api')->user();

        if (!$motorcycleVehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to delete doesn't exist.",
            ], 404);
        }

        if ($motorcycleVehicle->driverApplication->user->id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_Delete_Unauthorized',
                'message' => 'Deleting not owned motorcycles is not allowed.',
            ], 401);
        }

        if (in_array($motorcycleVehicle->status, ['pending', 'rejected'])) {
            $motorcycleVehicle->forceDelete();
        } else if ($motorcycleVehicle->status === 'approved') {
            DB::transaction(function () use ($motorcycleVehicle) {
                MotorcycleVehicle::where('parent_vehicle_id', $motorcycleVehicle->id)->forceDelete();
                $motorcycleVehicle->delete();
            });
        }

        return response()->json([
            'type' => 'Motorcycle_Deleted',
            'message' => 'The motorcycle has been deleted successfully.',
        ], 200);
    }

    public function getMotorcycles()
    {
        $user = auth('api')->user()->fresh('driverApplication.motorcycleVehicles');
        $motorcycles = $user->driverApplication->motorcycleVehicles;
        return MotorcyclesResource::collection($motorcycles);
    }

    public function viewMotorcycle(int $motorcycleID)
    {
        $motorcycleVehicle = MotorcycleVehicle::with(['driverApplication.user', 'attachments'])->find($motorcycleID);
        $user = auth('api')->user();

        if (!$motorcycleVehicle) {
            return response()->json([
                'type' => 'Vehicle_Missing',
                'message' => "Vehicle to view doesn't exist.",
            ], 404);
        }

        if ($motorcycleVehicle->driverApplication->user->id !== $user->id) {
            return response()->json([
                'type' => 'Vehicle_View_Unauthorized',
                'message' => 'Viewing not owned motorcycles is not allowed.',
            ], 401);
        }

        return new MotorcycleResource($motorcycleVehicle);
    }

    private function saveAttachments(MotorcycleVehicle $vehicle, $validated)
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
