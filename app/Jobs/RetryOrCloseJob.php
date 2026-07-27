<?php

namespace App\Jobs;

use App\Events\WebsocketEvents\BookingUpdateEvent;
use App\Models\Booking;
use App\RedisKeys\BookingKeys;
use App\Settings\GeneralSettings;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;
use App\Settings\DriverSettings;
use App\Services\DriverLogicService;
use App\Services\BookingLogicService;
use App\Services\CustomerLogicService;
use App\Services\RedisJsonService;
use Illuminate\Support\Facades\DB;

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
    public function handle(DriverLogicService $driverLogic, CustomerLogicService $customerLogic, BookingLogicService $bookingLogic, RedisJsonService $redisJson, DriverSettings $settings): void
    {
        $bookingState = $redisJson->get($bookingLogic->getJsonStateKey($this->booking->id));
        if (empty($bookingState)) {
            return;
        }

        $retry = $bookingState['retry_count'];

        $radiusSteps = $settings->BookingSearchRadii;

        if ($retry >= $settings->BookingSearchMaxRetry) {
            $redisJson->patch($bookingLogic->getJsonStateKey($this->booking->id), '$.status', 'closed');
            Redis::expire($bookingLogic->getJsonStateKey($this->booking->id), 600);
            $booking = Booking::find($this->booking->id);
            DB::transaction(function () use ($booking) {
                $booking->update([
                    'status' => 'cancelled',
                    'cancelled_by' => 'system',
                    'cancellation_reason' => 'No Driver Found',
                ]);
                $booking->payment->update(['status' => 'cancelled']);
            });
            Redis::del($customerLogic->getJsonStateKey($this->booking->customer_id));
            broadcast(new BookingUpdateEvent($this->booking->id, 'no_driver_found'));
            return;
        }

        $bookingState['retry_count'] = $retry + 1;
        $bookingState['radius'] = $radiusSteps[min($bookingState['retry_count'], count($radiusSteps) - 1)];
        $bookingState['status'] = 'searching';
        $redisJson->set($bookingLogic->getJsonStateKey($this->booking->id), $bookingState);

        FindDriverJob::dispatch($this->booking);
    }
}
