<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DriverData\DriverProfile;
use App\Models\CustomerData\CustomerProfile;

class Booking extends Model
{
    protected $fillable = [
        'customer_profile_id',
        'driver_profile_id',
        'pickup_latitude',
        'pickup_longitude',
        'pickup_place_id',
        'dropoff_latitude',
        'dropoff_longitude',
        'dropoff_place_id',
        'scheduled_at',
        'service_type',
        'fare',
        'status',
        'cancelled_by',
        'completed_at',
        'cancellation_reason',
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
        return $this->morphOne(Rating::class, 'rateable');
    }

    public function driverProfile()
    {
        return $this->belongsTo(DriverProfile::class);
    }

    public function customerProfile()
    {
        return $this->belongsTo(CustomerProfile::class);
    }
}
