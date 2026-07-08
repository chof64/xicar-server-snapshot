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
        'filename',
        'file_path',
    ];

    protected $appends = [
        'url',
    ];

    /**
     * Get the dynamic URL for retrieving the attachment.
     */
    public function getUrlAttribute(): string
    {
        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/'.$this->file_path;

        if ($disk === 's3') {
            return Storage::disk('s3')->temporaryUrl($fullPath, now()->addMinutes(60));
        }

        return route('admin.driver.registration.attachment', ['id' => $this->id]);
    }

    public static function saveAttachment($model, $file, $filepath, $filename)
    {
        $completeFilePath = "{$filepath}/{$filename}.".$file->extension();
        $disk = config('filesystems.default', 'local');

        $existing = $model->attachments()->where('filename', $filename)->first();
        if ($existing) {
            if (Storage::disk($disk)->exists('attachments/'.$existing->file_path)) {
                Storage::disk($disk)->delete('attachments/'.$existing->file_path);
            }
            $existing->delete();
        }

        Storage::disk($disk)->putFileAs(
            'attachments',
            $file,
            $completeFilePath,
        );

        return $model->attachments()->create([
            'filename' => $filename,
            'file_path' => $completeFilePath,
        ])->id;
    }
}
