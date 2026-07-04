<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuspensionHistory extends Model
{
    use HasFactory;

    protected $table = 'suspension_histories';

    protected $fillable = [
        'user_id',
        'reason',
        'duration_days',
        'suspended_until',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
