<?php

namespace App\Models\DriverData;

use App\Models\Credit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Auth\User;
use App\Models\Booking;
use App\Interface\ServiceProfile;
 
class DriverProfile extends Model implements ServiceProfile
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

    protected static function booted(): void
    {
        static::created(function (DriverProfile $profile) {
            $profile->credit()->create();
        });
    }

    public static function serviceName(): string
    {
        return 'driver';
    }
    
    public function getAccessStatus(): ?string
    {
        return $this->status === 'approved' ? static::serviceName() : null;
    }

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

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function credit()
    {
        return $this->morphOne(Credit::class, 'creditable');
    }

    public function getProfilePictureUrl(): string
    {
        $profilePic = $this->current_application->attachment('profile_picture');
        $profilePictureUrl = $profilePic
            ? $profilePic->url
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->getName()) . '&background=0D8ABC&color=fff';

        return $profilePictureUrl;
    }

    public function getName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
