<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CreditLedger extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'credit_id',
        'ledgerable_id',
        'ledgerable_type',
        'transaction_type',
        'debit',
        'credit',
        'running_balance',
    ];

    protected $attributes = [
        'debit' => 0.00,
        'credit' => 0.00,
    ];

    public function ledgerable(): MorphTo
    {
        return $this->morphTo();
    }
}
