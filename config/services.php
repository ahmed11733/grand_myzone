<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'fcm' => [
        'server_key' => env('SERVER_KEY'),
        'project_id' => env('FCM_PROJECT_ID'),
        'credentials_path' => env('FCM_CREDENTIALS_PATH', storage_path('app/firebase/service-account.json')),
    ],
    'smsmisr' => [
        'environment' => env('SMS_MISR_ENVIRONMENT',2), //(*)environment="int" 1 For Live , 2 For Test
        'sender_id' => env('SMS_MISR_SENDER_ID','b611afb996655a94c8e942a823f1421de42bf8335d24ba1f84c437b2ab11ca27'), //(*)sender="string" "XXXX-XXXX-XXXX-XXXX-XXXX"
        'otp_template' => env('SMS_MISR_OTP_TEMPLATE'), //(*)template="string" "XXXX-XXXX-XXXX-XXXX-XXXX" Template Token
        'username' => env('SMS_MISR_USERNAME'),
        'password' => env('SMS_MISR_PASSWORD'),
        'default_language' => env('SMS_MISR_DEFAULT_LANGUAGE'),//(*)language=(int) 1 For English , 2 For Arabic , 3 For Unicode
    ],
    'Beams' => [
        'BEAMS_INSTANCE_ID' => env('BEAMS_INSTANCE_ID'),
        'BEAMS_SECRET_KEY' => env('BEAMS_SECRET_KEY'),
    ],
];
