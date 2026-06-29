<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'rejected_reason',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function driverProfile()
    {
        return $this->belongsTo(DriverProfile::class, 'driver_profile_id', 'id');
    }
}
