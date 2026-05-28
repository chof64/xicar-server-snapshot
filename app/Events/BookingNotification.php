<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $bookingID;
    public $driverIDs;
    /**
     * Create a new event instance.
     */
    public function __construct($bookingID, $driverIDs)
    {
        $this->bookingID = $bookingID;
        $this->driverIDs = $driverIDs;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        // return array_map(
        //     fn ($id) => new PrivateChannel("driver.$id"),
        //     $this->driverIDs
        // );

        return collect($this->driverIDs)
            ->map(fn($id) => new Channel("driver.$id"))
            ->all();

        // return new Channel('driver');
    }

    public function broadcastWith()
    {
        return [
            'bookingID' => $this->bookingID,
        ];
    }

    public function broadcastAs(): string
    {
        return 'BookingNotification';
    }
}
