<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Booking;
use Illuminate\Support\Facades\Redis;
use App\Events\ClientBookingEvent;
use Illuminate\Queue\SerializesModels;

class RetryOrCloseJob implements ShouldQueue
{
    use Queueable, SerializesModels;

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
        if (empty($state)) {
            return;
        }
        
        $retry = $state['retry_count'];

        $radiusSteps = [1000, 2000, 3000];

        if ($retry >= 12) {
            $state['status'] = 'closed';
            Redis::hset("booking_match:{$this->booking->id}", $state);
            Redis::expire("booking_match:{$this->booking->id}", 600);
            $booking = Booking::find($this->booking->id);
            $booking->update(['status' => 'no_driver_found']);
            $booking->payment->update(['status'=> 'canceled']);
            broadcast(new ClientBookingEvent($this->booking, 'closed'));
            return;
        }

        $state['retry_count']  = $retry + 1;
        $state['radius'] = $radiusSteps[min($state['retry_count'], count($radiusSteps) - 1)];
        $state['status'] = 'searching';
        Redis::hset("booking_match:{$this->booking->id}", $state);

        FindDriverJob::dispatch($this->booking);
    }
}
