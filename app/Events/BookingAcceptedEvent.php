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
            new PrivateChannel('channel-name'),
        ];
    }

    public function broadcastWith(): array
    {
        $driverDetails = $this->driver->driverDetails;
        return [
            'booking_id' => $this->booking->id,
            'status' => 'on_the_way',
            'first_name' => $this->driver->first_name,
            'last_name' => $this->driver->last_name,
            'rating' => $driverDetails->rating,
            'vehicle_type' => $driverDetails->vehicle_type,
            'vehicle_color' => $driverDetails->vehicle_color,
            'license_plate_number' => $driverDetails->license_plate_number,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
