<?php

/**
 * Laravel front controller for tahfidz2.ponpesashiddiq.or.id
 * Document root points here; app lives in ./app
 */

define('LARAVEL_START', microtime(true));

// Suppress deprecation warnings from vendor (PHP 8.x + older Laravel)
error_reporting(E_ALL & ~E_DEPRECATED);

if (file_exists($maintenance = __DIR__.'/app/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/app/vendor/autoload.php';

$app = require_once __DIR__.'/app/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
