<?php
declare(strict_types=1);

$queries = [
    'bq1_year' => ['title' => 'BQ1-A · Net Sales & Transactions by Year', 'description' => 'Tren penjualan dan jumlah transaksi per tahun.', 'anchor' => 'bq1'],
    'bq1_month' => ['title' => 'BQ1-B · Net Sales & Transactions by Month', 'description' => 'Tren penjualan dan jumlah transaksi per bulan.', 'anchor' => 'bq1'],
    'bq2' => ['title' => 'BQ2 · Product Sales Analysis', 'description' => 'Performa penjualan dan kuantitas berdasarkan produk.', 'anchor' => 'bq2'],
    'bq3' => ['title' => 'BQ3 · Territory Sales Analysis', 'description' => 'Kontribusi penjualan dan transaksi berdasarkan wilayah.', 'anchor' => 'bq3'],
    'bq4' => ['title' => 'BQ4 · Customer Analysis', 'description' => 'Jumlah transaksi dan penjualan bersih berdasarkan pelanggan.', 'anchor' => 'bq4'],
    'bq5' => ['title' => 'BQ5 · Promotion Analysis', 'description' => 'Penjualan, transaksi, dan average discount berdasarkan promosi.', 'anchor' => 'bq5'],
];
$selected = $_GET['query'] ?? 'bq1_year';
if (!is_string($selected) || !isset($queries[$selected])) {
    $selected = 'bq1_year';
}
$current = $queries[$selected];
$jpivotUrl = '/mondrian/testpage.jsp?query=' . rawurlencode($selected) . '&fresh=1';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OLAP View | Online Sales</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#0f1b3d;--ink-2:#1e3a8a;--blue:#2f62e8;--blue-soft:#eef3ff;--bg:#f4f6fa;--text:#18233f;--muted:#6b778c;--faint:#97a3b6;--line:#e5e9f1;--r:14px;--r-sm:9px}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;background:var(--bg);color:var(--text);font-family:'Plus Jakarta Sans',system-ui,sans-serif;-webkit-font-smoothing:antialiased}
.app{display:flex;min-height:100vh}

