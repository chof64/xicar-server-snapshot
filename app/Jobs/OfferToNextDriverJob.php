<?php

namespace App\Jobs;

use App\Events\WebsocketEvents\BookingFoundEvent;
use App\Models\Auth\User;
use App\RedisKeys\BookingKeys;
use App\RedisKeys\DriverKeys;
use App\Services\BookingLogicService;
use App\Services\DriverLogicService;
use App\Services\RedisJsonService;
use App\Settings\DriverSettings;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use App\Models\Booking;

class OfferToNextDriverJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Booking $booking)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(BookingLogicService $bookingLogic, DriverLogicService $driverLogic, RedisJsonService $redisJson ,DriverSettings $settings): void
    {
        $booking = $this->booking;
        $bookingState = $redisJson->get($bookingLogic->getJsonStateKey($booking->id));
        if (empty($bookingState)) {
            return;
        }

        if (empty($bookingState['driver_queue'])) {
            RetryOrCloseJob::dispatch($this->booking);
            return;
        }

        while (true) {
            $driverID = array_shift($bookingState['driver_queue']);

            if ($driverID === null) {
                RetryOrCloseJob::dispatch($this->booking)->delay(now()->addSeconds($settings->BookingSearchTimeoutSeconds));
                return;
            }

            if (in_array($driverID, $bookingState['declined_drivers'])) {
                continue;
            }

            $offerResult = $driverLogic->withLock($driverID, function () use ($bookingLogic, $driverLogic, $redisJson, $settings, $driverID, &$bookingState, $booking) {
                $driverState = $redisJson->get($driverLogic->getJsonStateKey($driverID));

                $currentBookingState = $redisJson->get($bookingLogic->getJsonStateKey($booking->id));
                if (empty($currentBookingState) || $currentBookingState['status'] !== 'searching') {
                    return 'booking_cancelled';
                }

                $requiredServiceType = $currentBookingState['service_type'];

                if ($driverState && $this->isDriverActive($driverState, $requiredServiceType, $settings)) {
                    $bookingState['current_driver'] = $driverID;
                    $bookingState['status'] = 'offered';
                    $redisJson->set($bookingLogic->getJsonStateKey($booking->id), $bookingState);
                    $driverState['status'] = 'notified';
                    $driverState['booking'] = [
                        'booking_id' => $booking->id,
                        'customer_name' => $currentBookingState['meta']['customer_name'],
                    ];
                    $redisJson->set($driverLogic->getJsonStateKey($driverID), $driverState);

                    return 'success';
                }

                return 'driver_inactive';
            });

            if ($offerResult === 'success') break;
            if ($offerResult === 'booking_cancelled') return;
        }

        broadcast(new BookingFoundEvent(
            $this->booking,
            $bookingState['meta']['customer_name'],
            $bookingState['meta']['phone_number'],
            $bookingState['meta']['profile_picture_url'],
            $driverID,
            $bookingState['additional_instructions'],
        ));

        DriverResponseTimeoutJob::dispatch($this->booking, $driverID)
            ->delay(now()->addSeconds($settings->BookingSearchTimeoutSeconds));
    }

    private function isDriverActive(array $driver, string $requiredServiceType, DriverSettings $settings): bool
    {
        if (($driver['status'] ?? null) !== 'available') {
            return false;
        }

        $driverServiceType = $driver['meta']['service_type'] ?? null;
        if ($driverServiceType !== $requiredServiceType) {
            return false;
        }

        $lastSeen = (int) ($driver['last_seen'] ?? 0);

        return $lastSeen >= now()->subSeconds($settings->LastSeenActiveWindowSeconds)->timestamp;
    }
}
