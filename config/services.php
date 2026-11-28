<?php

// Servicios externos. CivicAI usa la API de Google para validar el inicio de sesión.
return [

    'google' => [
        // Se lee del archivo .env:  GOOGLE_CLIENT_ID=xxxx.apps.googleusercontent.com
        'client_id' => env('GOOGLE_CLIENT_ID'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];
