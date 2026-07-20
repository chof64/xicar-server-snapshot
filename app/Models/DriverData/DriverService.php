<?php

namespace App\Models\DriverData;

use Illuminate\Database\Eloquent\Model;

class DriverService extends Model
{
    protected $fillable = [
        'service_type',
        'rating',
        'reputation',
        'suspended_until',
        'suspended_reason',
    ];

    public function driverProfile()
    {
        return $this->belongsTo(DriverProfile::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}
