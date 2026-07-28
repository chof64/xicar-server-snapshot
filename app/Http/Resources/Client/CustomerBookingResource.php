<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerBookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $driver = $this->driver;
        return [
            'id' => $this->id,
            'driver_name' => "$driver->first_name $driver->last_name",
            'driver_number' => $driver->user->phone_number,
            'fare' => $this->fare,
            'pickup_latitude' => $this->pickup_latitude,
            'pickup_longitude' => $this->pickup_longitude,
            'pickup_place_id' => $this->pickup_place_id,
            'dropoff_latitude' => $this->dropoff_latitude,
            'dropoff_longitude' => $this->dropoff_longitude,
            'dropoff_place_id' => $this->dropoff_place_id,
            'status' => $this->status,
            'service_type' => $this->service_type,
            // add more later
        ];
    }
}
