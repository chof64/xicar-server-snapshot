<?php

namespace App\Models\DriverData;

use Illuminate\Database\Eloquent\Model;
use App\Models\System\Attachment;


class CarVehicle extends Model
{
    protected $fillable = [
        'parent_vehicle_id',
        'ltfrb_case_number',
        'vehicle_type',
        'license_plate_number',
        'vehicle_color',
        'body_number',
        'vehicle_registration_date',
        'status',
        'comment'
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function driverApplication()
    {
        return $this->belongsTo(DriverApplication::class);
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
