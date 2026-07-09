<?php

declare(strict_types=1);

return [
    /*
     * ------------------------------------------------------------------------
     * Default Firebase project
     * ------------------------------------------------------------------------
     */

    'default' => env('FIREBASE_PROJECT', 'app'),

    /*
     * ------------------------------------------------------------------------
     * Firebase project configurations
     * ------------------------------------------------------------------------
     */

    'projects' => [
        'app' => [

            /*
             * ------------------------------------------------------------------------
             * Credentials / Service Account
             * ------------------------------------------------------------------------
             *
             * In order to access a Firebase project and its related services using a
             * server SDK, requests must be authenticated. For server-to-server
             * communication this is done with a Service Account.
             *
             * If you don't already have generated a Service Account, you can do so by
             * following the instructions from the official documentation pages at
             *
             * https://firebase.google.com/docs/admin/setup#initialize_the_sdk
             *
             * Once you have downloaded the Service Account JSON file, you can use it
             * to configure the package.
             *
             * If you don't provide credentials, the Firebase Admin SDK will try to
             * auto-discover them
             *
             * - by checking the environment variable FIREBASE_CREDENTIALS
             * - by checking the environment variable GOOGLE_APPLICATION_CREDENTIALS
             * - by trying to find Google's well known file
             * - by checking if the application is running on GCE/GCP
             *
             * If no credentials file can be found, an exception will be thrown the
             * first time you try to access a component of the Firebase Admin SDK.
             *
             */

            'credentials' => env('FIREBASE_CREDENTIALS', env('GOOGLE_APPLICATION_CREDENTIALS')),
            // 'credentials' => [
            //     "type" => "service_account",
            //     "project_id" => "xicarv2",
            //     "private_key_id" => "b0319748dccf42e49db902e3942b1c6a0afccc7b",
            //     "private_key" => "-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDrE7MapWlC0rk2\nwiEhgj+Zj8rLoceU6rCqrp+8tVS/L6/bkmIoouUSw6M6PMkm7yivZFBS9hxs4O0c\nbsMepkMWQxDbpiuFsUxdM5D9uJnqgusiCJ2Ws2nnCuSo2pd/ynwqXrwtJOi17iGl\nJBP81Ztz35c8sBcsG2FTaTeSpOMc8ZrleBOl0ATsumSaKIysddaDeKMElt7fXjfV\n6bY37Bb4F2UH1XxRbnUxezY3agIam9ZyFz297IWORittSaA0zG0qJnR994WxC1Mc\nbv8djZonQ1JFVEhCJ5RrVB8kD+8hSIZF/0BA/EiJdc5EjFaPCQUop2aMcQ2BI27X\nQPJKwxnzAgMBAAECggEACnmsQRzrd3pwanJBvuTqjjgMIprcJYfeK4NW9uliepdW\nnNA4s44R6ye9cSDrgPxAGEcke5RTNYuoXtxiSxrzLl2UTyI05xY8sujs8xsNlzFF\ngEfyzcspuVpdtvCJ6iKzYCf5XRs7i3yuRYk5ospAZrkPjwX0+/z6wn7HAGMWNvni\nihhc1JJlAumlzQ3KMfU7fyjrq7YLDnv8BHWmaS7HVOezCf1rB3wpiax0vZp0qpiS\nAXe/+bhu1GMri9/wwBMIjOj7JyW9rbbXUZ5NYpdPElb1Fk97v65BfltyQ/jESaIs\n3R9pRVhlYAAmAKji2Y8cUf0iuaLwPrg2CM+XbyvVQQKBgQD7SvEZF7TZ4rkIUdJ7\nRM0hN4eMyLrnsVucDWvuZ0LZ5iXj4Aq5ib8U8WRcG6oJMXSOYPDRrQsA3IPTZwSl\nV/H1cMeZgQaYOXiTBmmQYmwr/PcU3EXD1k0m3lxuCDhC1Xo21lqvI0Uk/KbbN+Ja\nYJcO7+IcahgWsNEntRwx4Q6iAwKBgQDvev79oQDWNerbbqBmEh5lCVqyLUNEGSlG\nXTnANBFMLNofNvg4IRAq0+IdbOwy9EPyKFk+P8KmLaycM6/VlrW8fSwT4pmd4py5\nGmb/OGMrVF8nhlHnjKwlZ+2S71OHwn2wurCqFdH4Niw38utjBO7ngPq79A7Qltjb\nORKsHUKdUQKBgQDoBW8NKx1Z3IPZ0aqVFJaOJ/ZpH+GrEdAzCxVvvzozdNPhTji4\nzR14GdX/Ua+y403qNEnGX478UZ8KL2FTxRrr8yDodACBxva0UcRggu+7wcrlIOjt\nhE4iKEeRdNd1piQ8w7hhYyBxoTHy0OuXZP201fqhH7h0IvhLQGbzCwj2vwKBgG2J\nPIiV0+Qm1T145DTLpMth8/H7cgD74T0l9vxK1H6bJUmRwwcpWFO+hnYfFApaX5mr\niuZGE6oeygzIN2ziek20kyylQM5OkJC52tJx4Co5dSyG63+VgEe7uZazkOlPtF3Z\nhmTFhjyZyq/slG2+G+gXvpepkf0mghoDiN7go0+BAoGADyA+emnkO9d6oszqN5iA\nR91Xok2PFoxRBv24NV0LlCGjunpijAhTKlpzXWqAbRpt9vEzpar6bp3B3rn8R5M7\nyD5TFYDdS1it+9rtX6DWJeOM6A8fWrrJfDMQEf8NutHbs83J7MKcreeCi3b9GJn7\nIlogNhm+stgEcebZ5/q1vME=\n-----END PRIVATE KEY-----\n",
            //     "client_email" => "firebase-adminsdk-fbsvc@xicarv2.iam.gserviceaccount.com",
            //     "client_id" => "102423228799040430677",
            //     "auth_uri" => "https://accounts.google.com/o/oauth2/auth",
            //     "token_uri" => "https://oauth2.googleapis.com/token",
            //     "auth_provider_x509_cert_url" => "https://www.googleapis.com/oauth2/v1/certs",
            //     "client_x509_cert_url" => "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-fbsvc%40xicarv2.iam.gserviceaccount.com",
            //     "universe_domain" => "googleapis.com"
            // ],

            /*
             * ------------------------------------------------------------------------
             * Firebase Auth Component
             * ------------------------------------------------------------------------
             */

            'auth' => [
                'tenant_id' => env('FIREBASE_AUTH_TENANT_ID'),
            ],

            /*
             * ------------------------------------------------------------------------
             * Firestore Component
             * ------------------------------------------------------------------------
             */

            'firestore' => [

                /*
                 * If you want to access a Firestore database other than the default database,
                 * enter its name here.
                 *
                 * By default, the Firestore client will connect to the `(default)` database.
                 *
                 * https://firebase.google.com/docs/firestore/manage-databases
                 */

                // 'database' => env('FIREBASE_FIRESTORE_DATABASE'),
            ],

            /*
             * ------------------------------------------------------------------------
             * Firebase Realtime Database
             * ------------------------------------------------------------------------
             */

            'database' => [

                /*
                 * In most of the cases the project ID defined in the credentials file
                 * determines the URL of your project's Realtime Database. If the
                 * connection to the Realtime Database fails, you can override
                 * its URL with the value you see at
                 *
                 * https://console.firebase.google.com/u/1/project/_/database
                 *
                 * Please make sure that you use a full URL like, for example,
                 * https://my-project-id.firebaseio.com
                 */

                'url' => env('FIREBASE_DATABASE_URL'),

                /*
                 * As a best practice, a service should have access to only the resources it needs.
                 * To get more fine-grained control over the resources a Firebase app instance can access,
                 * use a unique identifier in your Security Rules to represent your service.
                 *
                 * https://firebase.google.com/docs/database/admin/start#authenticate-with-limited-privileges
                 */

                // 'auth_variable_override' => [
                //     'uid' => 'my-service-worker'
                // ],

            ],

            /*
             * ------------------------------------------------------------------------
             * Firebase Cloud Storage
             * ------------------------------------------------------------------------
             */

            'storage' => [

                /*
                 * Your project's default storage bucket usually uses the project ID
                 * as its name. If you have multiple storage buckets and want to
                 * use another one as the default for your application, you can
                 * override it here.
                 */

                'default_bucket' => env('FIREBASE_STORAGE_DEFAULT_BUCKET'),

            ],

            /*
             * ------------------------------------------------------------------------
             * Caching
             * ------------------------------------------------------------------------
             *
             * The Firebase Admin SDK can cache some data returned from the Firebase
             * API, for example Google's public keys used to verify ID tokens.
             *
             */

            'cache_store' => env('FIREBASE_CACHE_STORE', 'file'),

            /*
             * ------------------------------------------------------------------------
             * Logging
             * ------------------------------------------------------------------------
             *
             * Enable logging of HTTP interaction for insights and/or debugging.
             *
             * Log channels are defined in config/logging.php
             *
             * Successful HTTP messages are logged with the log level 'info'.
             * Failed HTTP messages are logged with the log level 'notice'.
             *
             * Note: Using the same channel for simple and debug logs will result in
             * two entries per request and response.
             */

            'logging' => [
                'http_log_channel' => env('FIREBASE_HTTP_LOG_CHANNEL'),
                'http_debug_log_channel' => env('FIREBASE_HTTP_DEBUG_LOG_CHANNEL'),
            ],

            /*
             * ------------------------------------------------------------------------
             * HTTP Client Options
             * ------------------------------------------------------------------------
             *
             * Behavior of the HTTP Client performing the API requests
             */

            'http_client_options' => [

                /*
                 * Use a proxy that all API requests should be passed through.
                 * (default: none)
                 */

                'proxy' => env('FIREBASE_HTTP_CLIENT_PROXY'),

                /*
                 * Set the maximum amount of seconds (float) that can pass before
                 * a request is considered timed out
                 *
                 * The default time out can be reviewed at
                 * https://github.com/beste/firebase-php/blob/6.x/src/Firebase/Http/HttpClientOptions.php
                 */

                'timeout' => env('FIREBASE_HTTP_CLIENT_TIMEOUT'),

                'guzzle_middlewares' => [
                    // MyInvokableMiddleware::class,
                    // [MyMiddleware::class, 'static_method'],
                ],
            ],
        ],
    ],
];
