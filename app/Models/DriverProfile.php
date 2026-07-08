<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DriverProfile extends Model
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function suspensionHistories()
    {
        return $this->hasMany(SuspensionHistory::class, 'user_id', 'user_id');
    }

    public function appeals()
    {
        return $this->hasMany(Appeal::class, 'user_id', 'user_id');
    }

    public function getIsActiveAttribute(): bool
    {
        return !$this->suspended_until || \Carbon\Carbon::parse($this->suspended_until)->isPast();
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('suspended_until')
              ->orWhere('suspended_until', '<=', now());
        });
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachmentable');
    }

    public function profilePictureAttachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable')->where('filename', 'profile_picture');
    }

    public function driverLicenseAttachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable')->where('filename', 'driver_license');
    }

    public function licensePlateAttachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable')->where('filename', 'license_plate');
    }

    public function vehiclePhotoAttachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable')->where('filename', 'vehicle_photo');
    }

    public function ltfrbFranchiseAttachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable')->where('filename', 'ltfrb_franchise');
    }

    public function orcrAttachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable')->where('filename', 'orcr');
    }

    public function driverApplication()
    {
        return $this->hasOne(DriverApplication::class, 'driver_profile_id');
    }
}
