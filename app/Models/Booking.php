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
        'driver_id',
        'cancelled_by',
        'completed_at',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function payment()
    {
        return $this->morphOne(Payment::class, 'paymentable');
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id', 'user_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'user_id');
    }
}
