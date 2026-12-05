<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Entry point Laravel untuk Vercel (serverless)
|--------------------------------------------------------------------------
| Filesystem Vercel read-only kecuali /tmp, jadi semua path yang ditulis
| Laravel (view cache, config cache, log, dll) dialihkan ke /tmp.
*/

define('LARAVEL_START', microtime(true));

$tmp = '/tmp/storage';

foreach ([
    'app/public',
    'framework/cache/data',
    'framework/sessions',
    'framework/views',
    'bootstrap/cache',
    'logs',
] as $dir) {
    if (! is_dir("$tmp/$dir")) {
        @mkdir("$tmp/$dir", 0755, true);
    }
}

$overrides = [
    'VIEW_COMPILED_PATH'  => "$tmp/framework/views",
    'APP_CONFIG_CACHE'    => "$tmp/bootstrap/cache/config.php",
    'APP_ROUTES_CACHE'    => "$tmp/bootstrap/cache/routes-v7.php",
    'APP_EVENTS_CACHE'    => "$tmp/bootstrap/cache/events.php",
    'APP_SERVICES_CACHE'  => "$tmp/bootstrap/cache/services.php",
    'APP_PACKAGES_CACHE'  => "$tmp/bootstrap/cache/packages.php",
];

foreach ($overrides as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->useStoragePath($tmp);

$app->handleRequest(Request::capture());