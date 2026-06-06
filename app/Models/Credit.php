<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Credit extends Model
{
    protected $fillable = [ 
        'user_id',
    ];

    protected $attributes = [
        'balance' => 0.00,
    ];

    public function ledgers(): HasMany
    {
        return $this->hasMany(CreditLedger::class, 'credit_id');
    }
}
