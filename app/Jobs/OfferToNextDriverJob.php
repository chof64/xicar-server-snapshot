<?php

namespace App\Jobs;

use App\Events\BookingFoundEvent;
use App\Models\User;
use App\RedisKeys\BookingKeys;
use App\RedisKeys\DriverKeys;
use App\Settings\GeneralSettings;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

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
    public function handle(GeneralSettings $settings): void
    {
        $state = Redis::hgetall(BookingKeys::getBookingKey($this->booking->id));
        if (empty($state)) {
            return;
        }

        $driverQueue = json_decode($state['driver_queue']);

        if (empty($driverQueue)) {
            RetryOrCloseJob::dispatch($this->booking);

            return;
        }

        while (true) {
            $driverID = array_shift($driverQueue);

            if ($driverID === null) {
                RetryOrCloseJob::dispatch($this->booking)->delay(now()->addSeconds($settings->BookingSearchTimeoutSeconds));

                return;
            }

            $booking = $this->booking;

            try {
                $offerResult = Cache::lock(DriverKeys::getLockKey($driverID), 10)->block(3, function () use ($settings, $booking, $driverID, $state, $driverQueue) {
                    $driver = Redis::hgetall(DriverKeys::getStateKey($driverID));

                    $currentBookingState = Redis::hgetall(BookingKeys::getBookingKey($booking->id));
                    if (empty($currentBookingState) || ($currentBookingState['status'] ?? null) !== 'searching') {
                        return 'booking_cancelled';
                    }

                    $declinedDrivers = json_decode($currentBookingState['declined_drivers']);
                    if (in_array($driverID, $declinedDrivers)) {
                        return 'driver_soft_banned';
                    }

                    if ($this->isDriverActive($driver, $settings)) {
                        $state['driver_queue'] = json_encode($driverQueue);
                        $state['current_driver'] = $driverID;
                        $state['status'] = 'offered';

                        $pipe = Redis::pipeline();
                        $pipe->hset(BookingKeys::getBookingKey($booking->id), $state);
                        $pipe->hset(DriverKeys::getStateKey($driverID), [
                            'status' => 'notified',
                            'booking' => $booking->id,
                        ]);
                        $pipe->persist(DriverKeys::getStateKey($driverID));
                        $pipe->exec();

                        return 'success';
                    }

                    return 'driver_inactive';
                });
            } catch (LockTimeoutException $e) {
                $offerResult = 'driver_inactive';
            }

            if ($offerResult === 'booking_cancelled') {
                return;
            }
            if ($offerResult === 'success') {
                break;
            }
        }

        $customer = User::find($this->booking->customer_id);
        broadcast(new BookingFoundEvent($this->booking, $customer, $driverID));

        DriverResponseTimeoutJob::dispatch($this->booking, $driverID)
            ->delay(now()->addSeconds($settings->BookingSearchTimeoutSeconds));
    }

    private function isDriverActive(array $driver, GeneralSettings $settings): bool
    {
        if (($driver['status'] ?? null) !== 'available') {
            return false;
        }

        $lastSeen = (int) ($driver['last_seen'] ?? 0);

        return $lastSeen >= now()->subSeconds($settings->LastSeenActiveWindowSeconds)->timestamp;
    }
}
