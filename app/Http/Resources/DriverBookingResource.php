<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use Illuminate\Support\Facades\Redis;
use App\RedisKeys\BookingKeys;

class DriverBookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $status = $this->status;
        if ($status === 'in_progress') {
            $redisStatus = Redis::hget(BookingKeys::getBookingKey($this->id), 'status');
            if ($redisStatus) {
                $status = $redisStatus;
            }
        }

        return [
            'booking_id' => $this->id,
            'customer_id' => $this->customer_id,
            'customer_name' => "{$this->customer->first_name} {$this->customer->last_name}",
            'customer_phone' => $this->customer->phone_number,
            'status' => $status,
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
        ];
    }
}
