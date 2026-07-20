<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BasicDriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'profile_picture_link' => $this->attachment('profile_picture')->url,
            'first_name' => $this->driverProfile->first_name,
            'middle_name' => $this->driverProfile->middle_name,
            'last_name' => $this->driverProfile->last_name,
            'suffix' => $this->driverProfile->suffix,
            'phone_number' => $this->driverProfile->user->phone_number,
            'status' => $this->status,
        ];
    }
}
