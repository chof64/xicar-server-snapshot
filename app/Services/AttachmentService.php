<?php

namespace App\Services;

use App\Models\System\Attachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    public function store(Model $model, UploadedFile $file, string $type, string $visibility = 'private'): Attachment
    {
        $folder = Str::snake(class_basename($model)) . 's';
        $path = "{$folder}/{$model->getKey()}/{$type}.{$file->extension()}";

        $existing = $model->attachments()->where('type', $type)->first();
        if ($existing) {
            Storage::disk('s3')->delete($existing->file_path);
            $existing->delete();
        }

        Storage::disk('s3')->putFileAs(
            dirname($path),
            $file,
            basename($path),
            $visibility,
        );

        return $model->attachments()->create([
            'type' => $type,
            'file_path' => $path,
            'visibility' => $visibility,
        ]);
    }

    public function delete(Attachment $attachment, bool $forceDelete = false): void
    {
        Storage::disk('s3')->delete($attachment->file_path);

        if ($forceDelete) {
            $attachment->forceDelete();
        } else {
            $attachment->delete();
        }
    }
}