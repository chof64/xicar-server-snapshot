<?php

namespace App\Events\WebsocketEvents;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class BookingFoundEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public $booking,
        public string $customerName,
        public string $phoneNumber,
        public string $profilePictureUrl,
        public $driverID,
        public ?string $additionalInstructions,
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("driver.{$this->driverID}"),
        ];
    }

    public function broadcastWith()
    {
        return [
            'booking_id' => $this->booking->id,
            'customer_name' => $this->customerName,
            'phone_number' => $this->phoneNumber,
            'profile_picture_url' => $this->profilePictureUrl,
            'pickup_latitude' => $this->booking->pickup_latitude,
            'pickup_longitude' => $this->booking->pickup_longitude,
            'dropoff_latitude' => $this->booking->dropoff_latitude,
            'dropoff_longitude' => $this->booking->dropoff_longitude,
            'fare' => $this->booking->fare,
            'additional_instructions' => $this->additionalInstructions,
        ];
    }
}
