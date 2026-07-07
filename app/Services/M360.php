<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class M360
{
    public static function sendOTP(string $phoneNumber, string $type): bool
    {
        $secretKey = config('m360.secret');
        $requestID = config('m360.request');
        $senderName = config('m360.sender');

        if (!$secretKey || !$requestID) {
            Log::error('Movider API credentials are not set.');
            return false;
        }

        $otp = rand(100000, 999999);
        $message = "Your Xicar OTP is: {$otp}. Do not share it to others.";

        \Log::info($otp);
        Cache::put("otp/{$type}/{$phoneNumber}", hash('sha256', $otp), now()->addMinutes(5));

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => "Basic {$secretKey}",
            ])->post('https://api.m360.com.ph/v4/sms/send', [
                'from' => $senderName,
                'to' => [$phoneNumber],
                'dcs' => 0,
                'request_id' => $requestID,
                'content' => [
                    'text' => $message,
                ],
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('M360 API Error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('M360 Exception: ' . $e->getMessage());
            return false;
        }
    }

    public static function verifyOTP(string $phoneNumber, string $submittedOtp, string $type): bool
    {
        $cacheKey = "otp/{$type}/{$phoneNumber}";
        $storedOtp = Cache::get($cacheKey);

        \Log::info($submittedOtp);
        if (!$storedOtp || $storedOtp !== hash('sha256', $submittedOtp)) {
            return false;
        }

        Cache::forget($cacheKey);

        return true;
    }
}