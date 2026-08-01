<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'cv/download-dark'],
    'allowed_methods' => ['*'],
    'allowed_origins' => array_values(array_filter([
        env('APP_URL', 'http://localhost:8000'),
        env('FRONTEND_URL_1'),
        env('FRONTEND_URL_2', 'http://localhost:3000'),
        env('FRONTEND_URL_3', 'http://localhost:3001'),
    ])),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
