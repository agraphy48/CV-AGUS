<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'cv/download-dark'],
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    'allowed_origins' => array_values(array_filter([
        env('APP_URL', 'https://agus.portal-egn.com'),
        env('FRONTEND_URL_1'),
        env('FRONTEND_URL_2'),
        env('FRONTEND_URL_3'),
    ])),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With', 'X-XSRF-TOKEN', 'Accept', 'Origin'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
