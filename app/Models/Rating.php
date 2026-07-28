<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\User;

class Rating extends Model
{
    protected $fillable = [
        'user_id',
        'rating',
        'review',
        'is_default',
    ];

    protected $attributes = [
        'is_default' => true,
        'review' => '',
    ];

    public function rateable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
