<?php

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$port = $_SERVER['SERVER_PORT'] ?? 8000;

if (in_array($host, ['localhost', '127.0.0.1', '::1'])) {
    $_SERVER['SCRIPT_NAME'] = '/server.php';
    $_SERVER['SCRIPT_FILENAME'] = __FILE__;
    $_SERVER['PHP_SELF'] = '/server.php';
}

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$request = Illuminate\Http\Request::capture();

$response = $app->handle($request);

$response->send();

$app->terminate($request, $response);