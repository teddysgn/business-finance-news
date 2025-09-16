<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Socialite Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for storing the configuration for Laravel Socialite
    | including SSL certificate paths and custom settings.
    |
    */

    'ssl_certificate_path' => env('SSL_CERTIFICATE_PATH', 'C:\laragon\etc\ssl\cacert.pem'),

    'guzzle_options' => [
        'timeout' => env('SOCIALITE_TIMEOUT', 30),
        'connect_timeout' => env('SOCIALITE_CONNECT_TIMEOUT', 10),
        'verify' => env('SSL_CERTIFICATE_PATH', 'C:\laragon\etc\ssl\cacert.pem'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Mode
    |--------------------------------------------------------------------------
    |
    | Enable debug mode to log SSL certificate issues and connection problems.
    |
    */

    'debug' => env('SOCIALITE_DEBUG', false),

];
