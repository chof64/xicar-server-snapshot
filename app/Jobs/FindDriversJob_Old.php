<?php

namespace App\Jobs;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\BookingService;
use Illuminate\Support\Facades\Redis;
use App\Events\BookingNotification;
use Illuminate\Support\Facades\Event;

class FindDriversJob_Old implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public float $searchRadius;
    public float $interval;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public $booking,
    ) {
        $interval = BookingService::getInterval();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $booking_data = Redis::hgetall("booking:{$this->booking->id}:state");

        $nearby = Redis::executeRaw([
            'GEOSEARCH',
            'laravel-database-driver:indexed:geo',
            'FROMLONLAT',
            $this->booking->pickup_longitude,
            $this->booking->pickup_latitude,
            'BYRADIUS',
            99999,
            'km',
        ]);

        $now     = time();
        $timeout = BookingService::getInactivity();
        $valid   = [];

        foreach ($nearby as $driverId) {
            $lastSeen = Redis::hget("driver:data:{$driverId}:state", "last_seen");

            if ($lastSeen && ($now - (int) $lastSeen) <= $timeout) {
                $valid[] = $driverId;
            }
        }

        // Event::dispatch(new BookingNotification($this->booking->id, $valid));
        // broadcast(new BookingNotification($this->booking->id, $valid))->toOthers();
        broadcast(new BookingNotification($this->booking->id, $valid));

        Redis::hmset("booking:{$this->booking->id}:state", $booking_data); // ✅ hmset
        Redis::expire("booking:{$this->booking->id}:state", 20);
        self::dispatch($this->booking)->delay(now()->addSeconds(5));
    }
}
