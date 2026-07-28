<?php

namespace App\Http\Controllers\Admin;

use App\Events\DriverApprovedEvent;
use App\Facades\AttachmentService;
use App\Models\DriverData\DriverApplication;
use Illuminate\Support\Facades\DB;

class DriverRegistrationsController
{
    public function approveApplication(int $driverApplicationID)
    {
        $driverApplication = DriverApplication::with('driverProfile.user')->findOrFail($driverApplicationID);
        $driverProfile = $driverApplication->driverProfile;

        DB::transaction(function () use ($driverApplication, $driverProfile) {
            $existingApplication = $driverProfile->current_application;

            if ($existingApplication && $existingApplication->id !== $driverApplication->id) {
                foreach ($existingApplication->attachments as $attachment) {
                    AttachmentService::delete($attachment);
                }
                $existingApplication->forceDelete();
            }

            $driverApplication->update(['status' => 'approved']);
            $driverProfile->update(['status' => 'approved']);
        });

        return response()->json([
            'code' => 'Driver_Application_Approved',
            'message' => 'Driver application has been approved successfully.',
        ], 200);
    }

    // Note for nigga dro
    // For rejectApplication function, it should only change the driverProfile status to rejected if
    // the driver has no currently approved driverApplication.
}