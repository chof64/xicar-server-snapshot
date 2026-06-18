<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'reporter_id',
        'report_type',
        'status',
        'description',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }
}
