<?php
$pageTitle = 'Sales Analysis';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Online Sales</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#0f1b3d;--ink-2:#1e3a8a;--blue:#2f62e8;--blue-soft:#eef3ff;--teal:#14a39a;--bg:#f4f6fa;--surface:#fff;--text:#18233f;--muted:#6b778c;--faint:#97a3b6;--line:#e5e9f1;--r:14px;--r-sm:9px}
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
.top-actions{display:flex;align-items:center;gap:10px}
.back{display:inline-flex;align-items:center;color:var(--ink-2);text-decoration:none;font-size:12px;font-weight:600;background:var(--blue-soft);padding:9px 14px;border-radius:var(--r-sm);transition:background .15s,color .15s;white-space:nowrap}
.back:hover{background:#dde8ff}
.back:focus-visible,.reset:focus-visible{outline:2px solid var(--blue);outline-offset:2px}

/* Surfaces */
.panel,.kpi{background:var(--surface);border:1px solid var(--line);border-radius:var(--r)}
.panel{padding:20px 22px;margin-bottom:14px}
.panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px}
.panel-title{font-weight:700;font-size:14px;letter-spacing:-.2px;margin:0 0 4px}
.panel-desc{font-size:12px;color:var(--muted);line-height:1.5}
.tag{font-size:11px;font-weight:600;color:var(--ink-2);background:var(--blue-soft);border-radius:999px;padding:5px 11px;white-space:nowrap}

