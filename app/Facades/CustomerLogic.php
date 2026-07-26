<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Services\CustomerLogicService;

/**
 * @method static string getLockKey(string $customerID)
 * @method static string getJsonStateKey(string $customerID)
 * @method static mixed withLock(string $customerID, \Closure $callback)
 * 
 * @see \App\Services\CustomerLogicService
 */
class CustomerLogic extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CustomerLogicService::class;
    }
}
