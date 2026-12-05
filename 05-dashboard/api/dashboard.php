<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/config.php';

    /*
     * Membaca dan memvalidasi parameter filter.
     * Semua nilai filter dikirim ke SQL melalui prepared statement.
     */
    $readInt = static function (string $key, ?int $min, ?int $max): ?int {
        if (!isset($_GET[$key]) || $_GET[$key] === '') {
            return null;
        }

        $value = filter_var($_GET[$key], FILTER_VALIDATE_INT);

        if ($value === false || ($min !== null && $value < $min) || ($max !== null && $value > $max)) {
            throw new InvalidArgumentException("Invalid {$key} filter.");
        }

        return $value;
    };

    $readString = static function (string $key): string {
        if (!isset($_GET[$key])) {
            return '';
        }

        if (!is_string($_GET[$key])) {
            throw new InvalidArgumentException("Invalid {$key} filter.");
        }

        return trim($_GET[$key]);
    };

    $year = $readInt('year', 2010, 2015);
    $semester = $readInt('semester', 1, 2);
    $quarter = $readInt('quarter', 1, 4);
    $month = $readInt('month', 1, 12);

    $category = $readString('category');
    $territory = $readString('territory');
    $currency = $readString('currency');

    /*
     * Validasi nilai kategori, wilayah, dan mata uang terhadap dimension.
     * Tidak menggunakan daftar hardcode agar mengikuti isi database.
     */
    $validateDimensionValue = static function (
        PDO $pdo,
        string $sql,
        string $parameter,
        string $value,
        string $filterName
    ): void {
        if ($value === '') {
            return;
        }

        $statement = $pdo->prepare($sql);
        $statement->execute([$parameter => $value]);

        if (!$statement->fetchColumn()) {
            throw new InvalidArgumentException("Invalid {$filterName} filter.");
        }
    };

    $validateDimensionValue(
        $pdo,
        'SELECT 1 FROM dim_product WHERE product_category_name = :value LIMIT 1',
        'value',
        $category,
        'category'
    );

    $validateDimensionValue(
        $pdo,
        'SELECT 1 FROM dim_territory WHERE territory_name = :value LIMIT 1',
        'value',
        $territory,
        'territory'
    );

    $validateDimensionValue(
        $pdo,
        'SELECT 1 FROM dim_currency WHERE currency_code = :value LIMIT 1',
        'value',
        $currency,
        'currency'
    );

    /*
     * WHERE bersama digunakan oleh KPI dan seluruh BQ.
     * Semua tabel dimension di-join agar seluruh global filter konsisten.
     */
    $conditions = [];
    $params = [];

    if ($year !== null) {
        $conditions[] = 'd.tahun = :year';
        $params['year'] = $year;
    }

    if ($semester !== null) {
        $conditions[] = 'd.semester = :semester';
        $params['semester'] = $semester;
    }

    if ($quarter !== null) {
        $conditions[] = 'd.kuartal = :quarter';
        $params['quarter'] = $quarter;
    }

    if ($month !== null) {
        $conditions[] = 'd.bulan = :month';
        $params['month'] = $month;
    }

    if ($category !== '') {
        $conditions[] = 'p.product_category_name = :category';
        $params['category'] = $category;
    }

    if ($territory !== '') {
        $conditions[] = 't.territory_name = :territory';
        $params['territory'] = $territory;
    }

    if ($currency !== '') {
        $conditions[] = 'c.currency_code = :currency';
        $params['currency'] = $currency;
    }

    $where = $conditions
        ? 'WHERE ' . implode(' AND ', $conditions)
        : '';

    $commonFrom = "
        FROM fact_online_sales f
        JOIN dim_tanggal d
            ON f.tanggal_key = d.tanggal_key
        JOIN dim_product p
            ON f.product_key = p.product_key
        JOIN dim_customer cu
            ON f.customer_key = cu.customer_key
        JOIN dim_territory t
            ON f.territory_key = t.territory_key
        JOIN dim_promotion pr
            ON f.promotion_key = pr.promotion_key
        JOIN dim_currency c
            ON f.currency_key = c.currency_key
        $where
    ";

    /*
     * KPI Summary.
     * Net Sales dan Average Discount hanya dihitung jika satu currency dipilih.
     */
    $netSalesExpression = $currency !== ''
        ? 'SUM(f.net_sales)'
        : 'NULL';

    $kpiSql = "
        SELECT
            COUNT(DISTINCT f.sales_order_id) AS total_transactions,
            SUM(f.order_qty) AS total_quantity,
            SUM(f.gross_sales) AS gross_sales,
            SUM(f.discount_amount) AS discount_amount,
            {$netSalesExpression} AS net_sales
        $commonFrom
    ";

    $kpiStmt = $pdo->prepare($kpiSql);
    $kpiStmt->execute($params);
    $kpi = $kpiStmt->fetch();

    $grossSales = (float) ($kpi['gross_sales'] ?? 0);
    $discountAmount = (float) ($kpi['discount_amount'] ?? 0);

    $averageDiscount = ($currency !== '' && $grossSales > 0)
        ? ($discountAmount / $grossSales) * 100
        : null;

    /*
     * BQ1: Monthly Online Sales Trend.
     */
    $trendSql = "
        SELECT
            d.tahun,
            d.bulan,
            d.nama_bulan,
            COUNT(DISTINCT f.sales_order_id) AS total_transactions,
            {$netSalesExpression} AS total_net_sales,
            SUM(f.order_qty) AS total_quantity
        $commonFrom
        GROUP BY d.tahun, d.bulan, d.nama_bulan
        ORDER BY d.tahun, d.bulan
    ";

    $trendStmt = $pdo->prepare($trendSql);
    $trendStmt->execute($params);
    $monthlyTrend = $trendStmt->fetchAll();

    /*
     * BQ2-BQ5 menggunakan Net Sales untuk pemeringkatan/perbandingan.
     * Query hanya dijalankan jika satu mata uang dipilih.
     */
    $topProducts = [];
    $territorySales = [];
    $topCustomers = [];
    $promotionSales = [];

    if ($currency !== '') {
        // BQ2: Top 10 Products by Sales
        $productSql = "
            SELECT
                p.product_name,
                p.product_category_name,
                p.product_subcategory_name,
                SUM(f.net_sales) AS total_net_sales,
                SUM(f.order_qty) AS total_quantity,
                COUNT(DISTINCT f.sales_order_id) AS total_transactions
            $commonFrom
            GROUP BY
                p.product_name,
                p.product_category_name,
                p.product_subcategory_name
            ORDER BY total_net_sales DESC
            LIMIT 10
        ";

        $productStmt = $pdo->prepare($productSql);
        $productStmt->execute($params);
        $topProducts = $productStmt->fetchAll();

        // BQ3: Sales by Territory
        $territorySql = "
            SELECT
                t.territory_name,
                t.country_region_code,
                t.territory_group,
                SUM(f.net_sales) AS total_net_sales,
                SUM(f.order_qty) AS total_quantity,
                COUNT(DISTINCT f.sales_order_id) AS total_transactions
            $commonFrom
            GROUP BY
                t.territory_name,
                t.country_region_code,
                t.territory_group
            ORDER BY total_net_sales DESC
        ";

        $territoryStmt = $pdo->prepare($territorySql);
        $territoryStmt->execute($params);
        $territorySales = $territoryStmt->fetchAll();

        // BQ4: Top 10 Customers by Sales
        $customerSql = "
            SELECT
                cu.customer_name,
                cu.customer_type,
                cu.store_name,
                SUM(f.net_sales) AS total_net_sales,
                SUM(f.order_qty) AS total_quantity,
                COUNT(DISTINCT f.sales_order_id) AS total_transactions
            $commonFrom
            GROUP BY
                cu.customer_name,
                cu.customer_type,
                cu.store_name
            ORDER BY total_net_sales DESC
            LIMIT 10
        ";

        $customerStmt = $pdo->prepare($customerSql);
        $customerStmt->execute($params);
        $topCustomers = $customerStmt->fetchAll();

        // BQ5: Sales by Promotion
        $promotionSql = "
            SELECT
                pr.offer_type,
                pr.category,
                pr.promotion_status,
                SUM(f.net_sales) AS total_net_sales,
                SUM(f.discount_amount) AS total_discount_amount,
                SUM(f.order_qty) AS total_quantity,
                COUNT(DISTINCT f.sales_order_id) AS total_transactions,
                COUNT(*) AS total_detail_rows
            $commonFrom
            GROUP BY
                pr.offer_type,
                pr.category,
                pr.promotion_status
            ORDER BY total_net_sales DESC
        ";

        $promotionStmt = $pdo->prepare($promotionSql);
        $promotionStmt->execute($params);
        $promotionSales = $promotionStmt->fetchAll();
    }

    echo json_encode([
        'status' => 'success',
        'filters' => [
            'year' => $year,
            'semester' => $semester,
            'quarter' => $quarter,
            'month' => $month,
            'category' => $category !== '' ? $category : 'ALL',
            'territory' => $territory !== '' ? $territory : 'ALL',
            'currency' => $currency !== '' ? $currency : 'ALL'
        ],
        'kpi' => [
            'total_net_sales' => $kpi['net_sales'] !== null
                ? (float) $kpi['net_sales']
                : null,
            'total_transactions' => (int) ($kpi['total_transactions'] ?? 0),
            'total_quantity' => (int) ($kpi['total_quantity'] ?? 0),
            'average_discount' => $averageDiscount !== null
                ? round($averageDiscount, 2)
                : null
        ],
        'monthly_trend' => array_map(
            static function ($row) {
                return [
                    'year' => (int) $row['tahun'],
                    'month' => (int) $row['bulan'],
                    'month_name' => $row['nama_bulan'],
                    'total_transactions' => (int) $row['total_transactions'],
                    'total_net_sales' => $row['total_net_sales'] !== null
                        ? (float) $row['total_net_sales']
                        : null,
                    'total_quantity' => (int) $row['total_quantity']
                ];
            },
            $monthlyTrend
        ),
        'top_products' => array_map(
            static function ($row) {
                return [
                    'product_name' => $row['product_name'],
                    'category' => $row['product_category_name'],
                    'subcategory' => $row['product_subcategory_name'],
                    'total_net_sales' => (float) $row['total_net_sales'],
                    'total_quantity' => (int) $row['total_quantity'],
                    'total_transactions' => (int) $row['total_transactions']
                ];
            },
            $topProducts
        ),
        'territory_sales' => array_map(
            static function ($row) {
                return [
                    'territory_name' => $row['territory_name'],
                    'country_region_code' => $row['country_region_code'],
                    'territory_group' => $row['territory_group'],
                    'total_net_sales' => (float) $row['total_net_sales'],
                    'total_quantity' => (int) $row['total_quantity'],
                    'total_transactions' => (int) $row['total_transactions']
                ];
            },
            $territorySales
        ),
        'top_customers' => array_map(
            static function ($row) {
                return [
                    'customer_name' => $row['customer_name'],
                    'customer_type' => $row['customer_type'],
                    'store_name' => $row['store_name'],
                    'total_net_sales' => (float) $row['total_net_sales'],
                    'total_quantity' => (int) $row['total_quantity'],
                    'total_transactions' => (int) $row['total_transactions']
                ];
            },
            $topCustomers
        ),
        'promotion_sales' => array_map(
            static function ($row) {
                return [
                    'offer_type' => $row['offer_type'],
                    'category' => $row['category'],
                    'promotion_status' => $row['promotion_status'],
                    'total_net_sales' => (float) $row['total_net_sales'],
                    'total_discount_amount' => (float) $row['total_discount_amount'],
                    'total_quantity' => (int) $row['total_quantity'],
                    'total_transactions' => (int) $row['total_transactions'],
                    'total_detail_rows' => (int) $row['total_detail_rows']
                ];
            },
            $promotionSales
        )
    ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    error_log('Dashboard API error: ' . $e->getMessage());

    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to retrieve dashboard data.'
    ]);
}
