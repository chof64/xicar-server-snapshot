<?php

declare(strict_types=1);

/*
 | The Kreait Laravel-Firebase package handles only a single concern in this
 | app today: driver approval/rejection push notifications via Firebase
 | Cloud Messaging (FCM). All other Firebase Admin SDK components (Auth,
 | Realtime Database, Firestore, Storage, ...) are intentionally left
 | unconfigured, since no production code path uses them and they each
 | carry credentials, configuration surface, and dependency weight.
 |
 | To migrate to a one-line JSON secret, set FIREBASE_CREDENTIALS to the
 | raw, minified contents of the Firebase service-account JSON file (the
 | value must begin with `{` so the Kreait resolver treats it as inline
 | JSON rather than a filesystem path).
 */

return [
    'default' => env('FIREBASE_PROJECT', 'app'),

    'projects' => [
        'app' => [
            'credentials' => env('FIREBASE_CREDENTIALS'),

            'cache_store' => env('FIREBASE_CACHE_STORE', 'file'),
        ],
    ],
];
