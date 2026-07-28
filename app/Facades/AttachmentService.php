<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Services\AttachmentService as Service;
use App\Models\System\Attachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

/**
 * @method static Attachment store(Model $model, UploadedFile $file, string $type, string $visibility = 'private')
 * @method static void delete(Attachment $attachment, bool $forceDelete = false)
 * 
 * @see \App\Services\AttachmentService
 */
class AttachmentService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Service::class;
    }
}