/* Filters */
.filter-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px}
.filter-grid{display:grid;grid-template-columns:repeat(7,minmax(100px,1fr));gap:10px}
label{display:block;font-size:11px;font-weight:600;color:var(--muted);margin-bottom:6px}
select{width:100%;height:38px;border:1px solid var(--line);border-radius:var(--r-sm);background:#f9fafc;padding:0 10px;color:var(--text);font:500 12px 'Plus Jakarta Sans',sans-serif;outline:none;cursor:pointer;transition:border-color .15s,box-shadow .15s,background .15s}
select:hover{background:#fff;border-color:#cfd7e6}
select:focus-visible{background:#fff;border-color:var(--blue);box-shadow:0 0 0 3px #dbe6ff}
.reset{border:1px solid var(--line);background:#fff;color:var(--muted);border-radius:var(--r-sm);padding:6px 12px;font:600 11px 'Plus Jakarta Sans';cursor:pointer;white-space:nowrap;transition:all .15s}
.reset:hover{color:var(--ink-2);border-color:#c5d3f5;background:var(--blue-soft)}

/* KPI */
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:14px}
.kpi{padding:18px 20px}
.kpi-label{font-size:12px;color:var(--muted);font-weight:500}
.kpi-value{font-weight:800;font-size:23px;letter-spacing:-.8px;margin:12px 0 6px;font-variant-numeric:tabular-nums}
.kpi-note{font-size:11px;color:var(--faint)}
.kpi.primary{background:linear-gradient(135deg,#1c3a8f 0%,#13265f 100%);border-color:transparent}
.kpi.primary .kpi-label{color:#b9c8f0}.kpi.primary .kpi-value{color:#fff}.kpi.primary .kpi-note{color:#93a8dd}

/* Findings & recommendations */
.finding-grid,.recommend-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.finding,.recommend{border:1px solid var(--line);border-radius:12px;padding:18px;background:#fff;display:flex;flex-direction:column;align-items:flex-start;transition:border-color .15s,background .15s}
.finding:hover,.recommend:hover{border-color:#cdd9f3;background:#fbfcff}
.finding-number{font-size:11px;font-weight:600;color:var(--ink-2);background:var(--blue-soft);border-radius:999px;padding:4px 10px;margin-bottom:14px}
.finding h3,.recommend h3{font-weight:700;font-size:14px;letter-spacing:-.2px;margin:0 0 8px}
.finding p,.recommend p{font-size:12.5px;line-height:1.7;color:#5b677b;margin:0 0 14px;flex:1}
.finding .back{margin:0 6px 6px 0}
.finding .back:last-child{margin-bottom:0}
.recommend-icon{width:28px;height:28px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font-weight:700;font-size:11px;margin-bottom:14px}
.recommend p{margin-bottom:0}

/* Data notes */
.data-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.data-box{border:1px solid var(--line);border-radius:12px;padding:18px}
.data-box h3{font-weight:700;font-size:13px;margin:0 0 10px}
.data-box p{font-size:12px;color:#5b677b;line-height:1.75;margin:0}
.metric-row{display:flex;justify-content:space-between;gap:16px;padding:10px 0;border-bottom:1px solid #eff2f7;font-size:12px}
.metric-row:last-child{border:0}
.metric-row span{color:var(--muted)}
.metric-row strong{text-align:right;font-weight:600}

.notice{display:none;padding:11px 14px;border-radius:var(--r-sm);font-size:12px;margin-bottom:14px}
.notice.info{display:block;background:var(--blue-soft);color:var(--ink-2);border:1px solid #cdd9f3}
.dv{font-weight:700;color:var(--ink)}
.data-box.wide{grid-column:1/-1}
.finding .back{margin-top:2px}
.empty{font-size:12px;color:var(--faint);padding:12px 0;text-align:center}
.footer{text-align:center;color:var(--faint);font-size:11px;padding-top:8px}
.chart-wrap{height:290px;position:relative}
.chart-tip{font-size:11px;color:var(--faint);margin-top:10px}
.dim-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.dim-card .panel-head{margin-bottom:10px;align-items:center}
.dim-card .panel-title{margin:0}
.chart-wrap.sm{height:240px}
.chart-note{font-size:12.5px;line-height:1.7;color:#5b677b;margin:14px 0 0}
.level-select{width:auto;max-width:150px;height:32px;font-size:11px}
.exploration-controls{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:14px}
.tbl-wrap{overflow-x:auto;margin-top:14px}
.tbl{width:100%;border-collapse:collapse;font-size:12px;font-variant-numeric:tabular-nums}
.tbl th,.tbl td{padding:9px 10px;border-bottom:1px solid #eff2f7;text-align:right;white-space:nowrap}
.tbl th:first-child,.tbl td:first-child{text-align:left}
.tbl th{color:var(--muted);font-weight:600}

@media(max-width:1200px){.filter-grid{grid-template-columns:repeat(4,1fr)}.main{padding:24px 22px}}
@media(max-width:850px){.dim-grid,.exploration-controls{grid-template-columns:1fr}.sidebar{width:68px;padding:20px 9px}.brand{padding:0 5px 25px}.brand-name,.brand-sub,.nav-label,.nav a span:not(.nav-icon),.sidebar-foot{display:none}.brand-mark{margin:auto}.nav a{justify-content:center;padding:12px 5px}.main{margin-left:68px;width:calc(100% - 68px)}.kpi-grid{grid-template-columns:repeat(2,1fr)}.finding-grid,.recommend-grid{grid-template-columns:1fr}}
@media(max-width:620px){.main{padding:20px 13px}.topbar{align-items:flex-start}.topbar h1{font-size:20px}.filter-grid{grid-template-columns:repeat(2,1fr)}.data-grid{grid-template-columns:1fr}.kpi-value{font-size:20px}.panel{padding:16px}.chart-wrap{height:240px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>
<div class="app">
<aside class="sidebar">
 <div class="brand"><div class="brand-mark">OS</div><div><div class="brand-name">Online Sales</div><div class="brand-sub">Performance analytics</div></div></div>
 <div class="nav-label">Workspace</div>
 <nav class="nav">
  <a href="index.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg></span><span>Overview</span></a>
  <a class="active" href="analysis.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/></svg></span><span>Sales Analysis</span></a>
  <a href="olap.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 3 3 7.5 12 12l9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg></span><span>OLAP View</span></a>
  <a href="eksplorasi.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="21" y2="21"/></svg></span><span>Eksplorasi</span></a> 
</nav>
 <div class="sidebar-foot">AdventureWorks<br>Online Sales Data Warehouse<br>Dashboard v1.0</div>
</aside>
<main class="main">
<header class="topbar"><div><h1>Sales Analysis</h1><div class="subtitle">Data-driven findings and business recommendations from online sales.</div></div><div class="top-actions"><a class="back" href="index.php">← Back to Overview</a></div></header>

<section class="panel">
 <div class="filter-head"><div><h2 class="panel-title">Analysis Filters</h2><div class="panel-desc">Filter analysis using the same dimensions as the Overview dashboard.</div></div><button class="reset" id="resetFilters" type="button">↺ Reset filters</button></div>
 <div class="filter-grid">
  <div><label for="year">Year</label><select id="year"><option value="">All Years</option><?php for($y=2010;$y<=2015;$y++): ?><option value="<?= $y ?>"><?= $y ?></option><?php endfor; ?></select></div>
  <div><label for="semester">Semester</label><select id="semester"><option value="">All Semesters</option><option value="1">Semester 1</option><option value="2">Semester 2</option></select></div>
  <div><label for="quarter">Quarter</label><select id="quarter"><option value="">All Quarters</option><?php for($q=1;$q<=4;$q++): ?><option value="<?= $q ?>">Q<?= $q ?></option><?php endfor; ?></select></div>
  <div><label for="month">Month</label><select id="month"><option value="">All Months</option><?php foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i=>$m): ?><option value="<?= $i+1 ?>"><?= $m ?></option><?php endforeach; ?></select></div>
  <div><label for="category">Product Category</label><select id="category"><option value="">All Categories</option><option>Bikes</option><option>Components</option><option>Clothing</option><option>Accessories</option></select></div>
  <div><label for="territory">Territory</label><select id="territory"><option value="">All Territories</option><option>Australia</option><option>Canada</option><option>Central</option><option>France</option><option>Germany</option><option>Northeast</option><option>Northwest</option><option>Southeast</option><option>Southwest</option><option>United Kingdom</option></select></div>
  <div><label for="currency">Currency</label><select id="currency"><option value="AUD" selected>AUD</option><option value="CAD">CAD</option><option value="DEM">DEM</option><option value="FRF">FRF</option><option value="GBP">GBP</option><option value="UNK">UNK</option></select></div>
 </div>
</section>
<div id="notice" class="notice" role="status"></div>
<section class="panel" id="olap-analysis-links">
 <div class="panel-head"><div><h2 class="panel-title">OLAP Analysis · Business Questions</h2><div class="panel-desc">Buka query MDX pada Mondrian + JPivot untuk melihat hasil multidimensional. Urutan kartu mengikuti dimensi pada OnlineSales.xml (Time, Product, Customer, Territory, Promotion).</div></div><a class="back" href="olap.php">Open OLAP View →</a></div>
 <div class="finding-grid">
  <article class="finding"><div class="finding-number">Time · BQ1</div><h3>Sales Trend Analysis</h3><p>Analisis Net Sales berdasarkan tahun dan bulan.</p><div><a class="back" href="olap.php?query=bq1_year">Open Year Query →</a> <a class="back" href="olap.php?query=bq1_month">Month →</a></div></article>
  <article class="finding"><div class="finding-number">Product · BQ2</div><h3>Top Products Analysis</h3><p>Analisis Net Sales menurut kategori dan produk.</p><a class="back" href="olap.php?query=bq2">Open OLAP Query →</a></article>
  <article class="finding"><div class="finding-number">Customer · BQ4</div><h3>Customer Analysis</h3><p>Analisis Net Sales menurut tipe dan pelanggan.</p><a class="back" href="olap.php?query=bq4">Open OLAP Query →</a></article>
  <article class="finding"><div class="finding-number">Territory · BQ3</div><h3>Territory Sales Analysis</h3><p>Perbandingan Net Sales menurut grup dan wilayah.</p><a class="back" href="olap.php?query=bq3">Open OLAP Query →</a></article>
  <article class="finding"><div class="finding-number">Promotion · BQ5</div><h3>Promotion Analysis</h3><p>Analisis Net Sales berdasarkan tipe dan kategori promosi.</p><a class="back" href="olap.php?query=bq5">Open OLAP Query →</a></article>
 </div>
</section>

<section class="kpi-grid">
 <article class="kpi primary"><div class="kpi-label">Total Net Sales</div><div class="kpi-value" id="salesValue">—</div><div class="kpi-note" id="salesNote">Selected currency</div></article>
 <article class="kpi"><div class="kpi-label">Total Transactions</div><div class="kpi-value" id="transactionValue">—</div><div class="kpi-note">Distinct online orders</div></article>
 <article class="kpi"><div class="kpi-label">Average Order Value</div><div class="kpi-value" id="aovValue">—</div><div class="kpi-note">Net sales / transactions</div></article>
 <article class="kpi"><div class="kpi-label">Average Discount</div><div class="kpi-value" id="discountValue">—</div><div class="kpi-note">Weighted discount percentage</div></article>
</section>

<section class="panel">
 <div class="panel-head">
  <div><h2 class="panel-title">Time · Monthly Sales Trend (Cross-filter)</h2><div class="panel-desc">Click a month on the chart to filter the KPI, key findings, and business recommendations below.</div></div>
  <span class="tag" id="chartFilterState">Click a data point</span>
 </div>
 <div class="chart-wrap"><canvas id="analysisTrendChart"></canvas><div id="trendEmpty" class="empty" style="display:none">No monthly transaction data for the selected filters.</div></div>
 <div class="chart-tip">Tip: click a bar to filter by that month. Use Reset filters to return to the full period.</div>
 <p class="chart-note" id="n-time">Loading analysis…</p>
</section>

<section class="panel" id="dimension-charts">
 <div class="panel-head"><div><h2 class="panel-title">Dimension Analysis</h2><div class="panel-desc">One chart per schema dimension, each followed by a reading of what it shows. Change the level to move along the hierarchy.</div></div><span class="tag">Product · Customer · Territory · Promotion · Currency</span></div>
 <div class="dim-grid" id="dimGrid"></div>
</section>

<section class="panel">
 <div class="panel-head"><div><h2 class="panel-title">Key Findings</h2><div class="panel-desc">Observations generated from the currently selected data, ordered by schema dimension.</div></div><span class="tag">Dynamic insights</span></div>
 <div class="finding-grid">
  <article class="finding"><div class="finding-number">Finding 1 · Time</div><h3 id="findingTitle1">Sales trend and order activity</h3><p id="findingText1">Loading analysis…</p></article>
  <article class="finding"><div class="finding-number">Finding 2 · Product</div><h3 id="findingTitle2">Leading product</h3><p id="findingText2">Loading analysis…</p></article>
  <article class="finding"><div class="finding-number">Finding 3 · Promotion</div><h3 id="findingTitle3">Promotion record mix</h3><p id="findingText3">Loading analysis…</p></article>
 </div>
</section>

<section class="panel">
 <div class="panel-head"><div><h2 class="panel-title">Business Recommendations</h2><div class="panel-desc">Suggested actions based on the observed results, not causal claims.</div></div><span class="tag">Action points</span></div>
 <div class="recommend-grid">
  <article class="recommend"><div class="recommend-icon">1</div><h3 id="recommendTitle1">Monitor sales trend</h3><p id="recommendText1">Loading recommendation…</p></article>
  <article class="recommend"><div class="recommend-icon">2</div><h3 id="recommendTitle2">Review product portfolio</h3><p id="recommendText2">Loading recommendation…</p></article>
  <article class="recommend"><div class="recommend-icon">3</div><h3 id="recommendTitle3">Evaluate promotion data</h3><p id="recommendText3">Loading recommendation…</p></article>
 </div>
</section>

<section class="panel" id="data-explorer">
 <div class="panel-head"><div><h2 class="panel-title">Data Explorer</h2><div class="panel-desc">Penjelajah data: pilih dimensi, level hierarki, dan ukuran. Filter di atas ikut berlaku.</div></div><a class="back" id="exploreLink" href="eksplorasi.php">Open Eksplorasi →</a></div>
 <div class="exploration-controls"><div><label for="xDim">Dimension</label><select id="xDim"></select></div><div><label for="xLevel">Level</label><select id="xLevel"></select></div><div><label for="xMeasure">Measure</label><select id="xMeasure"></select></div></div>
 <div class="chart-wrap"><canvas id="xChart"></canvas></div>
 <p class="chart-note" id="xNote">Loading analysis…</p>
 <div class="tbl-wrap"><table class="tbl" id="xTable"></table></div>
</section>

<section class="panel">
 <div class="panel-head"><div><h2 class="panel-title">Data Notes</h2><div class="panel-desc">Context and limitations for interpreting the analysis.</div></div></div>
 <div class="data-grid">
  <div class="data-box"><h3>Selected Data Scope</h3><div class="metric-row"><span>Currency</span><strong id="noteCurrency">AUD</strong></div><div class="metric-row"><span>Transaction period</span><strong id="notePeriod">—</strong></div><div class="metric-row"><span>Months with transactions</span><strong id="noteMonths">—</strong></div><div class="metric-row"><span>Selected filters</span><strong id="noteFilters">—</strong></div></div>
  <div class="data-box"><h3>Interpretation Notes</h3><p>Net Sales is displayed only when one currency is selected; amounts from different currencies must not be added without a valid conversion rate. Average Discount is calculated as total discount amount divided by gross sales. Average Order Value is Net Sales divided by distinct transactions, so it differs from the schema's Average Selling Price, which divides Net Sales by units sold. Filters on this page cover Time, Product Category, Territory and Currency; Customer and Promotion are shown as recorded groupings in the Dimension Analysis charts and the Data Explorer. Currency is compared by counts only, because amounts in different currencies are not added. Each chart lists at most the leading groups by the chosen measure, so shares refer to the groups shown. Promotion groupings describe recorded transaction attributes and should not be interpreted as proof that a promotion caused higher or lower sales. The monthly trend includes months with transaction records in the selected scope.</p></div>
  <div class="data-box wide"><h3>Schema Coverage (OnlineSales.xml)</h3>
   <div class="metric-row"><span>Time</span><strong>Year → Semester → Quarter → Month → Date</strong></div>
   <div class="metric-row"><span>Product</span><strong>Category → Subcategory → Product Model → Product</strong></div>
   <div class="metric-row"><span>Customer</span><strong>Customer Type → Customer</strong></div>
   <div class="metric-row"><span>Territory</span><strong>Territory Group → Country/Region → Territory</strong></div>
   <div class="metric-row"><span>Promotion</span><strong>Offer Type → Category → Promotion</strong></div>
   <div class="metric-row"><span>Currency</span><strong>Currency</strong></div>
   <div class="metric-row"><span>Measures</span><strong>Gross Sales, Discount Amount, Net Sales, Total Quantity, Transaction Count</strong></div>
   <div class="metric-row"><span>Calculated members</span><strong>Average Discount, Average Selling Price</strong></div>
  </div>
 </div>
</section>
<div class="footer">Online Sales Performance · AdventureWorks Data Warehouse · Sales Analysis</div>
</main></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
 const API_URL='api/dashboard.php';
 const ids=['year','semester','quarter','month','category','territory','currency'];
 let trendChart=null;
 let latestTrend=[];
 let chartClickInProgress=false;
 const monthNames=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

 // Chart.js global look (same as Overview)
 Chart.defaults.font.family="'Plus Jakarta Sans', system-ui, sans-serif";
 Chart.defaults.color='#6b778c';
 Chart.defaults.borderColor='#edf0f6';
 Object.assign(Chart.defaults.plugins.tooltip,{backgroundColor:'#0f1b3d',padding:12,cornerRadius:8,titleFont:{size:11,weight:'600'},bodyFont:{size:11},footerFont:{size:10,weight:'400'},boxPadding:4});
 const BAR={base:'#c9d7fb',active:'#2f62e8'};

 const fmtNum=v=>new Intl.NumberFormat('id-ID',{maximumFractionDigits:0}).format(Number(v||0));
 const fmtMoney=(v,c)=>new Intl.NumberFormat('en-US',{style:'currency',currency:c||'AUD',maximumFractionDigits:2}).format(Number(v||0));
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
 const el=id=>document.getElementById(id);
 const filters=()=>Object.fromEntries(ids.map(id=>[id,el(id).value]));
 function setText(id,text){el(id).textContent=text}
 function notice(msg){el('notice').textContent=msg;el('notice').className='notice info'}
 const dv=(raw,text)=>`<strong class="dv" data-v="${esc(raw)}">${esc(text)}</strong>`;
 function setHtml(id,html){el(id).innerHTML=html}
 function setKpi(id,raw,text){const n=el(id);n.textContent=text;n.setAttribute('data-v',raw===null||raw===undefined?'':String(raw))}
 const monthLabel=r=>`${r.month_name||monthNames[Number(r.month)-1]} ${r.year}`;
 const DIMS={time:{label:'Time',levels:{year:'Year',semester:'Semester',quarter:'Quarter',month:'Month',date:'Date'}},product:{label:'Product',levels:{category:'Category',subcategory:'Subcategory',model:'Product Model',product:'Product'}},customer:{label:'Customer',levels:{type:'Customer Type',customer:'Customer'}},territory:{label:'Territory',levels:{group:'Territory Group',country:'Country/Region',territory:'Territory'}},promotion:{label:'Promotion',levels:{offer:'Offer Type',category:'Promotion Category',promotion:'Promotion'}},currency:{label:'Currency',levels:{currency:'Currency'}}};
 const MEAS={net:'Net Sales',gross:'Gross Sales',discount:'Discount Amount',qty:'Total Quantity',tx:'Transaction Count'};
 const CARDS=[['product','category'],['customer','type'],['territory','territory'],['promotion','offer'],['currency','currency']];
 const dimCharts={};let dimToken=0;
 const COUNT=['qty','tx'];
 const effM=(d,m)=>d==='currency'&&!COUNT.includes(m)?'tx':m;
 const fmtVal=(m,v,c)=>COUNT.includes(m)?fmtNum(v):fmtMoney(v,c);
 const opts=o=>Object.entries(o).map(([k,v])=>`<option value="${k}">${esc(v)}</option>`).join('');
 function updateExplorer(){const p=new URLSearchParams();Object.entries(filters()).forEach(([k,v])=>{if(v!=='')p.set(k,v)});p.set('dimension',el('xDim').value||'time');el('exploreLink').href='eksplorasi.php?'+p.toString()}
 function auditNarrative(ids){const bad=[];(ids||['findingText1','findingText2','findingText3','recommendText1','recommendText2','recommendText3','n-time']).forEach(id=>{const n=el(id);if(!n)return;const c=n.cloneNode(true);c.querySelectorAll('[data-v]').forEach(x=>x.remove());if(/\d/.test(c.textContent))bad.push(id)});if(bad.length)console.warn('Narrative numbers outside data-v:',bad)}
 async function getDim(dim,level,measure,limit){
  const p=new URLSearchParams(filters());[...p.keys()].forEach(k=>{if(p.get(k)==='')p.delete(k)});
  if(dim==='currency')p.delete('currency');
  p.set('dimension',dim);p.set('level',level);p.set('measure',measure);p.set('limit',limit);
  const res=await fetch('api/exploration.php?'+p.toString(),{headers:{Accept:'application/json'}});
  const d=await res.json();if(!res.ok||d.status!=='success')throw new Error(d.message||`HTTP ${res.status}`);
  return (d.rows||[]).map(r=>({label:r.label,value:Number(r[measure]||0),raw:r}));
 }
 function drawBars(key,canvasId,rows,m,cur,horizontal){
  if(dimCharts[key]){dimCharts[key].destroy();delete dimCharts[key]}
  const c=el(canvasId);c.style.display=rows.length?'block':'none';if(!rows.length)return;
  const val={beginAtZero:true,border:{display:false},ticks:{font:{size:10},maxTicksLimit:5,callback:v=>new Intl.NumberFormat('en',{notation:'compact'}).format(v)}};
  const cat={grid:{display:false},border:{display:false},ticks:{font:{size:10},autoSkip:true,maxTicksLimit:15}};
  dimCharts[key]=new Chart(c,{type:'bar',data:{labels:rows.map(r=>r.label),datasets:[{data:rows.map(r=>r.value),backgroundColor:BAR.active,borderRadius:6,borderSkipped:false,maxBarThickness:24}]},options:{indexAxis:horizontal?'y':'x',responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{displayColors:false,callbacks:{label:x=>` ${MEAS[m]}: ${fmtVal(m,x.raw,cur)}`}}},scales:horizontal?{x:val,y:cat}:{x:cat,y:val}}});
 }
 function explainRows(rows,m,lvl,cur){
  const tot=rows.reduce((a,r)=>a+r.value,0);
  if(!rows.length||tot<=0)return 'No records are available for this selection.';
  const s=[...rows].sort((a,b)=>b.value-a.value),f=v=>fmtVal(m,v,cur),pc=v=>(v/tot*100).toFixed(1),top=s[0],low=s[s.length-1];
  let t=`${dv(top.label,top.label)} is the largest ${esc(lvl)} group by ${MEAS[m]} at ${dv(top.value,f(top.value))}, which is ${dv(pc(top.value),pc(top.value)+'%')} of the ${dv(s.length,fmtNum(s.length))} groups shown.`;
  if(s.length>=3){const t3=s.slice(0,3).reduce((a,r)=>a+r.value,0);t+=` The top three together account for ${dv(pc(t3),pc(t3)+'%')}.`}
  if(s.length>1)t+=` The smallest shown is ${dv(low.label,low.label)} at ${dv(low.value,f(low.value))}.`;
  return t+' This is a descriptive reading of recorded transactions, not a causal claim.';
 }
 function renderTimeNote(trend,cur){
  if(trend.length<2){setHtml('n-time',trend.length?'Only one month with transactions is in scope, so no trend can be read. Widen the period to compare months.':'No monthly transaction data for the selected filters.');return}
  const a=trend[0],b=trend[trend.length-1],va=Number(a.total_net_sales||0),vb=Number(b.total_net_sales||0),chg=va>0?(vb-va)/va*100:null;
  setHtml('n-time',`Across ${dv(trend.length,fmtNum(trend.length))} months with transactions, Net Sales moves from ${dv(va,fmtMoney(va,cur))} in ${dv(monthLabel(a),monthLabel(a))} to ${dv(vb,fmtMoney(vb,cur))} in ${dv(monthLabel(b),monthLabel(b))}${chg===null?'':`, a change of ${dv(chg.toFixed(1),(chg>0?'+':'')+chg.toFixed(1)+'%')}`}. The bars show monthly totals only; they describe movement and do not explain its cause.`);
  auditNarrative(['n-time']);
 }
 async function loadCard(d){
  const lv=el('lv-'+d).value,m=effM(d,'net'),cur=filters().currency,tk=dimToken;
  setText('t-'+d,DIMS[d].levels[lv]);
  try{const rows=await getDim(d,lv,m,10);if(tk!==dimToken)return;drawBars('c-'+d,'c-'+d,rows,m,cur,true);setHtml('n-'+d,explainRows(rows,m,DIMS[d].levels[lv],cur));auditNarrative(['n-'+d]);}
  catch(e){if(tk!==dimToken)return;drawBars('c-'+d,'c-'+d,[],m,cur,true);setText('n-'+d,'Chart data is not available right now ('+e.message+'). Check api/exploration.php and its database connection.');}
 }
 async function loadExplorer(){
  const d=el('xDim').value,lv=el('xLevel').value,m=effM(d,el('xMeasure').value),cur=filters().currency,tk=dimToken;
  updateExplorer();
  try{const rows=await getDim(d,lv,m,15);if(tk!==dimToken)return;
   drawBars('x','xChart',rows,m,cur,d!=='time');setHtml('xNote',explainRows(rows,m,DIMS[d].levels[lv],cur));auditNarrative(['xNote']);
   const ks=['net','gross','discount','qty','tx'],cell=(k,v)=>d==='currency'&&!COUNT.includes(k)?fmtNum(v):fmtVal(k,v,cur);
   el('xTable').innerHTML=`<thead><tr><th>${esc(DIMS[d].levels[lv])}</th>${ks.map(k=>`<th>${MEAS[k]}</th>`).join('')}</tr></thead><tbody>${rows.map(r=>`<tr><td>${esc(r.label)}</td>${ks.map(k=>`<td>${cell(k,Number(r.raw[k]||0))}</td>`).join('')}</tr>`).join('')}</tbody>`;
  }catch(e){if(tk!==dimToken)return;drawBars('x','xChart',[],m,cur,true);el('xTable').innerHTML='';setText('xNote','Explorer data is not available right now ('+e.message+'). Check api/exploration.php and its database connection.');}
 }
 function loadDims(){dimToken++;CARDS.forEach(([d])=>loadCard(d));loadExplorer()}
 function initDims(){
  el('dimGrid').innerHTML=CARDS.map(([d,l])=>`<article class="data-box dim-card"><div class="panel-head"><h3 class="panel-title">${DIMS[d].label} · ${MEAS[effM(d,'net')]} by <span id="t-${d}">${esc(DIMS[d].levels[l])}</span></h3><select class="level-select" id="lv-${d}" aria-label="${DIMS[d].label} level">${opts(DIMS[d].levels)}</select></div><div class="chart-wrap sm"><canvas id="c-${d}"></canvas></div><p class="chart-note" id="n-${d}">Loading analysis…</p></article>`).join('');
  CARDS.forEach(([d,l])=>{el('lv-'+d).value=l;el('lv-'+d).addEventListener('change',()=>loadCard(d))});
  el('xDim').innerHTML=opts(Object.fromEntries(Object.entries(DIMS).map(([k,v])=>[k,v.label])));
  el('xMeasure').innerHTML=opts(MEAS);
  const fill=()=>{el('xLevel').innerHTML=opts(DIMS[el('xDim').value].levels)};fill();
  el('xDim').addEventListener('change',()=>{fill();loadExplorer()});
  ['xLevel','xMeasure'].forEach(i=>el(i).addEventListener('change',loadExplorer));
 }
 function clearNotice(){el('notice').textContent='';el('notice').className='notice'}
 function selectedLabel(f){const parts=[];if(f.year)parts.push(f.year);if(f.semester)parts.push('Semester '+f.semester);if(f.quarter)parts.push('Q'+f.quarter);if(f.month)parts.push(monthNames[Number(f.month)-1]);if(f.category)parts.push(f.category);if(f.territory)parts.push(f.territory);return parts.length?parts.join(' · '):'All available records'}
 function renderTrendChart(rows,currency){
  latestTrend=Array.isArray(rows)?rows:[];
  const canvas=el('analysisTrendChart'),empty=el('trendEmpty');
  if(!latestTrend.length){
   canvas.style.display='none';empty.style.display='block';
   if(trendChart){trendChart.destroy();trendChart=null;}
   setText('chartFilterState','No data');
   return;
  }
  canvas.style.display='block';empty.style.display='none';
  if(trendChart)trendChart.destroy();
  const labels=latestTrend.map(r=>`${r.month_name||monthNames[Number(r.month)-1]} ${r.year}`);
  trendChart=new Chart(canvas,{
   type:'bar',
   data:{labels,datasets:[{
    label:`Net Sales (${currency})`,
    data:latestTrend.map(r=>Number(r.total_net_sales||0)),
    backgroundColor:latestTrend.map((r,i)=>(
      Number(r.year)===Number(filters().year)&&Number(r.month)===Number(filters().month)
       ? BAR.active : BAR.base
    )),
    hoverBackgroundColor:BAR.active,
    borderRadius:6,
    borderSkipped:false,
    maxBarThickness:28
   }]},
   options:{
    responsive:true,maintainAspectRatio:false,
    interaction:{mode:'index',intersect:false},
    onHover:(event,elements,chart)=>{chart.canvas.style.cursor=elements.length?'pointer':'default';},
    onClick:(event,elements)=>{
     if(!elements.length||chartClickInProgress)return;
     const point=latestTrend[elements[0].index];
     if(!point)return;
     chartClickInProgress=true;
     // Set the exact year and month represented by the clicked bar.
     el('year').value=String(point.year);
     el('semester').value='';
     el('quarter').value='';
     el('month').value=String(point.month);
     setText('chartFilterState',`Filtered: ${point.month_name} ${point.year}`);
     load().finally(()=>{chartClickInProgress=false;});
    },
    plugins:{
     legend:{display:false},
     tooltip:{displayColors:false,callbacks:{label:ctx=>` Net sales: ${fmtMoney(ctx.raw,currency)}`,title:items=>items[0]?.label||'',footer:()=>'Click to filter this month'}}
    },
    scales:{
     x:{grid:{display:false},border:{display:false},ticks:{font:{size:10},maxRotation:0,autoSkip:true,maxTicksLimit:12}},
     y:{beginAtZero:true,border:{display:false},ticks:{font:{size:10},maxTicksLimit:6,callback:v=>new Intl.NumberFormat('en',{notation:'compact'}).format(v)}}
    }
   }
  });
  const f=filters();
  setText('chartFilterState',f.year&&f.month?`Filtered: ${monthNames[Number(f.month)-1]} ${f.year}`:'Click a data point');
 }
 function render(data){
  const f=data.filters||{},k=data.kpi||{},currency=f.currency||filters().currency||'AUD';
  renderTrendChart(data.monthly_trend,currency);
  const sales=k.total_net_sales===null?null:Number(k.total_net_sales||0),tx=Number(k.total_transactions||0),qty=Number(k.total_quantity||0),disc=k.average_discount;
  setKpi('salesValue',sales,sales===null?'—':fmtMoney(sales,currency));setText('salesNote','Currency: '+currency);setKpi('transactionValue',tx,fmtNum(tx));setKpi('aovValue',sales===null||tx===0?null:sales/tx,sales===null||tx===0?'—':fmtMoney(sales/tx,currency));setKpi('discountValue',disc==null?null:Number(disc),disc==null?'—':Number(disc).toLocaleString('id-ID',{maximumFractionDigits:2})+'%');
  const products=data.top_products||[],promos=data.promotion_sales||[],trend=data.monthly_trend||[];
  const top=products[0],topShare=(top&&sales>0)?Number(top.total_net_sales)/sales*100:null;
  const aov=(sales!==null&&tx>0)?sales/tx:null;
  const aovTxt=aov===null?'not available':dv(aov,fmtMoney(aov,currency));
  // Finding 1 · Time
  setText('findingTitle1','Sales trend and order activity');
  if(sales===null){setHtml('findingText1','Select one currency to calculate Net Sales.');}
  else{
   let t=`The selected scope records ${dv(sales,fmtMoney(sales,currency))} in Net Sales across ${dv(tx,fmtNum(tx))} distinct transactions and ${dv(qty,fmtNum(qty))} units. The calculated average order value is ${aovTxt}.`;
   if(trend.length>1){const byS=[...trend].sort((x,y)=>Number(y.total_net_sales||0)-Number(x.total_net_sales||0));const pk=byS[0],lw=byS[byS.length-1];t+=` Monthly Net Sales is highest in ${dv(monthLabel(pk),monthLabel(pk))} at ${dv(pk.total_net_sales,fmtMoney(pk.total_net_sales,currency))} and lowest in ${dv(monthLabel(lw),monthLabel(lw))} at ${dv(lw.total_net_sales,fmtMoney(lw.total_net_sales,currency))}.`;}
   setHtml('findingText1',t);
  }
  // Finding 2 · Product
  setText('findingTitle2','Leading product');
  setHtml('findingText2',top?`${dv(top.product_name,top.product_name)} is the highest-ranked product in the returned ranking, with ${dv(top.total_net_sales,fmtMoney(top.total_net_sales,currency))} Net Sales and ${dv(top.total_quantity,fmtNum(top.total_quantity))} units.${topShare!==null?` This equals approximately ${dv(topShare.toFixed(1),topShare.toFixed(1)+'%')} of total filtered Net Sales.`:''}`:'No product ranking is available for this selection. Select one currency and broaden filters if needed.');
  // Finding 3 · Promotion
  setText('findingTitle3','Promotion record mix');
  if(promos.length){const sorted=[...promos].sort((a,b)=>Number(b.total_net_sales||0)-Number(a.total_net_sales||0));const lead=sorted[0];const promoTotal=promos.reduce((acc,r)=>acc+Number(r.total_net_sales||0),0);const share=promoTotal>0?Number(lead.total_net_sales||0)/promoTotal*100:0;const discountTotal=promos.reduce((acc,r)=>acc+Number(r.total_discount_amount||0),0);setHtml('findingText3',`${dv(lead.offer_type,lead.offer_type)} is the largest recorded promotion grouping at ${dv(lead.total_net_sales,fmtMoney(lead.total_net_sales,currency))} (${dv(share.toFixed(1),share.toFixed(1)+'%')} of the promotion-grouped sales shown). Total recorded discount amount across these groups is ${dv(discountTotal,fmtMoney(discountTotal,currency))}.`);}
  else{setHtml('findingText3','Promotion comparison is unavailable for the current selection. Select one currency to view the recorded promotion groups.');}
  // Recommendations
  setText('recommendTitle1','Monitor sales and order value');
  setHtml('recommendText1',(tx&&sales!==null)?`Use ${dv(sales,fmtMoney(sales,currency))} Net Sales and ${aovTxt} average order value as a baseline. Compare these measures across different periods using the Year, Semester, Quarter, and Month filters.`:'Select one currency and a period with transactions before comparing sales performance.');
  setText('recommendTitle2','Review the leading product');
  setHtml('recommendText2',top?`Review the availability and sales movement of ${dv(top.product_name,top.product_name)}, currently the top-ranked product in this filtered result. Compare its performance with other products before making inventory or merchandising decisions.`:'Broaden the product or time filters to identify products with recorded sales.');
  setText('recommendTitle3','Validate promotion records');
  setHtml('recommendText3',promos.length?'Review the recorded offer types, discount amounts, and promotion status with the sales team. The current summary is descriptive and does not establish that a promotion caused a sales outcome.':'Select one currency to inspect promotion records; avoid drawing conclusions when no promotion data is returned.');
  setText('noteCurrency',currency);
  if(trend.length){const first=trend[0],last=trend[trend.length-1];setText('notePeriod',`${monthNames[Number(first.month)-1]} ${first.year} – ${monthNames[Number(last.month)-1]} ${last.year}`);}else{setText('notePeriod','No transaction months');}
  setText('noteMonths',fmtNum(trend.length));
  setText('noteFilters',selectedLabel({year:f.year,semester:f.semester,quarter:f.quarter,month:f.month,category:f.category==='ALL'?'':f.category,territory:f.territory==='ALL'?'':f.territory}));
  updateExplorer();auditNarrative();renderTimeNote(trend,currency);loadDims();
 }
 let controller=null;
 async function load(){
  clearNotice();if(controller)controller.abort();controller=new AbortController();
  const p=new URLSearchParams();Object.entries(filters()).forEach(([k,v])=>{if(v!=='')p.set(k,v)});
  try{const res=await fetch(`${API_URL}?${p.toString()}`,{headers:{Accept:'application/json'},signal:controller.signal});const data=await res.json();if(!res.ok||data.status!=='success')throw new Error(data.message||`HTTP ${res.status}`);render(data);}
  catch(e){if(e.name!=='AbortError')notice('Unable to load analysis: '+e.message+'. Check that the dashboard API and PHP server are running.');}
 }
 el('year').addEventListener('change',()=>{['semester','quarter','month'].forEach(x=>el(x).value='');load()});
 el('semester').addEventListener('change',()=>{['quarter','month'].forEach(x=>el(x).value='');load()});
 el('quarter').addEventListener('change',()=>{el('month').value='';load()});
 ['month','category','territory','currency'].forEach(x=>el(x).addEventListener('change',load));
 el('resetFilters').addEventListener('click',()=>{ids.forEach(x=>el(x).value=x==='currency'?'AUD':'');load()});
 initDims();updateExplorer();load();
})();
</script>
</body></html>