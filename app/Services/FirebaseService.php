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
        return User::firstOrCreate(
            ['user_id' => $userID],
            [
                'role' => 'customer',
            ]
        );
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
