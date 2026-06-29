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
            'uid' => $this->driverProfile->user->user_id,
            'id' => $this->driverProfile->user->user_id, // keep id mapping to user_id for compatibility
            'name' => "{$this->driverProfile->user->first_name} {$this->driverProfile->user->last_name}",
            'contact_number' => $this->driverProfile->user->phone_number,
            'submitted_at' => $this->created_at,
            'status' => $this->status, // application status
            'application_status' => $this->status,
            'active_status' => null, // null active status (online status) for now
        ];
    }
}
