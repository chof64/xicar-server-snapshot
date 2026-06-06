<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverApplication extends Model
{
    protected $fillable = [
        'status',
        'rejected_reason',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];
}
