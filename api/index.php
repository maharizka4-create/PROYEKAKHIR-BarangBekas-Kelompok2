<?php

/*
|--------------------------------------------------------------------------
| Entry point Laravel untuk Vercel (serverless)
|--------------------------------------------------------------------------
| Catatan: JANGAN ada spasi/baris kosong sebelum tag <?php di atas.
| Output apa pun sebelum header dikirim akan membuat Laravel melewatkan
| SEMUA header (Set-Cookie, Location, dll), sehingga login gagal.
*/

// Cegah pesan error/deprecation bocor ke output sebelum header dikirim
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', 'php://stderr');
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

// Tampung output supaya header selalu bisa dikirim
ob_start();

use Illuminate\Http\Request;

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