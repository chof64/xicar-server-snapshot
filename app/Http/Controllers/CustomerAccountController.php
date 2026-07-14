<?php

namespace App\Http\Controllers;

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

class CustomerAccountController extends Controller
{
    public function createUserAccount(UserAccountRequest $request)
    {
        $validated = $request->validated();

        $auth = app('firebase.auth');

        try {
            $user = $auth->createUser([
                'email' => $validated['email'],
                'emailVerified' => false,
                'password' => $validated['password'],
                'disabled' => false,
            ]);
        } catch (EmailExists $e) {
            return response()->json([
                'error' => 'Email_Exists',
                'message' => 'Email already exists',
            ], 422);
        } catch (AuthException $e) {
            return response()->json([
                'error' => 'Auth_Error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (FirebaseException $e) {
            \Log::error("Firebase Error: {$e->getMessage()}");

            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        } catch (\Exception $e) {
            \Log::error("System Error: {$e->getMessage()}");

            return response()->json([
                'type' => 'System_Error',
                'error' => 'System error occurred',
            ], 500);
        }

        $userData = Arr::only($validated, [
            'first_name',
            'middle_name',
            'last_name',
            'phone_number',
        ]);
        $userData['user_id'] = $user->uid;
        $userData['role'] = 'customer';

        $customer = User::create($userData);
        $rewards = CampaignService::redeemSignupReward($customer);

        return response()->json([
            'type' => 'Account_Created',
            'message' => 'Customer account created successfully',
            'rewards' => $rewards,
        ], 201);
    }

    public function updateCustomerProfile(Request $request) 
    {
        $user = $request->user();
        $user = User::find($user['user_id']);

        $validated = $request->validate([
            'first_name' => ['required', 'string'],
            'middle_name' => ['nullable', 'string'],
            'last_name' => ['required', 'string'],
            'phone_number' => ['required', 'regex:/^(09|\+639)\d{9}$/'],
        ]);

        $user->update([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'phone_number' => $validated['phone_number'],
        ]);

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
