<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_id',
        'pickup_latitude',
        'pickup_longitude',
        'pickup_place_id',
        'dropoff_latitude',
        'dropoff_longitude',
        'dropoff_place_id',
        'scheduled_at',
        'fare',
        'status',
        'cancelled_by',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];
}
