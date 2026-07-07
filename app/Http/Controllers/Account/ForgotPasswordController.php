<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\M360;
use Illuminate\Validation\Rules\Password;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Cache;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Exception\Auth\UserNotFound;

class ForgotPasswordController extends Controller
{
    public function sendOTP(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc,dns'],
        ]);

        try {
            $uid = FirebaseService::getUser($validated['email']);
        } catch(UserNotFound $e) {
            return response()->json([
                'type' => 'Missing_User',
                'message' => "The user with this email doesn't exist",
            ], 404);
        }

        $user = User::find($uid);
        if (!$user) {
            $user = FirebaseService::getRiderData($uid);
        }

        if (empty($user)) {
            \Log::error("Missing Data Error on id: {$uid}");
            return response()->json([
                'type' => 'System_Error',
            ], 500);
        }

        $success = M360::sendOTP($user['phone_number'], 'forgotPassword');

        if (!$success) {
            return response()->json([
                'type' => 'System_Error',
                'message' => "Main system error",
            ], 500);
        }

        $phone = $user['phone_number'];
        $masked = substr($phone, 0, 4) . str_repeat('*', strlen($phone) - 7) . substr($phone, -3);
        return response()->json([
            'type' => 'OTP_Sent',
            'message' => "The otp was sent successfully.",
            'phone_number' => $masked,
        ], 200);
    }

    public function verifyOTP(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc,dns'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        try {
            $uid = FirebaseService::getUser($validated['email']);
        } catch(UserNotFound $e) {
            return response()->json([
                'type' => 'Missing_User',
                'message' => "The user with this email doesn't exist",
            ], 404);
        }

        $user = User::find($uid);
        if (!$user) {
            $user = FirebaseService::getRiderData($uid);
        }

        if (empty($user)) {
            \Log::error("Missing Data Error on id: {$uid}");
            return response()->json([
                'type' => 'System_Error',
            ], 500);
        }

        $success = M360::verifyOTP($user['phone_number'], $validated['otp'], 'forgotPassword');
        if (!$success) {
            return response()->json([
                'type' => 'OTP_Error',
            ], 422);
        }

        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);
        Cache::put("resetToken/{$hashedToken}", $uid, now()->addMinutes(10));

        return response()->json([
            'type' => 'OTP_Accepted',
            'message' => 'The otp was correct and accepted',
            'change_token' => $token,
        ], 200);
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
            'change_token' => ['required', 'string'],
        ]);

        $hashedToken = hash('sha256', $validated['change_token']);
        $uid = Cache::get("resetToken/{$hashedToken}");

        if (!$uid) {
            return response()->json([
                'type' => 'Invalid_Change_Token',
                'message' => 'The password change token was expired',
            ], 401);
        }

        Firebase::auth()->updateUser($uid, [
            'password' => $validated['password'],
        ]);

        Cache::forget("resetToken/{$hashedToken}");

        return response()->json([
            'type' => 'Password_Change_Success',
            'message' => 'Password was changed successfully',
        ], 200);
    }
}
