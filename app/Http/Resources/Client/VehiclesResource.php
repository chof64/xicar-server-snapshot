<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehiclesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parent_vehicle_id' => $this->parent_vehicle_id,
            'vehicle_type' => $this->driverService->service_type,
            'license_plate_number' => $this->license_plate_number,
            'status' => $this->status,
        ];
    }
}
