<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FullDriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user_id' => $this->driverProfile->user_id,
            'first_name' => $this->driverProfile->first_name,
            'middle_name' => $this->driverProfile->middle_name,
            'last_name' => $this->driverProfile->last_name,
            'suffix' => $this->driverProfile->suffix,
            'phone_number' => $this->driverProfile->user->phone_number,
            'home_address' => $this->driverProfile->home_address,
            'city' => $this->driverProfile->city,
            'province' => $this->driverProfile->province,
            'zip_code' => $this->driverProfile->zip_code,
            'rider_number' => $this->driverProfile->rider_number,
            'driver_license_number' => $this->driver_license_number,
            'driver_license_expiration_date' => $this->driver_license_expiration_date,
            'driver_license_front_link' => $this->attachment('driver_license_front')->url,
            'driver_license_back_link' => $this->attachment('driver_license_back')->url,
        ];
    }
}
