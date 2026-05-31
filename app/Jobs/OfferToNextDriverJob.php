<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Redis;
use App\Events\DriverBookingEvent;

class OfferToNextDriverJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $booking)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $state = Redis::hgetall("booking_match:{$this->booking->id}");
        $driverQueue = json_decode($state['driver_queue']);
        
        if (empty($driverQueue)) {
            RetryOrCloseJob::dispatch($this->booking);
            return;
        }

        while(true) {
            $driverID = array_shift($driverQueue);

            if ($driverID === null) {
                RetryOrCloseJob::dispatch($this->booking)->delay(now()->addSeconds(5));
                return;
            }

            $driver = Redis::hgetall("driver:data:{$driverID}:state");
            if ($driver['status'] == 'available')
                break;
        }
        
        $booking = $this->booking;

        Redis::pipeline(function ($pipe) use ($booking, $driverID, $state, $driverQueue) {
            $state['driver_queue'] = json_encode($driverQueue);
            $state['current_driver'] = $driverID;
            $state['status'] = 'offered';
            $pipe->hset("booking_match:{$booking->id}", $state);

            $pipe->hset("driver:data:{$driverID}:state", [
                "status" => "notified",
            ]);
        });

        broadcast(new DriverBookingEvent($this->booking, 'found', $driverID));

        DriverResponseTimeoutJob::dispatch($this->booking, $driverID)
            ->delay(now()->addSeconds(5));
    }
}
