<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attachment extends Model
{
    use SoftDeletes;

    public $timestamps = false;

    protected $fillable = [
        'type',
        'file_path',
        'visibility',
    ];

    protected $appends = ['url'];

    public function getUrlAttribute(): string
    {
    return $this->visibility === 'public'
        ? Storage::disk('s3')->temporaryUrl($this->file_path, now()->addDays(7))
        : Storage::disk('s3')->temporaryUrl($this->file_path, now()->addMinutes(60));
    }
}