/* Sidebar */
.sidebar{width:240px;background:linear-gradient(180deg,#14224f 0%,#0d1636 100%);padding:24px 16px;position:fixed;inset:0 auto 0 0;z-index:10;color:#c7d2ee}
.brand{display:flex;align-items:center;gap:12px;padding:4px 8px 28px}
.brand-mark{width:36px;height:36px;border-radius:10px;background:#fff;color:var(--ink);display:grid;place-items:center;font-weight:800;font-size:14px;letter-spacing:-.3px}
.brand-name{font-weight:700;font-size:15px;color:#fff;letter-spacing:-.2px}
.brand-sub{font-size:11px;color:#8a99c2;margin-top:2px}
.nav-label{font-size:11px;font-weight:600;color:#7685b0;padding:6px 12px 8px}
.nav a{display:flex;align-items:center;gap:11px;text-decoration:none;color:#b4c1e3;padding:10px 12px;border-radius:var(--r-sm);font-size:13px;font-weight:500;margin:2px 0;transition:background .15s,color .15s}
.nav a:hover{background:rgba(255,255,255,.06);color:#fff}
.nav a.active{background:rgba(255,255,255,.11);color:#fff;font-weight:600}
.nav-icon{width:18px;height:18px;display:grid;place-items:center;flex:none}
.nav-icon svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.sidebar-foot{position:absolute;bottom:22px;left:24px;right:24px;color:#7685b0;font-size:11px;line-height:1.6}

/* Layout */
.main{margin-left:240px;width:calc(100% - 240px);padding:28px 36px 40px;max-width:1700px}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:22px}
h1{font-weight:800;font-size:24px;letter-spacing:-.6px;margin:0 0 5px}
.subtitle{font-size:13px;color:var(--muted)}
.back{display:inline-flex;align-items:center;color:var(--ink-2);text-decoration:none;font-size:12px;font-weight:600;background:var(--blue-soft);padding:9px 14px;border-radius:var(--r-sm);transition:background .15s;white-space:nowrap}
.back:hover{background:#dde8ff}
.back:focus-visible,.query-link:focus-visible,.open-new:focus-visible{outline:2px solid var(--blue);outline-offset:2px}

/* Panels */
.panel{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:20px 22px;margin-bottom:14px}
.panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px}
.panel-title{font-weight:700;font-size:14px;letter-spacing:-.2px;margin:0 0 4px}
.panel-desc{font-size:12px;color:var(--muted);line-height:1.5}
.tag{font-size:11px;font-weight:600;color:var(--ink-2);background:var(--blue-soft);border-radius:999px;padding:5px 11px;white-space:nowrap}

/* Query picker */
.query-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.query-link{display:block;padding:14px 16px;border:1px solid var(--line);border-radius:12px;text-decoration:none;color:var(--text);background:#fff;position:relative;transition:border-color .15s,background .15s}
.query-link:hover{border-color:#c5d3f5;background:#fbfcff}
.query-link.active{border-color:var(--blue);background:var(--blue-soft);box-shadow:inset 3px 0 0 var(--blue)}
.query-link strong{display:block;font-weight:700;font-size:13px;letter-spacing:-.1px;margin-bottom:5px}
.query-link.active strong{color:var(--ink-2)}
.query-link span{display:block;font-size:12px;color:var(--muted);line-height:1.55}

/* Viewer */
.toolbar{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px}
.open-new{font-size:12px;color:var(--ink-2);font-weight:600;text-decoration:none;background:var(--blue-soft);padding:8px 13px;border-radius:var(--r-sm);white-space:nowrap;transition:background .15s}
.open-new:hover{background:#dde8ff}
.frame-wrap{height:690px;border:1px solid var(--line);border-radius:12px;overflow:hidden;background:#fff}
.frame-wrap iframe{width:100%;height:100%;border:0;background:#fff}
.hint{font-size:12px;line-height:1.7;color:#5b677b;background:#f8fafd;border:1px solid var(--line);border-radius:var(--r-sm);padding:12px 14px;margin-top:14px}
.hint strong{color:var(--text);font-weight:600}
.hint code{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:11px;background:#eef1f7;padding:2px 6px;border-radius:5px;color:var(--ink-2)}
.footer{text-align:center;color:var(--faint);font-size:11px;padding-top:8px}

@media(max-width:1100px){.query-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.main{padding:24px 22px}}
@media(max-width:850px){.sidebar{width:68px;padding:20px 9px}.brand{padding:0 5px 25px}.brand-name,.brand-sub,.nav-label,.nav a span:not(.nav-icon),.sidebar-foot{display:none}.brand-mark{margin:auto}.nav a{justify-content:center;padding:12px 5px}.main{margin-left:68px;width:calc(100% - 68px)}}
@media(max-width:620px){.main{padding:20px 13px}.topbar{align-items:flex-start;flex-direction:column}.topbar h1{font-size:20px}.query-grid{grid-template-columns:1fr}.frame-wrap{height:620px}.panel{padding:16px}.toolbar{flex-direction:column}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body><div class="app">
<aside class="sidebar"><div class="brand"><div class="brand-mark">OS</div><div><div class="brand-name">Online Sales</div><div class="brand-sub">Performance analytics</div></div></div><div class="nav-label">Workspace</div>
<nav class="nav">
<a href="index.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg></span><span>Overview</span></a>
<a href="analysis.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/></svg></span><span>Sales Analysis</span></a>
<a class="active" href="olap.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 3 3 7.5 12 12l9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg></span><span>OLAP View</span></a>
<a href="eksplorasi.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="21" y2="21"/></svg></span><span>Eksplorasi</span></a> 
</nav><div class="sidebar-foot">AdventureWorks<br>Online Sales Data Warehouse<br>OLAP · Mondrian + JPivot</div></aside>
<main class="main">
<header class="topbar"><div><h1>OLAP View</h1><div class="subtitle">Multidimensional analysis · Mondrian + JPivot · Online Sales Cube</div></div><a class="back" href="analysis.php#olap-analysis-links">← Back to Analysis</a></header>
<section class="panel"><div class="panel-head"><div><h2 class="panel-title">Select Business Question</h2><div class="panel-desc">Setiap bagian Analysis terhubung ke query MDX yang sesuai.</div></div><span class="tag">6 MDX queries · BQ1–BQ5</span></div>
<div class="query-grid">
<?php foreach ($queries as $key => $item): ?>
<a class="query-link <?= $selected === $key ? 'active' : '' ?>" href="olap.php?query=<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"<?= $selected === $key ? ' aria-current="page"' : '' ?>>
<strong><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></span></a>
<?php endforeach; ?>
</div></section>
<section class="panel"><div class="toolbar"><div><h2 class="panel-title"><?= htmlspecialchars($current['title'], ENT_QUOTES, 'UTF-8') ?></h2><div class="panel-desc"><?= htmlspecialchars($current['description'], ENT_QUOTES, 'UTF-8') ?> · Currency: AUD</div></div><a class="open-new" href="<?= htmlspecialchars($jpivotUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Open JPivot in new tab ↗</a></div>
<div class="frame-wrap"><iframe src="<?= htmlspecialchars($jpivotUrl, ENT_QUOTES, 'UTF-8') ?>" title="Mondrian JPivot <?= htmlspecialchars($current['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy"></iframe></div>
<div class="hint">Jika JPivot tidak muncul di dalam frame, gunakan <strong>Open JPivot in new tab</strong>. Pastikan Tomcat/Mondrian aktif dan file query JSP sudah disalin ke <code>WEB-INF/queries/</code> pada aplikasi Mondrian.</div>
</section>
<div class="footer">Online Sales Performance · AdventureWorks Data Warehouse · OLAP View</div>
</main></div></body></html>