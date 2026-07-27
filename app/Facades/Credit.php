<?php

namespace App\Facades;

use App\Services\CreditService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Credit addCredit(Model $profile, float $amount, string $transactionType, Model $ledgerable)
 * @method static Credit deductCredit(Model $profile, float $amount, string $transactionType, Model $ledgerable)
 * 
 * @see \App\Services\CreditService
 */
class Credit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CreditService::class;
    }
}
