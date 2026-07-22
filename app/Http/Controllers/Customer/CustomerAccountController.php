<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAccountRequest;
use App\Models\Auth\User;
use App\Services\CampaignService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Kreait\Firebase\Exception\Auth\EmailExists;
use Kreait\Firebase\Exception\AuthException;
use Kreait\Firebase\Exception\FirebaseException;
use Illuminate\Support\Facades\Redis;
use App\RedisKeys\CustomerKeys;
use App\RedisKeys\BookingKeys;
use Illuminate\Support\Facades\URL;
use App\Http\Requests\CustomerProfileRequest;

class CustomerAccountController extends Controller
{
    public function updateCustomerProfile(CustomerProfileRequest $request) 
    {
        $user = auth('api')->user();
        $validated = $request->validated();
        $user->customerProfile()->updateOrCreate($validated);

        return response()->json([
            'type' => 'Profile_Updated',
            'message' => 'Customer profile update successfully',
        ], 200);
    }

    public function verifyLogin(Request $request)
    {
        $user = $request->user();
        $user = User::find($user['user_id']);

        if (!$user['first_name']) {
            return response()->json([
                'type' => 'Missing_Data',
                'message' => 'First time user detected. Please submit user data.',
            ], 403);
        }

        $rewards = CampaignService::redeemLoginReward($user);

        $activeBooking = null;
        $customerState = Redis::hgetall(CustomerKeys::getStateKey($user->user_id));

        if (!empty($customerState['booking'])) {
        $bookingID = $customerState['booking'];
        $bookingState = Redis::hgetall(BookingKeys::getBookingKey($bookingID));
        if (!empty($bookingState)) {
            $driver = null;
            if (!empty($bookingState['driver'])) {
                $driver = User::with('driverProfile')->find($bookingState['driver']);
            }

            $activeBooking = [
                'booking_id' => $bookingID,
                'status' => $bookingState['status'],
                'driver_details' => $driver ? [
                    'first_name' => $driver->first_name,
                    'last_name' => $driver->last_name,
                    'rating' => $driver->driverProfile->rating,
                    'vehicle_type' => $driver->driverProfile->vehicle_type,
                    'vehicle_color' => $driver->driverProfile->vehicle_color,
                    'license_plate_number' => $driver->driverProfile->license_plate_number,
                    'profile_picture_link' => URL::temporarySignedRoute(
                        'driver.profile-picture.signed',
                        now()->addHours(2),
                        ['driverID' => $driver->id]
                    ),
                ] : null,
            ];
        }
    }

        return response()->json([
            'type' => 'Login_Success',
            'message' => 'Account logged in successfully',
            'rewards' => $rewards,
            'active_booking' => $activeBooking,
        ], 200);
    }

    public function getUserInfo(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'string'],
        ]);

        $user = $request->user();
        $user = User::find($user['user_id']);

        return response()->json([
            'first_name' => $user->user_name,
            'last_name' => $user->last_name,
            'phone_number' => $user->phone_number,
        ], 200);
    }
}
