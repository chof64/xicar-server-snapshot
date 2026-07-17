<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\User;

class FcmToken extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);       
    }
}
