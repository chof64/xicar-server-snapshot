<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use \Illuminate\Support\Facades\Cache;

class User extends Model
{
    use HasFactory, SoftDeletes, HasRoles {
        hasPermissionTo as traitHasPermissionTo;
        hasRole as traitHasRole;
        roles as traitRoles;
        permissions as traitPermissions;
    }

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'phone_number',
        'role',
    ];

    protected $attributes = [
        'status' => 'active',
        'role' => 'customer',
    ];

    protected static function booted(): void
    {
        static::created(function (User $user) {
            if ($user->role !== 'admin') {
                $user->credit()->create();
            }
        });

        static::updated(function (User $user) {
            Cache::forget($user->user_id);
        });
        

        static::deleted(function (User $user) {
            Cache::forget($user->user_id);
        });
    }

    public function driverProfile()
    {
        return $this->hasOne(DriverProfile::class, 'user_id');
    }

    public function credit()
    {
        return $this->hasOne(Credit::class, 'user_id');
    }

    public function hasPermissionTo($permission, $guardName = null): bool
    {
        if ($this->role !== 'admin') {
            return false;
        }

        return $this->traitHasPermissionTo($permission, $guardName);
    }

    public function hasRole($roles, $guard = null): bool
    {
        if ($this->role !== 'admin') {
            return false;
        }

        return $this->traitHasRole($roles, $guard);
    }

    public function roles()
    {
        return $this->traitRoles();
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class, 'user_id', 'user_id');
    }
}
