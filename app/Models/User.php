<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'phone_number',
    ];

    protected $attributes = [
        'role' => 'customer',
        'status' => 'active',
    ];
}
