<?php
declare(strict_types=1);

// Global configuration and DB connection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Adjust for your local DB credentials
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'restaurant_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

date_default_timezone_set(getenv('TZ') ?: 'UTC');

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

function base_url(string $path = ''): string {
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $base = $scriptDir === '' || $scriptDir === '.' ? '' : $scriptDir;
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}
