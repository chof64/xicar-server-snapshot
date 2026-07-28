<?php

namespace App\Models\DriverData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\System\Attachment;
use App\Models\Auth\User;

class DriverApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'driver_license_number',
        'driver_license_expiration_date',
        'status',
        'comment',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function driverProfile()
    {
        return $this->belongsTo(DriverProfile::class);
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachmentable');
    }

    public function attachment(string $type): ?Attachment
    {
        return $this->attachments->firstWhere('type', $type);
    }
}
