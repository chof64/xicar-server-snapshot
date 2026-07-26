<?php

namespace App\Jobs;

use App\RedisKeys\BookingKeys;
use App\RedisKeys\DriverKeys;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use App\Models\Booking;
use App\Services\DriverLogicService;
use App\Services\BookingLogicService;
use App\Services\RedisJsonService;

class DriverResponseTimeoutJob implements ShouldQueue
{
    use Queueable;

    public $tries = 5;

    /**
     * Create a new job instance.
     */
    public function __construct(public Booking $booking, public int $driverID)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(DriverLogicService $driverLogic, BookingLogicService $bookingLogic, RedisJsonService $redisJson): void
    {
        $booking = $this->booking;
        $driverID = $this->driverID;

        try {
            Cache::lock($driverLogic->getLockKey($driverID), 10)->block(3, function () use ($driverLogic, $bookingLogic, $redisJson, $booking, $driverID) {
                $bookingState = $redisJson->get($bookingLogic->getJsonStateKey($booking->id));
                if (empty($bookingState) || ($bookingState['status'] ?? null) !== 'offered' || ($bookingState['current_driver'] ?? null) != $this->driverID) {
                    return;
                }

                $redisJson->patch($driverLogic->getJsonStateKey($driverID), '$.status', 'available');
                $redisJson->patch($driverLogic->getJsonStateKey($driverID), '$.booking', [
                    'booking_id' => null,
                    'customer_name' => null,
                ]);
                Redis::expire($driverLogic->getJsonStateKey($driverID), 600);

                $redisJson->patch($bookingLogic->getJsonStateKey($booking->id), '$.status', 'searching');

                OfferToNextDriverJob::dispatch($this->booking);
            });
        } catch (LockTimeoutException $e) {
            $this->release(3);
        }
    }
}
