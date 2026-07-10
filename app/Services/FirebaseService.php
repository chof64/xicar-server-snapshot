<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Models\FcmToken;
use App\Facades\Firestore;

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
    }

    public static function createdExistingUser($userID): User
    {
        $ridersDocument = Firestore::collection('riders')->document($userID);
        $riderSnapshot = $ridersDocument->snapshot();

        if ($riderSnapshot->exists()) {
            $riderData = $riderSnapshot->data();

            return User::firstOrCreate(
                ['user_id' => $userID],
                [
                    'first_name' => $riderData['firstName'] ?? '',
                    'last_name' => $riderData['lastName'] ?? '',
                    'phone_number' => $riderData['phone'] ?? null,
                    'role' => 'customer',
                ]
            );
        }

        $usersDocument = Firestore::collection('users')->document($userID);
        $userSnapshot = $usersDocument->snapshot();

        if ($userSnapshot->exists()) {
            $userData = $userSnapshot->data();
            [$firstName, $lastName] = static::splitName($userData['fullName']);

            return User::firstOrCreate(
                ['user_id' => $userID],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone_number' => $userData['phoneNumber'] ?? null,
                    'role' => 'customer',
                ]
            );
        }

        \Log::warning("FirebaseService: User {$userID} not found. Creating default user");

        return User::firstOrCreate(
            ['user_id' => $userID],
            [
                'role' => 'customer',
            ]
        );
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
        $ridersDocument = Firestore::collection('riders')->document($uid);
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
