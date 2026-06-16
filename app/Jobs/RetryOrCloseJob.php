<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Booking;
use Illuminate\Support\Facades\Redis;
use App\Events\BookingUpdateEvent;
use Illuminate\Queue\SerializesModels;
use App\RedisKeys\BookingKeys;
use App\Settings\GeneralSettings;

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
    public function handle(GeneralSettings $settings): void
    {
        $state = Redis::hgetall(BookingKeys::getBookingKey($this->booking->id));
        if (empty($state)) {
            return;
        }
        
        $retry = (int) $state['retry_count'];

        $radiusSteps = $settings->BookingSearchRadii;

        if ($retry >= $settings->BookingSearchMaxRetry) {
            $state['status'] = 'closed';
            Redis::hset(BookingKeys::getBookingKey($this->booking->id), $state);
            Redis::expire(BookingKeys::getBookingKey($this->booking->id), 600);
            $booking = Booking::find($this->booking->id);
            $booking->update(['status' => 'no_driver_found']);
            $booking->payment->update(['status'=> 'cancelled']);
            broadcast(new BookingUpdateEvent($this->booking->id, 'closed'));
            return;
        }

        $state['retry_count']  = $retry + 1;
        $state['radius'] = $radiusSteps[min($state['retry_count'], count($radiusSteps) - 1)];
        $state['status'] = 'searching';
        Redis::hset("booking_match:{$this->booking->id}", $state);

        FindDriverJob::dispatch($this->booking);
    }
}
