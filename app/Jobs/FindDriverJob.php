<?php

namespace App\Jobs;

use App\Services\RedisJsonService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Redis;
use App\Services\DriverLogicService;
use App\Services\BookingLogicService;
use App\Models\Booking;

class FindDriverJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public $booking;

    /**
     * Create a new job instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Execute the job.
     */
    public function handle(DriverLogicService $driverLogic, BookingLogicService $bookingLogic, RedisJsonService $redisJson): void
    {
        $state = $redisJson->get($bookingLogic->getJsonStateKey($this->booking->id));

        if (empty($state) || $state['status'] !== 'searching') {
            return;
        }

        $drivers = Redis::executeRaw([
            'GEOSEARCH',
            config('database.redis.options.prefix', '') . $driverLogic->getGeoKey($this->booking->service_type),
            'FROMLONLAT',
            $this->booking->pickup_longitude,
            $this->booking->pickup_latitude,
            'BYRADIUS',
            $state['radius'],
            'm',
            'ASC',
        ]);

        if (empty($drivers)) {
            RetryOrCloseJob::dispatch($this->booking)->delay(now()->addSeconds(5));
            return;
        }

        $redisJson->patch($bookingLogic->getJsonStateKey($this->booking->id),
            '$.driver_queue', $drivers
        );

        OfferToNextDriverJob::dispatch($this->booking);
    }
}
