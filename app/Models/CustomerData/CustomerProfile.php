<?php

namespace App\Models\CustomerData;

use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\User;
use App\Interface\ServiceProfile;
use App\Models\System\Attachment;

class CustomerProfile extends Model implements ServiceProfile
{
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'suspended_until',
        'suspension_reason',
    ];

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
}
