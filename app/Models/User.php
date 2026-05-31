<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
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
        'status' => 'pending',
        'role' => 'customer',
    ];

    public function driverProfile()
    {
        return $this->hasOne(DriverProfile::class, 'user_id');
    }
}
