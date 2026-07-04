<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'amount',
        'payment_method',
        'status',
    ];

    protected $attributes = [
        'payment_method' => 'cash',
        'status' => 'pending',
    ];

    public function paymentable()
    {
        return $this->morphTo();
    }
}
