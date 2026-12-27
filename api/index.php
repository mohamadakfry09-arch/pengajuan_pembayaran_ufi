<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

// Gunakan SQLite sementara di /tmp jika DB_HOST belum diisi atau masih menunjuk ke localhost
$dbHost = trim((string) (getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? ($_SERVER['DB_HOST'] ?? ''))));
$useTmpSqlite = ($dbHost === '' || $dbHost === '127.0.0.1' || $dbHost === 'localhost');
$sqliteFile = '/tmp/database.sqlite';

if ($useTmpSqlite) {
    if (!file_exists($sqliteFile)) {
        @touch($sqliteFile);
    }
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE={$sqliteFile}");
    $_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $sqliteFile;
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Arahkan storage_path() ke /tmp/storage agar Laravel dapat menulis cache & view
$app->useStoragePath($tmpStorage);

if ($useTmpSqlite) {
    try {
        // Pastikan koneksi aktif langsung memakai SQLite /tmp
        $console = $app->make(Kernel::class);
        $console->bootstrap();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $sqliteFile,
            'session.driver' => 'cookie',
            'cache.default' => 'array',
        ]);
        DB::purge('sqlite');

        if (!Schema::hasTable('users')) {
            $console->call('migrate', ['--force' => true]);
        }
        if (Schema::hasTable('users') && DB::table('users')->count() === 0) {
            $console->call('db:seed', ['--force' => true]);
        }
    } catch (\Throwable $e) {
        error_log('Vercel SQLite init error: ' . $e->getMessage());
    }
}

$app->handleRequest(Request::capture());
