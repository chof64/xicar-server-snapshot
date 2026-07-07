<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Models\FcmToken;

class FirebaseService
{
    public static function VerifyIdToken(string $sessionToken)
    {
        $verifiedToken = Firebase::auth()->verifyIdToken($sessionToken, false);
        $userID = $verifiedToken->claims()->get('sub');
        $email = $verifiedToken->claims()->get('email');

        return [
            'user_id' => $userID,
            'email' => $email,
        ];

        // $cacheKey = 'firebase_token_verification_' . sha1($sessionToken);
        // return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($sessionToken) {
        //     $verifiedToken = Firebase::auth()->verifyIdToken($sessionToken, false);
        //     $uid = $verifiedToken->claims()->get('sub');
        //     $user = User::where('user_id', $uid)->first();

        //     if (!$user) {
        //         $user = User::create([
        //             'user_id' => $uid,
        //         ]);
        //     }

        //     return [
        //         'user_id' => $uid,
        //         'role' => $user['role'],
        //     ];
        // });
    }

    public static function createdExistingUser($userID): User
    {
        $ridersDocument = Firebase::firestore()->database()->collection('riders')->document($userID);
        $riderSnapshot = $ridersDocument->snapshot();

        if ($riderSnapshot->exists()) {
            $riderData = $riderSnapshot->data();

            return User::create([
                'user_id' => $userID,
                'first_name' => $riderData['firstName'],
                'last_name' => $riderData['lastName'],
                'phone_number' => $riderData['phone'],
                'role' => 'driver',
            ]);
        }

        $usersDocument = Firebase::firestore()->database()->collection('users')->document($userID);
        $userSnapshot = $usersDocument->snapshot();

        if ($userSnapshot->exists()) {
            $userData = $userSnapshot->data();
            [$firstName, $lastName] = static::splitName($userData['fullName']);

            return User::create([
                'user_id' => $userID,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone_number' => $userData['phoneNumber'],
                'role' => 'customer',
            ]);
        }

        \Log::warning("FirebaseService: User {$userID} not found. Creating default user");

        return User::create([
            'user_id' => $userID,
        ]);
    }

    private static function splitName($fullName)
    {
        $parts = explode(' ', trim($fullName));
        if (count($parts) === 1) {
            return [$parts[0], ''];
        }
        $lastName = array_pop($parts);
        $firstName = implode(' ', $parts);

        return [$firstName, $lastName];
    }

    public static function getUser(string $email)
    {
        return Firebase::auth()->getUserByEmail($email)->uid;
    }

    public static function getRiderData(string $uid): Array
    {
        $ridersDocument = Firebase::firestore()->database()->collection('riders')->document($uid);
        $riderSnapshot = $ridersDocument->snapshot();

        if ($riderSnapshot->exists()) {
            $riderData = $riderSnapshot->data();
            return $riderData;
        }

        return [];
    }

    public static function sendToTokens(array $tokens, string $title, string $body)
    {
        if (empty($tokens)) {
            return;
        }

        $notification = Notification::create($title, $body);
        $message = CloudMessage::new()->withNotification($notification);
        $report = Firebase::messaging()->sendMulticast($message, $tokens);

        $tokensToDelete = array_merge(
            $report->invalidTokens(),
            $report->unknownTokens()
        );

        FcmToken::whereIn('token', $tokensToDelete)->delete();
    }
}
