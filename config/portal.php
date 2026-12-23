<?php

return [
    // First super admin, created by ProductionSeeder
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'social_links' => [
        'instagram' => [
            'label' => 'Instagram',
            'url' => env('PORTAL_SOCIAL_INSTAGRAM', 'https://www.instagram.com/dalitsamacharin/'),
        ],
        'facebook' => [
            'label' => 'Facebook',
            'url' => env('PORTAL_SOCIAL_FACEBOOK', 'https://www.facebook.com/dalitsamchar'),
        ],
        'youtube' => [
            'label' => 'YouTube',
            'url' => env('PORTAL_SOCIAL_YOUTUBE', 'https://www.youtube.com/@DalitSamachar'),
        ],
        'twitter' => [
            'label' => 'X (Twitter)',
            'url' => env('PORTAL_SOCIAL_TWITTER', 'https://x.com/DalitSamachar'),
        ],
    ],
];
