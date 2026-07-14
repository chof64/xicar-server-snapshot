<?php

namespace App\Models;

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


    public function getUrlAttribute(): string
    {
    return $this->visibility === 'public'
        ? Storage::disk('s3')->url($this->file_path)
        : Storage::disk('s3')->temporaryUrl($this->file_path, now()->addMinutes(60));
    }
}
