<?php

namespace App\Http\Resources;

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
        $rating = $this->ratings->where('user_id', $this->customer_id)->first();

        return [
            'booking_id' => $this->id,
            'driver_name' => $this->driver ? "{$this->driver->first_name} {$this->driver->last_name}" : 'none',
            'phone_number' => $this->driver?->phone_number ?? '',
            'vehicle_type' => $this->driver?->driverProfile?->vehicle_type ?? 'none',
            'plate_number' => $this->driver?->driverProfile?->license_plate_number ?? 'none',
            'driver_rating' => $this->driver?->driverProfile?->rating ?? '',
            'booking_rating' => $rating?->rating,
            'booking_review' => $rating?->review,
            'status' => $this->status,
            'pickup_latitude' => $this->pickup_latitude,
            'pickup_longitude' => $this->pickup_longitude,
            'pickup_place_id' => $this->pickup_place_id,
            'dropoff_latitude' => $this->dropoff_latitude,
            'dropoff_longitude' => $this->dropoff_longitude,
            'dropoff_place_id' => $this->dropoff_place_id,
            'fare' => $this->fare,
            'cancelled_by' => $this->cancelled_by,
            'cancellation_reason' => $this->cancellation_reason,
            'booked_at' => $this->created_at,
            'completed_at' => $this->completed_at,
        ];
    }
}
