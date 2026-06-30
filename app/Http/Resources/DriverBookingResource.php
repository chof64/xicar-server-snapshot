<?php

namespace App\Http\Resources;

use App\RedisKeys\BookingKeys;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Redis;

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
            $redisState = Redis::hgetall(BookingKeys::getBookingKey($this->id));
            if (! empty($redisState)) {
                $redisStatus = $redisState['status'] ?? null;
                if ($redisStatus === 'trip_started') {
                    $status = 'trip_started';
                } elseif (($redisState['arrived'] ?? null) === 'true') {
                    $status = 'driver_arrived';
                } else {
                    $status = $redisStatus ?? 'on_the_way';
                }
            }
        }

        return [
            'booking_id' => $this->id,
            'customer_id' => $this->customer_id,
            'customer_name' => "{$this->customer->first_name} {$this->customer->last_name}",
            'customer_phone' => $this->customer->phone_number,
            'customer_email' => $this->customer->email,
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
            'completed_at' => $this->updated_at,
        ];
    }
}
