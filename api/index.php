<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Pastikan direktori storage di /tmp tersedia (filesystem Vercel bersifat read-only)
$tmpStorage = '/tmp/storage';
$tmpStorageDirs = [
    $tmpStorage . '/app/public',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/framework/testing',
    $tmpStorage . '/framework/views',
    $tmpStorage . '/logs',
];

foreach ($tmpStorageDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Arahkan storage_path() ke /tmp/storage agar Laravel dapat menulis cache & view
$app->useStoragePath($tmpStorage);

$app->handleRequest(Request::capture());
