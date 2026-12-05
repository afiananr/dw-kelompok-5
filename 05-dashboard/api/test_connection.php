<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: application/json');
}

try {
    require_once __DIR__ . '/config.php';

    $stmt = $pdo->query("
        SELECT COUNT(*) AS total_transaksi
        FROM fact_online_sales
    ");

    $result = $stmt->fetch();

    echo json_encode([
        'status' => 'success',
        'message' => 'Database connected successfully',
        'database' => 'dw_kelompok_5',
        'total_transaksi' => (int) $result['total_transaksi']
    ], JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    if (PHP_SAPI !== 'cli') {
        http_response_code(500);
    }

    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed'
    ], JSON_PRETTY_PRINT);
}
