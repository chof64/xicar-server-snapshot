<?php

namespace App\Models\DriverData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Interface\ServiceProfile;
use App\Models\Auth\User;

class DriverApplication extends Model implements ServiceProfile
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'rating',
        'reputation',
        'suspended_until',
        'suspended_reason',
        'status',
        'comment',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public static function serviceName(): string
    {
        return 'driver';
    }
    
    public function getAccessStatus(): ?string
    {
        return $this->status === 'approved' ? static::serviceName() : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function driverProfiles()
    {
        return $this->hasMany(DriverProfile::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::Class);
    }
}
