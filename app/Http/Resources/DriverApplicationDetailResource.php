<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Appeal;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverApplicationDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->driverProfile;
        $user = $profile->user;
        $uid = $user->user_id;

        $appeal = Appeal::where('user_id', $uid)
            ->where('status', 'pending')
            ->first();

        $suspensions = $profile->suspensionHistories()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($history) => [
                'id'             => $history->id,
                'reason'         => $history->reason,
                'duration_days'  => $history->duration_days,
                'suspended_until'=> $history->suspended_until,
                'created_at'     => $history->created_at,
            ]);

        // Eager-load reporter to avoid N+1
        $reports = Report::with(['reporter'])
            ->where('reportable_type', Booking::class)
            ->whereHasMorph('reportable', [Booking::class], function ($query) use ($uid) {
                $query->where('driver_id', $uid);
            })
            ->get()
            ->map(fn ($report) => [
                'id'            => $report->id,
                'reporter_name' => $report->reporter
                    ? "{$report->reporter->first_name} {$report->reporter->last_name}"
                    : 'Anonymous Customer',
                'report_type'   => $report->report_type,
                'description'   => $report->description,
                'status'        => $report->status,
                'created_at'    => $report->created_at,
            ]);

        // Eager-load user (customer) to avoid N+1
        $ratings = Rating::with(['user'])
            ->whereHasMorph('rateable', [Booking::class], function ($query) use ($uid) {
                $query->where('driver_id', $uid);
            })
            ->get()
            ->map(fn ($rating) => [
                'id'            => $rating->id,
                'customer_name' => $rating->user
                    ? "{$rating->user->first_name} {$rating->user->last_name}"
                    : 'Anonymous Customer',
                'rating'        => $rating->rating,
                'review'        => $rating->review,
                'created_at'    => $rating->created_at,
            ]);

        $isSuspended = $profile->suspended_until
            && Carbon::parse($profile->suspended_until)->isFuture();

        return [
            'uid'                => $user->user_id,
            'id'                 => $user->user_id,
            'appeal'             => $appeal ? [
                'id'           => $appeal->id,
                'message'      => $appeal->message,
                'status'       => $appeal->status,
                'submitted_at' => $appeal->created_at,
            ] : null,
            'suspension_history' => $suspensions,
            'reports'            => $reports,
            'ratings'            => $ratings,
            'application_status' => $this->status,
            'active_status'      => null,
            'status'             => $this->status,
            'rejected_reason'    => $this->rejected_reason,
            'submitted_at'       => $this->created_at,
            'approved_at'        => $this->status === 'approved' ? $this->updated_at : null,
            'user'               => [
                'user_id'       => $user->user_id,
                'first_name'    => $user->first_name,
                'middle_name'   => $user->middle_name,
                'last_name'     => $user->last_name,
                'phone_number'  => $user->phone_number,
                'role'          => $user->role,
                'status'        => $isSuspended ? 'suspended' : $user->status,
                'registered_at' => $user->created_at,
            ],
            'driver_profile'     => [
                'driver_license_number'    => $profile->driver_license_number,
                'ltfrb_case_number'        => $profile->ltfrb_case_number,
                'home_address'             => $profile->home_address,
                'city'                     => $profile->city,
                'province'                 => $profile->province,
                'zip_code'                 => $profile->zip_code,
                'vehicle_type'             => $profile->vehicle_type,
                'license_plate_number'     => $profile->license_plate_number,
                'vehicle_color'            => $profile->vehicle_color,
                'body_number'              => $profile->body_number,
                'vehicle_registration_date'=> $profile->vehicle_registration_date,
                'rating'                   => $profile->rating,
                'suspended_until'          => $profile->suspended_until,
                'suspension_reason'        => $profile->suspension_reason,
                'profile_picture_url'      => $profile->profilePictureAttachment?->url,
                'driver_license_url'       => $profile->driverLicenseAttachment?->url,
                'license_plate_url'        => $profile->licensePlateAttachment?->url,
                'vehicle_photo_url'        => $profile->vehiclePhotoAttachment?->url,
                'ltfrb_franchise_url'      => $profile->ltfrbFranchiseAttachment?->url,
                'orcr_url'                 => $profile->orcrAttachment?->url,
            ],
        ];
    }
}
