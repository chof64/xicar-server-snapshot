<?php

namespace App\Http\Controllers\Account;

use Illuminate\Http\Request;
use App\Services\M360;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function requestOTP(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'regex:/^09\d{9}$/'],
        ]);

        $success = M360::sendOTP($validated['phone_number'], 'auth');

        if (!$success) {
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

        $success = M360::verifyOTP($validated['phone_number'], $validated['otp'], 'auth');

        if (!$success) {
            return response()->json([
                'type' => 'OTP_Error',
            ], 422);
        }

        return response()->json([
            'type' => 'OTP_Accepted',
            'message' => 'The otp was correct and accepted',
        ], 200);
    }
}
