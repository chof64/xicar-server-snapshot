<?php

namespace App\Events\WebsocketEvents;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingAcceptedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public int $bookingID,
        public array $meta,
        public float $latitude,
        public float $longitude,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("booking.{$this->bookingID}"),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'name' => $this->meta['name'],
            'rating' => $this->meta['rating'],
            'license_plate_number' => $this->meta['license_plate_number'],
            'vehicle_type' => $this->meta['vehicle_type'],
            'vehicle_color' => $this->meta['vehicle_color'],
            'profile_picture_link' => $this->meta['profile_picture_url'],
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
