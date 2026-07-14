<?php

namespace App\Models\UserProfiles;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Interface\ServiceProfile;
use App\Models\Auth\User;
use App\Models\Attachment;

class DriverProfile extends Model implements ServiceProfile
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'driver_license_number',
        'ltfrb_case_number',
        'home_address',
        'city',
        'province',
        'zip_code',
        'vehicle_type',
        'license_plate_number',
        'vehicle_color',
        'body_number',
        'vehicle_registration_date',
        'rating',
        'suspended_until',
        'suspension_reason',
    ];

    public static function serviceName(): string
    {
        return 'driver';
    }
    public function getAccessStatus(): ?string
    {
        return $this->status === 'approved' ? static::serviceName() : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
