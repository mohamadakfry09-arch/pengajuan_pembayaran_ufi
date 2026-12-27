<?php

use Illuminate\Contracts\Console\Kernel;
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

// Jika DB_HOST belum diisi di Vercel Environment Variables, gunakan SQLite sementara di /tmp
$dbHost = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? ($_SERVER['DB_HOST'] ?? ''));
$useTmpSqlite = ($dbHost === '' || $dbHost === '127.0.0.1' || $dbHost === 'localhost');
$sqliteFile = '/tmp/database.sqlite';
$needsMigrate = false;

if ($useTmpSqlite) {
    if (!file_exists($sqliteFile) || filesize($sqliteFile) === 0) {
        @touch($sqliteFile);
        $needsMigrate = true;
    } else {
        try {
            $pdo = new PDO('sqlite:' . $sqliteFile);
            $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
            if ($userCount === 0) {
                $needsMigrate = true;
            }
        } catch (Throwable $e) {
            $needsMigrate = true;
        }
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

if ($useTmpSqlite && $needsMigrate) {
    $console = $app->make(Kernel::class);
    $console->call('migrate', ['--force' => true]);
    $console->call('db:seed', ['--force' => true]);
}

$app->handleRequest(Request::capture());
