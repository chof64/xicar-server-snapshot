<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverApplicationResource extends JsonResource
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
            'name' => "{$this->driverProfile->user->first_name} {$this->driverProfile->user->last_name}",
            'contact_number' => $this->driverProfile->user->contact_number,
            'submitted_at' => $this->created_at,
            'status' => $this->status,
        ];
    }
}
