<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Models\DriverData\DriverApplication;
use App\Models\DriverData\Vehicle;
use App\Models\CustomerData\CustomerProfile;
use App\Models\Credit;
use App\Models\System\FcmToken;


class User extends Authenticatable implements JWTSubject
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'phone_number',
        'status'
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    protected $hidden = [
        'token_version',
    ];

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }
    public function getJWTCustomClaims(): array
    {
        return [
            'services' => $this->getAccessibleServices(),
            'token_version' => $this->token_version,
        ];
    }

    public function getAccessibleServices(): array
    {
        return array_values(array_filter([
            $this->driverApplication?->getAccessStatus(),
            $this->customerProfile?->getAccessStatus(),
        ]));
    }

    public function driverApplication()
    {
        $this->hasOne(DriverApplication::class);
    }

    public function vehicles()
    {
        return $this->hasManyThrough(Vehicle::class, DriverApplication::class);
    }

    public function customerProfile()
    {
        return $this->hasOne(CustomerProfile::class);
    }

    public function credit()
    {
        return $this->hasOne(Credit::class);
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }
}
