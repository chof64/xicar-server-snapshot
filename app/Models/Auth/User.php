<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Models\DriverData\DriverProfile;
use App\Models\Credit;
use App\Models\System\FcmToken;
use App\Models\CustomerData\CustomerProfile;


class User extends Authenticatable implements JWTSubject
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $fillable = [
        'phone_number',
        'status'
    ];

    protected $attributes = [
        'status' => 'active',
        'token_version' => 1,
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
            'token_version' => $this->token_version,
        ];
    }

    public function getAccessibleServices(): array
    {
        return array_values(array_filter([
            $this->driverProfile?->getAccessStatus(),
            $this->customerProfile?->getAccessStatus(),
        ]));
    }

    public function driverProfile()
    {
        return $this->hasOne(DriverProfile::class);
    }

    public function customerProfile()
    {
        return $this->hasOne(CustomerProfile::class);
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }
}
