<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'message',
        'status',
    ];

    public function driverProfile()
    {
        return $this->belongsTo(DriverProfile::class, 'user_id', 'user_id');
    }
}
