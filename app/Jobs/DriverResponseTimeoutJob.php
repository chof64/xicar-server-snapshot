<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Redis;
use App\Events\DriverBookingEvent;

class DriverResponseTimeoutJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $booking, public $driverID)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $state = Redis::hgetall("booking_match:{$this->booking->id}");
        $currentDriver = $state['current_driver'];

        if ($state['status'] !== 'offered' || $state['current_driver'] !== $this->driverID) {
            return;
        }

        $state['status'] = 'searching';

        Redis::hset("driver:data:{$currentDriver}:state", [
            "status" => "available",
        ]);
        Redis::hset("booking_match:{$this->booking->id}", $state);

        OfferToNextDriverJob::dispatch($this->booking);
    }
}
