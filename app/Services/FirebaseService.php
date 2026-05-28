<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Kreait\Laravel\Firebase\Facades\Firebase;
use App\Models\User;
use Exception;

class FirebaseService
{
    public static function VerifyIdToken(string $sessionToken)
    {
        $cacheKey = 'firebase_token_verification_' . sha1($sessionToken);
        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($sessionToken) {
            $verifiedToken = Firebase::auth()->verifyIdToken($sessionToken, false);
            $uid = $verifiedToken->claims()->get('sub');
            $user = User::where('user_id', $uid)->first();

            if (!$user) {
                $user = User::create([
                    'user_id' => $uid,
                ]);
            }

            return [
                'user_id' => $uid,
                'role' => $user['role'],
            ];
        });
    }
}
