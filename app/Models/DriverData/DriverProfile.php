<?php

namespace App\Models\DriverData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Auth\User;

class DriverProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'home_address',
        'city',
        'province',
        'zip_code',
        'rider_number',
        'referral_code',
        'status',
    ];

    public function driverApplications()
    {
        return $this->hasMany(DriverApplication::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCurrentApplicationAttribute()
    {
        return $this->driverApplications->firstWhere('status', 'approved')
            ?? $this->driverApplications->firstWhere('status', 'pending')
            ?? $this->driverApplications->firstWhere('status', 'rejected');
    }

    public function driverServices()
    {
        return $this->hasMany(DriverService::class);
    }
}
