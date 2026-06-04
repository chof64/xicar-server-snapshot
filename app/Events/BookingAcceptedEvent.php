<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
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
        public $booking,
        public $driver,
        public $latitude,
        public $longitude,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("booking.{$this->booking->id}"),
        ];
    }

    public function broadcastWith(): array
    {
        $driverProfile = $this->driver->driverProfile;
        return [
            'status' => 'on_the_way',
            'first_name' => $this->driver->first_name,
            'last_name' => $this->driver->last_name,
            'rating' => $driverProfile->rating,
            'vehicle_type' => $driverProfile->vehicle_type,
            'vehicle_color' => $driverProfile->vehicle_color,
            'license_plate_number' => $driverProfile->license_plate_number,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
