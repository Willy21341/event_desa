<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Social Media Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for social media sharing features
    |
    */

    'facebook' => [
        'app_id' => env('FACEBOOK_APP_ID', ''),
        'app_secret' => env('FACEBOOK_APP_SECRET', ''),
    ],

    'twitter' => [
        'api_key' => env('TWITTER_API_KEY', ''),
        'api_secret' => env('TWITTER_API_SECRET', ''),
    ],

    'instagram' => [
        'app_id' => env('INSTAGRAM_APP_ID', ''),
        'app_secret' => env('INSTAGRAM_APP_SECRET', ''),
    ],
];
