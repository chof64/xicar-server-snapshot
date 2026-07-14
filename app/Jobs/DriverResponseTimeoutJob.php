<?php

namespace App\Jobs;

use App\RedisKeys\BookingKeys;
use App\RedisKeys\DriverKeys;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class DriverResponseTimeoutJob implements ShouldQueue
{
    use Queueable;

    public $tries = 5;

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
        try {
            Cache::lock(DriverKeys::getLockKey($this->driverID), 10)->block(3, function () {
                $state = Redis::hgetall(BookingKeys::getBookingKey($this->booking->id));
                if (empty($state) || ($state['status'] ?? null) !== 'offered' || ($state['current_driver'] ?? null) !== $this->driverID) {
                    return;
                }

                $state['status'] = 'searching';
                $pipe = Redis::pipeline();
                $pipe->hset(DriverKeys::getStateKey($this->driverID), [
                    'status' => 'available',
                    'booking' => '',
                    'customer_name' => '',
                ]);
                $pipe->expire(DriverKeys::getStateKey($this->driverID), 600);
                $pipe->zadd(DriverKeys::getOnlineZSetKey(), now()->timestamp, $this->driverID);
                $pipe->hset(BookingKeys::getBookingKey($this->booking->id), $state);
                $pipe->exec();

                OfferToNextDriverJob::dispatch($this->booking);
            });
        } catch (LockTimeoutException $e) {
            $this->release(3);
        }
    }
}
