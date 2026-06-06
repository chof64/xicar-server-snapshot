<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Redis;
use App\RedisKeys\BookingKeys;
use App\RedisKeys\DriverKeys;

class FindDriverJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public $booking;

    /**
     * Create a new job instance.
     */
    public function __construct($booking){
        $this->booking = $booking;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $state = Redis::hgetall(BookingKeys::getBookingKey($this->booking->id));
        if (empty($state)) {
            return;
        }

        if ($state['status'] !== 'searching') return;
        $geoKey = DriverKeys::getGeoKey();

        $drivers = Redis::executeRaw([
            'GEOSEARCH',
            "laravel-database-{$geoKey}",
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

        Redis::hset(BookingKeys::getBookingKey($this->booking->id), [
            "driver_queue" => json_encode($drivers),
        ]);

        OfferToNextDriverJob::dispatch($this->booking);
    }
}
