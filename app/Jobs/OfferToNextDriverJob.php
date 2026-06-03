<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Redis;
use App\Events\DriverBookingEvent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\RedisKeys\DriverKeys;

class OfferToNextDriverJob implements ShouldQueue
{
    use Queueable;

    private const ACTIVE_WINDOW_SECONDS = 30;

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

            $booking = $this->booking;

            try {
                $offered = Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($booking, $driverID, $state, $driverQueue) {
                    $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));

                    if ($this->isDriverActive($driver)) {
                        $state['driver_queue'] = json_encode($driverQueue);
                        $state['current_driver'] = $driverID;
                        $state['status'] = 'offered';
                        $pipe = Redis::pipeline();
                        $pipe->hset("booking_match:{$booking->id}", $state);
                        $pipe->hset("driver:data:{$driverID}:state", [
                            "status" => "notified",
                        ]);
                        $pipe->exec();
                        return true;
                    }
                    return false;
                });
            } catch (LockTimeoutException $e) {
                $offered = false;
            }

            if ($offered) break;
        }

        broadcast(new DriverBookingEvent($this->booking, 'found', $driverID));

        DriverResponseTimeoutJob::dispatch($this->booking, $driverID)
            ->delay(now()->addSeconds(5));
    }

    private function isDriverActive(array $driver): bool
    {
        if (($driver['status'] ?? null) !== 'available') {
            return false;
        }

        $lastSeen = (int) ($driver['last_seen'] ?? 0);

        return $lastSeen >= now()->subSeconds(self::ACTIVE_WINDOW_SECONDS)->timestamp;
    }
}
