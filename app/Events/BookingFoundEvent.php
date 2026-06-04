<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingFoundEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public $booking,
        public $customer,
        public $driverIDs,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return collect($this->driverIDs)
            ->map(fn($id) => new Channel("driver.$id"))
            ->all();
    }

    public function broadcastWith()
    {
        return [
            'booking_id' => $this->booking->id,
            'first_name' => $this->customer->first_name,
            'middle_name' => $this->customer->middle_name,
            'last_name'=> $this->customer->last_name,
            'pickup_latitude' => $this->booking->pickup_latitude,
            'pickup_longitude' => $this->booking->pickup_longitude,
            'dropoff_latitude' => $this->booking->dropoff_latitude,
            'dropoff_longitude' => $this->booking->dropoff_longitude,
            'fare' => $this->booking->fare,
        ];
    }
}
