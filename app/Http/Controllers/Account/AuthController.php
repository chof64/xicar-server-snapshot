<?php

namespace App\Http\Controllers\Account;

use Illuminate\Http\Request;
use App\Services\M360;
use App\Models\Auth\User;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function __construct(
        private M360 $m360,
    ) {}


    public function requestOTP(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'regex:/^09\d{9}$/'],
        ]);

        try {
            $this->m360->sendOTP($validated['phone_number'], 'auth');
        } catch (\Exception $e) {
            \Log::error('AuthController Error: ' . $e);
            return response()->json([
                'type' => 'System_Error',
                'message' => "Main system error",
            ], 500);
        }

        return response()->json([
            'type' => 'OTP_Sent',
            'message' => "The otp was sent successfully.",
        ], 200);
    }

    public function verifyOTP(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'regex:/^09\d{9}$/'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $success = $this->m360->verifyOTP($validated['phone_number'], $validated['otp'], 'auth');

        if (!$success) {
            return response()->json([
                'type' => 'OTP_Error',
                'message' => 'The otp for the given number is incorrect or has exired',
            ], 422);
        }

        $user = User::firstOrCreate(['phone_number' => $validated['phone_number']]);

        if ($user->status === 'banned') {
            return response()->json([
                'type'    => 'Account_Banned',
                'message' => 'Your account has been permanently banned.',
            ], 403);
        }

        $user->increment('token_version');
        $token = auth('api')->login($user);

        return response()->json([
            'type' => 'OTP_Accepted',
            'message' => 'The otp was correct and accepted',
            'token' => $token,
        ], 200);
    }

    public function logout()
    {
        auth('api')->invalidate();
        return response()->json([
            'type'    => 'Logged_Out',
            'message' => 'Successfully logged out.',
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'type'  => 'Token_Refreshed',
            'token' => auth('api')->refresh(),
        ]);
    }
}
