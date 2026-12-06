<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

// Endpoint agregat untuk chart Dimension Analysis dan Data Explorer di analysis.php.
// Koneksi ($pdo) memakai config.php yang sama dengan exploration.php.

// dimensi => level => [kolom urut, kolom label]; nama tabel/kolom mengikuti OnlineSales.xml
$dimensions = [
    'time'      => ['year' => ['t.tahun', 't.tahun'], 'semester' => ['t.semester', 't.semester'], 'quarter' => ['t.kuartal', 't.kuartal'], 'month' => ['t.bulan', 't.nama_bulan'], 'date' => ['t.tanggal_key', 't.tanggal']],
    'product'   => ['category' => ['p.product_category_id', 'p.product_category_name'], 'subcategory' => ['p.product_subcategory_id', 'p.product_subcategory_name'], 'model' => ['p.product_model_id', 'p.product_model_name'], 'product' => ['p.product_key', 'p.product_name']],
    'customer'  => ['type' => ['u.customer_type', 'u.customer_type'], 'customer' => ['u.customer_key', 'u.customer_name']],
    'territory' => ['group' => ['r.territory_group', 'r.territory_group'], 'country' => ['r.country_region_code', 'r.country_region_code'], 'territory' => ['r.territory_id', 'r.territory_name']],
    'promotion' => ['offer' => ['m.offer_type', 'm.offer_type'], 'category' => ['m.category', 'm.category'], 'promotion' => ['m.special_offer_id', 'm.description']],
    'currency'  => ['currency' => ['c.currency_code', 'c.currency_name']],
];
$measures = ['net', 'gross', 'discount', 'qty', 'tx'];

try {
    require_once __DIR__ . '/config.php';

    $get = static fn(string $key): string => isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';

    $dimension = $get('dimension');
    $level = $get('level');
    $measure = $get('measure') !== '' ? $get('measure') : 'net';
    if (!isset($dimensions[$dimension][$level]) || !in_array($measure, $measures, true)) {
        throw new InvalidArgumentException('Dimensi, level, atau ukuran tidak valid.');
    }
    [$orderCol, $labelCol] = $dimensions[$dimension][$level];
    $limit = max(1, min(200, (int) ($get('limit') ?: 10)));

    // Mata uang: sama seperti exploration.php (default AUD). Dimensi Currency membandingkan semua mata uang.
    $currencyRows = $pdo->query('SELECT currency_code FROM dim_currency ORDER BY currency_code')
        ->fetchAll(PDO::FETCH_COLUMN);
    $currency = $dimension === 'currency' ? '' : $get('currency');
    if ($dimension !== 'currency' && $currency === '') {
        $currency = in_array('AUD', $currencyRows, true) ? 'AUD' : (string) ($currencyRows[0] ?? '');
    }
    if ($currency !== '' && !in_array($currency, $currencyRows, true)) {
        throw new InvalidArgumentException('Mata uang tidak ditemukan pada dim_currency.');
    }

    $where = '';
    $params = [];
    if ($currency !== '') {
        $where .= ' AND c.currency_code = :currency';
        $params['currency'] = $currency;
    }

    $intFilters = ['year' => ['t.tahun', 1900, 2100], 'semester' => ['t.semester', 1, 2], 'quarter' => ['t.kuartal', 1, 4], 'month' => ['t.bulan', 1, 12]];
    foreach ($intFilters as $name => [$column, $min, $max]) {
        $raw = $get($name);
        if ($raw === '') {
            continue;
        }
        $value = filter_var($raw, FILTER_VALIDATE_INT);
        if ($value === false || $value < $min || $value > $max) {
            throw new InvalidArgumentException("Filter {$name} tidak valid.");
        }
        $where .= " AND {$column} = :{$name}";
        $params[$name] = (int) $value;
    }

    $textFilters = ['category' => 'p.product_category_name', 'territory' => 'r.territory_name'];
    foreach ($textFilters as $name => $column) {
        $raw = $get($name);
        if ($raw === '' || $raw === 'ALL') {
            continue;
        }
        if (mb_strlen($raw) > 100) {
            throw new InvalidArgumentException("Filter {$name} tidak valid.");
        }
        $where .= " AND {$column} = :{$name}";
        $params[$name] = $raw;
    }

    $orderBy = $dimension === 'time' ? "{$orderCol} ASC" : "{$measure} DESC";
    $sql = "SELECT
    COALESCE(CAST({$labelCol} AS CHAR), 'Unknown') AS label,
    SUM(f.net_sales) AS net,
    SUM(f.gross_sales) AS gross,
    SUM(f.discount_amount) AS discount,
    SUM(f.order_qty) AS qty,
    COUNT(DISTINCT f.sales_order_id) AS tx
FROM fact_online_sales f
LEFT JOIN dim_tanggal t ON f.tanggal_key = t.tanggal_key
LEFT JOIN dim_product p ON f.product_key = p.product_key
LEFT JOIN dim_customer u ON f.customer_key = u.customer_key
LEFT JOIN dim_territory r ON f.territory_key = r.territory_key
LEFT JOIN dim_promotion m ON f.promotion_key = m.promotion_key
LEFT JOIN dim_currency c ON f.currency_key = c.currency_key
WHERE 1 = 1{$where}
GROUP BY {$orderCol}, {$labelCol}
ORDER BY {$orderBy}
LIMIT {$limit}";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode([
        'status' => 'success',
        'dimension' => $dimension,
        'level' => $level,
        'measure' => $measure,
        'filters' => ['currency' => $currency],
        'rows' => $stmt->fetchAll(PDO::FETCH_ASSOC),
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Explore API error: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Data analisis dimensi tidak dapat dimuat. Periksa konfigurasi database dan nama kolom pada DW.']);
}