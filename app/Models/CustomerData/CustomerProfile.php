<?php

namespace App\Models\CustomerData;

use App\Models\Credit;
use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\User;
use App\Interface\ServiceProfile;
use App\Models\System\Attachment;
use App\Models\Booking;

class CustomerProfile extends Model implements ServiceProfile
{
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'suspended_until',
        'suspension_reason',
    ];

    protected static function booted(): void
    {
        static::created(function (CustomerProfile $profile) {
            $profile->credit()->create();
        });
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function serviceName(): string
    {
        return 'customer';
    }

    public function getAccessStatus(): ?string
    {
        return static::serviceName();
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachmentable');
    }

    public function attachment(string $type): ?Attachment
    {
        return $this->attachments->firstWhere('type', $type);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getProfilePictureUrl(): string
    {
        $profilePic = $this->attachment('profile_picture');
        $profilePictureUrl = $profilePic
            ? $profilePic->url
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->getName()) . '&background=0D8ABC&color=fff';

        return $profilePictureUrl;
    }

    public function credit()
    {
        return $this->morphOne(Credit::class, 'creditable');
    }

    public function getName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
