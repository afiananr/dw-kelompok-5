<?php

declare(strict_types=1);

/**
 * Database Configuration
 * AdventureWorks Online Sales Data Warehouse
 *
 * Di server (Docker), nilai dibaca dari environment variable.
 * Di XAMPP lokal, environment variable tidak ada, jadi nilai default dipakai.
 */

$env = static function (string $key, string $default): string {
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
};

$host     = $env('DB_HOST', 'localhost');
$port     = $env('DB_PORT', '3306');
$dbname   = $env('DB_NAME', 'dw_kelompok_5');
$username = $env('DB_USER', 'dw_dashboard_ro');
$password = $env('DB_PASS', '');

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());

    throw new RuntimeException(
        'Database connection failed. Check server configuration.'
    );
}
