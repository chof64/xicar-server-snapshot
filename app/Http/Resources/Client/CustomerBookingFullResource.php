<?php

namespace App\Http\Resources\Client;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerBookingFullResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...collect($this->resource->toArray())->except([
                'customer_profile_id',
                'driver_profile_id',
                'scheduled_at',
                'vehicle_id',
                'updated_at',
                'deleted_at'
            ])->toArray(),

            'rating_data' => $this->whenLoaded('rating', fn () =>
                $this->rating->only([
                    'rating',
                    'review',
                    'is_default',
                ])
            ),

            'driver_data' => $this->whenLoaded('driver', function () {
                return [
                    'name' => "{$this->driver->first_name} {$this->driver->last_name}",
                    'profile_picture_link' => $this->driver->attachment('profile_picture')->url,
                ];
            }),
        ];
    }
}
