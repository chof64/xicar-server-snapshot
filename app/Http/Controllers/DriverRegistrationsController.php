<?php

namespace App\Http\Controllers;

use App\Http\Resources\DriverApplicationDetailResource;
use App\Http\Resources\DriverApplicationResource;
use App\Models\Attachment;
use App\Models\DriverApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Facades\Broadcast;
use App\Events\WebsocketEvents\DriverApplicationEvent;
use App\Jobs\SendFcmNotificationJob;
use Illuminate\Support\Facades\Redis;
use App\RedisKeys\DriverKeys;
use App\Services\CampaignService;

class DriverRegistrationsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min($request->input('limit', 10), 30);

        $model = DriverApplication::with('driverProfile.user')->whereHas('driverProfile.user');

        if (isset($request['basicSearch'])) {
            $search = $request['basicSearch'];
            $model->where(function ($query) use ($search) {
                $query->whereHas('driverProfile.user', function ($q) use ($search) {
                    $q->where('first_name', 'ilike', "%$search%")
                        ->orWhere('middle_name', 'ilike', "%$search%")
                        ->orWhere('last_name', 'ilike', "%$search%");
                })
                    ->orWhereHas('driverProfile', function ($q) use ($search) {
                        $q->where('driver_license_number', 'ilike', "%$search%")
                            ->orWhere('license_plate_number', 'ilike', "%$search%");
                    });
            });
        }

        $status = $request->input('status', 'pending');

        if ($status === 'suspended') {
            $model->whereHas('driverProfile', function ($query) {
                $query->whereNotNull('suspended_until')->where('suspended_until', '>', now());
            });
        } else {
            if ($status !== 'all') {
                $model->where('status', $status);
            }
            $model->whereHas('driverProfile', function ($query) {
                $query->whereNull('suspended_until')->orWhere('suspended_until', '<=', now());
            });
        }

        $model = $model->paginate($perPage);

        return Inertia::render('Driver/Index', [
            'driverApplication' => DriverApplicationResource::collection($model),
        ]);
    }

    public function show(Request $request, $uid)
    {
        $application = DriverApplication::whereHas('driverProfile', function ($query) use ($uid) {
            $query->where('user_id', $uid);
        })->with([
                    'driverProfile.user',
                    'driverProfile.profilePictureAttachment',
                    'driverProfile.driverLicenseAttachment',
                    'driverProfile.licensePlateAttachment',
                    'driverProfile.vehiclePhotoAttachment',
                    'driverProfile.ltfrbFranchiseAttachment',
                    'driverProfile.orcrAttachment',
                ])->firstOrFail();

        return Inertia::render('Driver/Show', [
            'driverApplication' => (new DriverApplicationDetailResource($application))->resolve(),
        ]);
    }


    public function viewAttachment(Request $request, $id)
    {
        $attachment = Attachment::findOrFail($id);

        $disk = config('filesystems.default', 'local');
        $fullPath = 'attachments/' . $attachment->file_path;

        if (!Storage::disk($disk)->exists($fullPath)) {
            abort(404, 'Attachment file not found.');
        }

        return Storage::disk($disk)->response($fullPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    public function updateStatus(Request $request, $uid)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending,re-approval',
            'rejected_reason' => 'required_if:status,rejected|nullable|string|max:500',
        ]);

        $application = DriverApplication::with('driverProfile.user.fcmTokens')
            ->whereHas('driverProfile', function ($query) use ($uid) {
                $query->where('user_id', $uid);
            })
            ->firstOrFail();

        $application->update([
            'status' => $request->status,
            'rejected_reason' => $request->status === 'rejected' ? $request->rejected_reason : null,
        ]);

        if ($request->status === 'approved') {
            $user = $application->driverProfile->user;
            $user->update(['role' => 'driver']);
            CampaignService::redeemDriverApprovalReward($user);
        }

        $message = match ($request->status) {
            'approved' => [
                'title' => 'Application Approved',
                'body' => 'Your driver application has been approved! You can now go online and start accepting bookings.',
            ],
            'rejected' => [
                'title' => 'Application Rejected',
                'body' => 'Your driver application was not approved. Please open the app to view the reason and next steps.',
            ],
            default => null,
        };

        if ($message) {
            SendFcmNotificationJob::dispatch(
                $application->driverProfile->user->fcmTokens->pluck('token')->toArray(),
                $message['title'],
                $message['body'],
            );
        }

        Broadcast::event(new DriverApplicationEvent(
            $application->driverProfile->user_id,
            $request->status,
        ));

        return redirect()->back();
    }

    public function updateDetails(Request $request, $uid)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'driver_license_number' => 'required|string|max:20',
            'ltfrb_case_number' => 'required|string|max:50',
            'home_address' => 'required|string|max:100',
            'city' => 'required|string|max:20',
            'province' => 'required|string|max:20',
            'zip_code' => 'required|numeric',
            'vehicle_type' => 'required|string|max:30',
            'license_plate_number' => 'required|string|max:20',
            'vehicle_color' => 'required|string|max:20',
            'body_number' => 'nullable|numeric',
            'vehicle_registration_date' => 'required|date',
        ]);

        $user = User::findOrFail($uid);
        $user->update([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
        ]);

        if ($user->driverProfile) {
            $user->driverProfile->update([
                'driver_license_number' => $request->driver_license_number,
                'ltfrb_case_number' => $request->ltfrb_case_number,
                'home_address' => $request->home_address,
                'city' => $request->city,
                'province' => $request->province,
                'zip_code' => $request->zip_code,
                'vehicle_type' => $request->vehicle_type,
                'license_plate_number' => $request->license_plate_number,
                'vehicle_color' => $request->vehicle_color,
                'body_number' => $request->body_number,
                'vehicle_registration_date' => $request->vehicle_registration_date,
            ]);
        }

        return redirect()->back();
    }

    public function suspend(Request $request, $uid)
    {
        $request->validate([
            'days' => 'required|integer|min:0',
            'hours' => 'required|integer|min:0',
            'seconds' => 'required|integer|min:0',
            'reason' => 'required|string|max:1000',
        ]);

        $user = User::with('driverProfile')->findOrFail($uid);

        $days = (int) $request->input('days', 0);
        $hours = (int) $request->input('hours', 0);
        $seconds = (int) $request->input('seconds', 0);

        if ($days === 0 && $hours === 0 && $seconds === 0) {
            return redirect()->back()->withErrors([
                'days' => 'At least one time unit must be greater than 0.'
            ]);
        }

        $until = now()
            ->addDays($days)
            ->addHours($hours)
            ->addSeconds($seconds);

        if ($user->driverProfile) {
            $user->driverProfile->update([
                'suspended_until' => $until,
                'suspension_reason' => $request->reason,
            ]);
        }

        // Save to histories
        \App\Models\SuspensionHistory::create([
            'user_id' => $user->user_id,
            'reason' => $request->reason,
            'duration_days' => $days,
            'suspended_until' => $until,
        ]);

        return redirect()->back();
    }

    public function unsuspend($uid)
    {
        $user = User::with('driverProfile')->findOrFail($uid);

        if ($user->driverProfile) {
            $user->driverProfile->update([
                'suspended_until' => null,
                'suspension_reason' => null,
            ]);
        }

        return redirect()->back();
    }

    public function resolveAppeal(Request $request, $uid)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $user = User::with('driverProfile')->findOrFail($uid);
        $appeal = \App\Models\Appeal::where('user_id', $uid)->where('status', 'pending')->firstOrFail();

        if ($request->action === 'approve') {
            if ($user->driverProfile) {
                $user->driverProfile->update([
                    'suspended_until' => null,
                    'suspension_reason' => null,
                ]);
            }
            $appeal->update(['status' => 'approved']);
        } else {
            $appeal->update(['status' => 'rejected']);
        }

        return redirect()->back();
    }

    public function reportsIndex(Request $request)
    {
        // Mark all pending customer reports as reviewed once the admin lands on reports page
        \App\Models\Report::where('status', 'pending')->update(['status' => 'reviewed']);

        $perPage = min($request->input('limit', 10), 30);

        $reports = \App\Models\Report::with(['reporter'])
            ->where('reportable_type', \App\Models\Booking::class)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $reportsCollection = [
            'data' => $reports->map(function ($report) {
                $reporter = $report->reporter;
                $booking = $report->reportable;
                $driver = $booking ? $booking->driver : null;

                return [
                    'id' => $report->id,
                    'reporter_name' => $reporter ? "{$reporter->first_name} {$reporter->last_name}" : 'Anonymous Customer',
                    'driver_name' => $driver ? "{$driver->first_name} {$driver->last_name}" : 'N/A',
                    'driver_uid' => $driver ? $driver->user_id : null,
                    'report_type' => $report->report_type,
                    'description' => $report->description,
                    'status' => $report->status,
                    'created_at' => $report->created_at,
                ];
            })->all(),
            'links' => $reports->linkCollection()->toArray(),
            'prev_page_url' => $reports->previousPageUrl(),
            'next_page_url' => $reports->nextPageUrl(),
            'total' => $reports->total(),
            'from' => $reports->firstItem(),
            'to' => $reports->lastItem(),
        ];

        return Inertia::render('Report/Index', [
            'reports' => $reportsCollection,
        ]);
    }

    public function tracking()
    {
        return Inertia::render('Driver/Tracking');
    }

    public function trackingData()
    {
        // Get all active driver IDs from the Redis ZSet
        $driverIDs = Redis::zrange(DriverKeys::getOnlineZSetKey(), 0, -1);

        if (empty($driverIDs)) {
            return response()->json([]);
        }

        $drivers = [];

        // Pipeline to fetch all driver states from Redis
        $pipe = Redis::pipeline();
        foreach ($driverIDs as $id) {
            $pipe->hgetall(DriverKeys::getStateKey($id));
        }
        $states = $pipe->exec();

        foreach ($states as $index => $state) {
            if (empty($state)) {
                continue;
            }

            // Expose the driver state details
            $drivers[] = [
                'id' => $driverIDs[$index],
                'latitude' => (float) ($state['latitude'] ?? 0.0),
                'longitude' => (float) ($state['longitude'] ?? 0.0),
                'status' => $state['status'] ?? 'unknown',
                'name' => $state['name'] ?? 'Online Driver',
                'rating' => $state['rating'] ?? '5.0',
                'plate' => $state['plate'] ?? 'N/A',
                'vehicle_type' => $state['vehicle_type'] ?? 'N/A',
                'profile_picture' => $state['profile_picture'] ?? '',
                'customer_name' => $state['customer_name'] ?? '',
            ];
        }

        return response()->json($drivers);
    }
}
