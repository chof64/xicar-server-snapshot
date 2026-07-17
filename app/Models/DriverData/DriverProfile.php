<?php

namespace App\Models\DriverData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Auth\User;
use App\Models\System\Attachment;
use App\Services\AttachmentService;

class DriverProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'driver_license_number',
        'home_address',
        'city',
        'province',
        'zip_code',
        'suspension_reason',
    ];

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachmentable');
    }

    public function attachment(string $type): ?Attachment
    {
        return $this->attachments->firstWhere('type', $type);
    }

    public function driverApplication()
    {
        return $this->belongsTo(DriverApplication::class);
    }
}
