<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/config.php';

    $currencyRows = $pdo->query('SELECT currency_code FROM dim_currency ORDER BY currency_code')
        ->fetchAll(PDO::FETCH_COLUMN);
    $yearRows = $pdo->query('SELECT DISTINCT tahun FROM dim_tanggal WHERE tahun IS NOT NULL ORDER BY tahun')
        ->fetchAll(PDO::FETCH_COLUMN);

    // Default mata uang: AUD bila ada, jika tidak pakai mata uang pertama yang tersedia.
    $defaultCurrency = in_array('AUD', $currencyRows, true) ? 'AUD' : (string) ($currencyRows[0] ?? '');

    $currency = isset($_GET['currency']) && is_string($_GET['currency']) && trim($_GET['currency']) !== ''
        ? trim($_GET['currency']) : $defaultCurrency;
    $yearRaw = isset($_GET['year']) && is_string($_GET['year']) ? trim($_GET['year']) : '';

    if ($currency === '') {
        throw new InvalidArgumentException('Pilih satu mata uang untuk membaca nilai penjualan.');
    }
    if (!in_array($currency, $currencyRows, true)) {
        throw new InvalidArgumentException('Mata uang tidak ditemukan pada dim_currency.');
    }

    $year = null;
    if ($yearRaw !== '') {
        $validatedYear = filter_var($yearRaw, FILTER_VALIDATE_INT);
        if ($validatedYear === false || $validatedYear < 1900 || $validatedYear > 2100) {
            throw new InvalidArgumentException('Filter tahun tidak valid.');
        }
        $year = (int) $validatedYear;
    }

    // Klausa filter utama (alias c, d) dan untuk subquery total (alias c2, d2).
    $where  = 'WHERE c.currency_code = :currency' . ($year !== null ? ' AND d.tahun = :year' : '');
    $where2 = 'WHERE c2.currency_code = :currency_total' . ($year !== null ? ' AND d2.tahun = :year_total' : '');

    $params = ['currency' => $currency];
    $paramsTotal = ['currency_total' => $currency];
    if ($year !== null) {
        $params['year'] = $year;
        $paramsTotal['year_total'] = $year;
    }

    $basketCase = "CASE
        WHEN order_units = 1 THEN '1 unit'
        WHEN order_units BETWEEN 2 AND 3 THEN '2-3 unit'
        WHEN order_units BETWEEN 4 AND 5 THEN '4-5 unit'
        WHEN order_units BETWEEN 6 AND 10 THEN '6-10 unit'
        ELSE '>10 unit'
    END";
    $basketOrder = "CASE
        WHEN order_units = 1 THEN 1
        WHEN order_units BETWEEN 2 AND 3 THEN 2
        WHEN order_units BETWEEN 4 AND 5 THEN 3
        WHEN order_units BETWEEN 6 AND 10 THEN 4
        ELSE 5
    END";

    // Satu sumber SQL: query yang dieksekusi dan SQL yang ditampilkan berasal dari teks yang sama.
    $queries = [
        'quarter' => [
            'question' => '01',
            'title' => 'Kuartal mana yang menghasilkan penjualan bersih tertinggi?',
            'description' => 'Membaca pola musiman dengan membandingkan Net Sales dan jumlah transaksi per kuartal.',
            'sql' => "SELECT
    d.tahun AS year,
    d.kuartal AS quarter,
    SUM(f.net_sales) AS net_sales,
    COUNT(DISTINCT f.sales_order_id) AS transactions
FROM fact_online_sales f
JOIN dim_tanggal d ON f.tanggal_key = d.tanggal_key
JOIN dim_currency c ON f.currency_key = c.currency_key
{$where}
GROUP BY d.tahun, d.kuartal
ORDER BY d.tahun, d.kuartal",
            'params' => $params,
        ],
        'category' => [
            'question' => '02',
            'title' => 'Kategori produk mana yang paling besar kontribusinya?',
            'description' => 'Membandingkan nilai penjualan dan persentase kontribusi setiap kategori terhadap total pada filter yang sama.',
            'sql' => "SELECT
    p.product_category_name AS category,
    SUM(f.net_sales) AS net_sales,
    ROUND(100 * SUM(f.net_sales) / NULLIF(t.total_net_sales, 0), 2) AS contribution_pct
FROM fact_online_sales f
JOIN dim_tanggal d ON f.tanggal_key = d.tanggal_key
JOIN dim_product p ON f.product_key = p.product_key
JOIN dim_currency c ON f.currency_key = c.currency_key
CROSS JOIN (
    SELECT SUM(f2.net_sales) AS total_net_sales
    FROM fact_online_sales f2
    JOIN dim_tanggal d2 ON f2.tanggal_key = d2.tanggal_key
    JOIN dim_currency c2 ON f2.currency_key = c2.currency_key
    {$where2}
) t
{$where}
GROUP BY p.product_category_name, t.total_net_sales
ORDER BY net_sales DESC",
            'params' => $params + $paramsTotal,
        ],
        'subcategory' => [
            'question' => '03',
            'title' => 'Subkategori apa yang menjadi penggerak penjualan?',
            'description' => 'Menampilkan 10 subkategori teratas berdasarkan Net Sales, disertai kuantitas dan transaksi.',
            'sql' => "SELECT
    p.product_category_name AS category,
    p.product_subcategory_name AS subcategory,
    SUM(f.net_sales) AS net_sales,
    SUM(f.order_qty) AS units,
    COUNT(DISTINCT f.sales_order_id) AS transactions
FROM fact_online_sales f
JOIN dim_tanggal d ON f.tanggal_key = d.tanggal_key
JOIN dim_product p ON f.product_key = p.product_key
JOIN dim_currency c ON f.currency_key = c.currency_key
{$where}
GROUP BY p.product_category_name, p.product_subcategory_name
ORDER BY net_sales DESC
LIMIT 10",
            'params' => $params,
        ],
        'territory' => [
            'question' => '04',
            'title' => 'Wilayah mana yang memiliki rata-rata nilai transaksi tertinggi?',
            'description' => 'Membandingkan Average Order Value (Net Sales ÷ transaksi unik) per wilayah.',
            'sql' => "SELECT
    t.territory_name AS territory,
    SUM(f.net_sales) AS net_sales,
    COUNT(DISTINCT f.sales_order_id) AS transactions,
    ROUND(SUM(f.net_sales) / NULLIF(COUNT(DISTINCT f.sales_order_id), 0), 2) AS average_order_value
FROM fact_online_sales f
JOIN dim_tanggal d ON f.tanggal_key = d.tanggal_key
JOIN dim_territory t ON f.territory_key = t.territory_key
JOIN dim_currency c ON f.currency_key = c.currency_key
{$where}
GROUP BY t.territory_name
ORDER BY average_order_value DESC",
            'params' => $params,
        ],
        'basket' => [
            'question' => '05',
            'title' => 'Seperti apa distribusi ukuran keranjang belanja?',
            'description' => 'Mengelompokkan transaksi berdasarkan total unit produk dalam satu order.',
            'sql' => "SELECT
    {$basketCase} AS basket_size,
    COUNT(*) AS transactions
FROM (
    SELECT f.sales_order_id, SUM(f.order_qty) AS order_units
    FROM fact_online_sales f
    JOIN dim_tanggal d ON f.tanggal_key = d.tanggal_key
    JOIN dim_currency c ON f.currency_key = c.currency_key
    {$where}
    GROUP BY f.sales_order_id
) orders
GROUP BY {$basketCase}
ORDER BY MIN({$basketOrder})",
            'params' => $params,
        ],
    ];

    $charts = [];
    foreach ($queries as $key => $definition) {
        $stmt = $pdo->prepare($definition['sql']);
        $stmt->execute($definition['params']);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // SQL tampilan: placeholder diganti nilai aktual (strtr mengganti kunci terpanjang lebih dulu).
        $replace = [];
        foreach ($definition['params'] as $name => $value) {
            $replace[':' . $name] = is_int($value) ? (string) $value : $pdo->quote((string) $value);
        }

        $charts[$key] = [
            'question' => $definition['question'],
            'title' => $definition['title'],
            'description' => $definition['description'],
            'sql' => strtr($definition['sql'], $replace),
            'rows' => $rows,
        ];
    }

    echo json_encode([
        'status' => 'success',
        'filters' => ['currency' => $currency, 'year' => $year],
        'options' => ['currencies' => $currencyRows, 'years' => $yearRows],
        'charts' => $charts,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Exploration API error: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Data eksplorasi tidak dapat dimuat. Periksa konfigurasi database dan nama kolom pada DW.']);
}