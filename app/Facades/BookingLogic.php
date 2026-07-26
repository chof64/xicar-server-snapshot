<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Services\BookingLogicService;

/**
 * @method static string getLockKey(string $bookingID)
 * @method static string getJsonStateKey(string $bookingID)
 * @method static mixed withLock(string $bookingID, \Closure $callback)
 * 
 * @see \App\Services\BookingLogicService
 */
class BookingLogic extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BookingLogicService::class;
    }
}
