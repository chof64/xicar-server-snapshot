<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Attachment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'filename',
        'file_path',
    ];

    public static function saveAttachment($model ,$file, $filepath, $filename)
    {
        // throw \Exception($filepath);
        $completeFilePath = "{$filepath}/{$filename}.".$file->extension();
        Storage::disk('local')->putFileAs(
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
