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
        $profile = $this->driverProfile;
        $isSuspended = $profile && $profile->suspended_until && \Carbon\Carbon::parse($profile->suspended_until)->isFuture();

        return [
            'uid' => $this->driverProfile->user->user_id,
            'id' => $this->driverProfile->user->user_id, // keep id mapping to user_id for compatibility
            'name' => "{$this->driverProfile->user->first_name} {$this->driverProfile->user->last_name}",
            'contact_number' => $this->driverProfile->user->phone_number,
            'submitted_at' => $this->created_at,
            'status' => $isSuspended ? 'suspended' : $this->status, // application status or suspended
            'application_status' => $this->status,
            'active_status' => null, // null active status (online status) for now
            'suspension_reason' => $profile ? $profile->suspension_reason : null,
            'suspended_until' => $profile ? $profile->suspended_until : null,
            'approved_at'        => $this->status === 'approved' ? $this->updated_at : null,
            'rejected_at'        => $this->status === 'rejected' ? $this->updated_at : null,
            'rejected_reason'    => $this->status === 'rejected' ? $this->rejected_reason : null,
        ];
    }
}
