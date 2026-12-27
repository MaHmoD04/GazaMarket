<?php

// حساب الأدمن الأساسي الذي ينشئه db:seed إذا لم يكن في الموقع أدمن أساسي
return [
    'owner' => [
        'name' => env('OWNER_NAME', 'الأدمن الأساسي'),
        'username' => env('OWNER_USERNAME', 'owner'),
        'email' => env('OWNER_EMAIL', 'owner@example.com'),
        'password' => env('OWNER_PASSWORD'),
    ],
];
