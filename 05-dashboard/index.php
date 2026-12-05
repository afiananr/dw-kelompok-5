<?php
// Online Sales Performance Dashboard
// Simpan file ini sebagai: 05-dashboard/index.php
$pageTitle = 'Online Sales Performance';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root{
            --ink:#0f1b3d; --ink-2:#1e3a8a; --blue:#2f62e8; --blue-soft:#eef3ff; --teal:#14a39a;
            --bg:#f4f6fa; --surface:#fff; --text:#18233f; --muted:#6b778c; --faint:#97a3b6; --line:#e5e9f1;
            --r:14px; --r-sm:9px;
        }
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
        .top-right{display:flex;align-items:center;gap:12px}
        .updated{font-size:11px;color:var(--muted);text-align:right;line-height:1.5}
        .updated strong{color:var(--text);font-weight:600;font-size:12px}
        .avatar{height:38px;width:38px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font-weight:700;font-size:12px}

        /* Surfaces */
        .filter-panel,.panel,.kpi{background:var(--surface);border:1px solid var(--line);border-radius:var(--r)}
        .section-title{font-weight:700;font-size:13px;margin:0}

        /* Filters */
        .filter-panel{padding:14px 16px 16px;margin-bottom:18px}
        .filter-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
        .filter-grid{display:grid;grid-template-columns:repeat(7,minmax(105px,1fr));gap:10px}
        label{display:block;font-size:11px;font-weight:600;color:var(--muted);margin-bottom:6px}
        select{width:100%;height:38px;border:1px solid var(--line);border-radius:var(--r-sm);background:#f9fafc;padding:0 10px;color:var(--text);font:500 12px 'Plus Jakarta Sans',sans-serif;outline:none;cursor:pointer;transition:border-color .15s,box-shadow .15s,background .15s}
        select:hover{background:#fff;border-color:#cfd7e6}
        select:focus-visible{background:#fff;border-color:var(--blue);box-shadow:0 0 0 3px #dbe6ff}
        .reset{border:1px solid var(--line);background:#fff;color:var(--muted);border-radius:var(--r-sm);padding:6px 12px;font:600 11px 'Plus Jakarta Sans';cursor:pointer;transition:all .15s}
        .reset:hover{color:var(--ink-2);border-color:#c5d3f5;background:var(--blue-soft)}
        .reset:focus-visible{outline:2px solid var(--blue);outline-offset:2px}

        .notice{display:none;margin:0 0 16px;padding:11px 14px;border-radius:var(--r-sm);font-size:12px}
        .notice.error{display:block;background:#fff1f1;color:#b42318;border:1px solid #fbd0d0}
        .notice.info{display:block;background:var(--blue-soft);color:var(--ink-2);border:1px solid #cddcff}

        /* KPI */
        .kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
        .kpi{padding:18px 20px;position:relative}
        .kpi-label{font-size:12px;color:var(--muted);font-weight:500}
        .kpi-value{font-weight:800;font-size:24px;letter-spacing:-.8px;margin:12px 0 6px;font-variant-numeric:tabular-nums}
        .kpi-note{font-size:11px;color:var(--faint)}
        .kpi.primary{background:linear-gradient(135deg,#1c3a8f 0%,#13265f 100%);border-color:transparent}
        .kpi.primary .kpi-label{color:#b9c8f0}
        .kpi.primary .kpi-value{color:#fff}
        .kpi.primary .kpi-note{color:#93a8dd}

        /* Panels */
        .content-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-bottom:14px}
        .panel{padding:20px 22px;min-width:0}
        .panel.wide{margin-bottom:14px}
        .panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px}
        .panel-title{font-weight:700;font-size:14px;letter-spacing:-.2px;margin:0 0 4px}
        .panel-desc{font-size:12px;color:var(--muted);line-height:1.5}
        .tag{font-size:11px;font-weight:600;color:var(--ink-2);background:var(--blue-soft);border-radius:999px;padding:5px 11px;white-space:nowrap}
        .chart-wrap{height:270px;position:relative}
        .chart-wrap.short{height:260px}

        /* Tables */
        .table-wrap{overflow-x:auto}
        table{border-collapse:collapse;width:100%;font-size:12px}
        th{text-align:left;color:var(--muted);font-size:11px;font-weight:600;padding:9px 10px;white-space:nowrap;border-bottom:1px solid var(--line)}
        td{padding:12px 10px;border-bottom:1px solid #eff2f7;color:#4a566b;vertical-align:middle}
        tbody tr{transition:background .12s}
        tbody tr:hover{background:#f8faff}
        td:first-child{color:var(--faint);width:34px;font-weight:600;font-variant-numeric:tabular-nums}
        td strong{color:var(--text);font-weight:600}
        td small{color:var(--faint);font-size:11px}
        tr:last-child td{border-bottom:0}
        .num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
        td.num{color:var(--text);font-weight:500}
        td.empty,.empty{color:var(--faint);font-size:12px;text-align:center}
        td.empty{display:table-cell;padding:48px 10px}
        div.empty{height:190px;display:grid;place-items:center}
        .footer{font-size:11px;color:var(--faint);text-align:center;padding:16px 0 0}

        @media(max-width:1200px){.filter-grid{grid-template-columns:repeat(4,1fr)}.main{padding:24px 22px}}
        @media(max-width:850px){.sidebar{width:68px;padding:20px 9px}.brand{padding:0 5px 25px}.brand-name,.brand-sub,.nav-label,.nav a span:not(.nav-icon),.sidebar-foot{display:none}.brand-mark{margin:auto}.nav a{justify-content:center;padding:12px 5px}.main{margin-left:68px;width:calc(100% - 68px)}.kpi-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:620px){.main{padding:20px 13px}.topbar{align-items:flex-start}.topbar h1{font-size:20px}.updated{display:none}.filter-grid{grid-template-columns:repeat(2,1fr)}.content-grid{grid-template-columns:1fr}.kpi-value{font-size:20px}.panel{padding:16px}.chart-wrap{height:230px}}
        @media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">OS</div>
            <div><div class="brand-name">Online Sales</div><div class="brand-sub">Performance analytics</div></div>
        </div>
        <div class="nav-label">Workspace</div>
        <nav class="nav">
            <a class="active" href="#overview"><span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg></span><span>Overview</span></a>
            <a href="analysis.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/></svg></span><span>Sales Analysis</span></a>
            <a href="olap.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 3 3 7.5 12 12l9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg></span><span>OLAP View</span></a>
       <a href="eksplorasi.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="21" y2="21"/></svg></span><span>Eksplorasi</span></a> 
</a>
        </nav>
        <div class="sidebar-foot">AdventureWorks<br>Online Sales Data Warehouse<br>Dashboard v1.0</div>
    </aside>

    <main class="main" id="overview">
        <header class="topbar">
            <div>
                <h1>Online Sales Performance</h1>
                <div class="subtitle">Monitor and analyze online sales performance.</div>
            </div>
            <div class="top-right">
                <div class="updated">Data source<br><strong>AdventureWorks Data Warehouse</strong></div>
                <div class="avatar">DW</div>
            </div>
        </header>

        <section class="filter-panel">
            <div class="filter-head">
                <h2 class="section-title">Global Filters</h2>
                <button class="reset" id="resetFilters" type="button">↺ Reset filters</button>
            </div>
            <div class="filter-grid">
                <div><label for="year">Year</label><select id="year"><option value="">All Years</option><?php for($y=2010;$y<=2015;$y++): ?><option value="<?= $y ?>"><?= $y ?></option><?php endfor; ?></select></div>
                <div><label for="semester">Semester</label><select id="semester"><option value="">All Semesters</option><option value="1">Semester 1</option><option value="2">Semester 2</option></select></div>
                <div><label for="quarter">Quarter</label><select id="quarter"><option value="">All Quarters</option><?php for($q=1;$q<=4;$q++): ?><option value="<?= $q ?>">Q<?= $q ?></option><?php endfor; ?></select></div>
                <div><label for="month">Month</label><select id="month"><option value="">All Months</option><?php foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i=>$m): ?><option value="<?= $i+1 ?>"><?= $m ?></option><?php endforeach; ?></select></div>
                <div><label for="category">Product Category</label><select id="category"><option value="">All Categories</option><option>Bikes</option><option>Components</option><option>Clothing</option><option>Accessories</option></select></div>
                <div><label for="territory">Territory</label><select id="territory"><option value="">All Territories</option><option>Australia</option><option>Canada</option><option>Central</option><option>France</option><option>Germany</option><option>Northeast</option><option>Northwest</option><option>Southeast</option><option>Southwest</option><option>United Kingdom</option></select></div>
                <div><label for="currency">Currency</label><select id="currency"><option value="AUD" selected>AUD</option><option value="CAD">CAD</option><option value="DEM">DEM</option><option value="EUR">EUR</option><option value="FRF">FRF</option><option value="GBP">GBP</option><option value="USD">USD</option><option value="UNK">UNK</option></select></div>
            </div>
        </section>

        <div id="notice" class="notice" role="status"></div>

        <section class="kpi-grid">
            <article class="kpi primary"><div class="kpi-label">Total Net Sales</div><div class="kpi-value" id="kpiSales">—</div><div class="kpi-note" id="kpiCurrency">Currency: AUD</div></article>
            <article class="kpi"><div class="kpi-label">Total Transactions</div><div class="kpi-value" id="kpiTransactions">—</div><div class="kpi-note">Distinct online orders</div></article>
            <article class="kpi"><div class="kpi-label">Total Quantity</div><div class="kpi-value" id="kpiQuantity">—</div><div class="kpi-note">Units sold</div></article>
            <article class="kpi"><div class="kpi-label">Average Discount</div><div class="kpi-value" id="kpiDiscount">—</div><div class="kpi-note">Weighted discount percentage</div></article>
        </section>

        <section class="panel wide" id="sales-trend">
            <div class="panel-head"><div><h2 class="panel-title">Monthly Online Sales Trend</h2><div class="panel-desc">Net sales and transaction volume over time. Click a month to cross-filter the dashboard.</div></div><span class="tag" id="trendFilterState">Click a data point</span></div>
            <div class="chart-wrap"><canvas id="trendChart"></canvas><div class="empty" id="trendEmpty" style="display:none">No monthly trend data for the selected filters.</div></div>
        </section>

        <div class="content-grid">
            <section class="panel" id="products">
                <div class="panel-head"><div><h2 class="panel-title">Top 10 Products by Sales</h2><div class="panel-desc">Products ranked by net sales</div></div><span class="tag">Products</span></div>
                <div class="chart-wrap short"><canvas id="productChart"></canvas><div class="empty" id="productEmpty" style="display:none">Select a currency to view product ranking.</div></div>
            </section>
            <section class="panel" id="territory">
                <div class="panel-head"><div><h2 class="panel-title">Sales Contribution by Territory</h2><div class="panel-desc">Net sales by sales territory</div></div><span class="tag">Territory</span></div>
                <div class="chart-wrap short"><canvas id="territoryChart"></canvas><div class="empty" id="territoryEmpty" style="display:none">Select a currency to view territory sales.</div></div>
            </section>
        </div>

        <div class="content-grid">
            <section class="panel" id="customers">
                <div class="panel-head"><div><h2 class="panel-title">Top 10 Customers</h2><div class="panel-desc">Highest contributing customers</div></div><span class="tag">Customers</span></div>
                <div class="table-wrap"><table><thead><tr><th>#</th><th>Customer</th><th>Type</th><th class="num">Transactions</th><th class="num">Net Sales</th></tr></thead><tbody id="customerRows"><tr><td colspan="5" class="empty">Loading customer data…</td></tr></tbody></table></div>
            </section>
            <section class="panel" id="promotions">
                <div class="panel-head"><div><h2 class="panel-title">Promotion Performance</h2><div class="panel-desc">Sales, transaction count, and discount by promotion type</div></div><span class="tag">Promotions</span></div>
                <div class="table-wrap"><table><thead><tr><th>Offer Type</th><th>Category</th><th class="num">Net Sales</th><th class="num">Transactions</th><th class="num">Discount</th></tr></thead><tbody id="promotionRows"><tr><td colspan="5" class="empty">Loading promotion data…</td></tr></tbody></table></div>
            </section>
        </div>
        <div class="footer">Online Sales Performance Dashboard · AdventureWorks · Data Warehouse</div>
    </main>
</div>

<script>
(() => {
    const API_URL = 'api/dashboard.php';
    const filterIds = ['year','semester','quarter','month','category','territory','currency'];
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    let charts = {};

    // Chart.js global look
    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
    Chart.defaults.color = '#6b778c';
    Chart.defaults.borderColor = '#edf0f6';
    Object.assign(Chart.defaults.plugins.tooltip, {backgroundColor:'#0f1b3d',padding:10,cornerRadius:8,titleFont:{size:11,weight:'600'},bodyFont:{size:11},footerFont:{size:10,weight:'400'},boxPadding:4,usePointStyle:true});

    const COLORS = {blue:'#2f62e8', navy:'#1e3a8a', teal:'#14a39a', soft:'#c9d7fb', softTeal:'#b6e4e0'};
    const compact = v => new Intl.NumberFormat('en',{notation:'compact'}).format(v);
    // Vertical guide line that follows the hovered month
    const crosshair = {
        id:'crosshair',
        beforeDatasetsDraw(chart) {
            const active = chart.tooltip?.getActiveElements?.() || [];
            if (!active.length) return;
            const x = active[0].element.x, {top, bottom} = chart.chartArea, c = chart.ctx;
            c.save();
            c.beginPath(); c.moveTo(x, top); c.lineTo(x, bottom);
            c.lineWidth = 1; c.strokeStyle = 'rgba(47,98,232,.35)'; c.setLineDash([4,4]);
            c.stroke(); c.restore();
        }
    };
    const areaGradient = ctx => {
        const {chart} = ctx, {ctx:c, chartArea:a} = chart;
        if (!a) return 'rgba(47,98,232,.08)';
        const g = c.createLinearGradient(0, a.top, 0, a.bottom);
        g.addColorStop(0, 'rgba(47,98,232,.22)');
        g.addColorStop(1, 'rgba(47,98,232,0)');
        return g;
    };

    const number = value => new Intl.NumberFormat('id-ID', {maximumFractionDigits: 0}).format(Number(value || 0));
    const money = (value, currency) => new Intl.NumberFormat('en-US', {style:'currency', currency:currency || 'AUD', maximumFractionDigits:2}).format(Number(value || 0));
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch]));
    const selectedFilters = () => Object.fromEntries(filterIds.map(id => [id, document.getElementById(id).value]));

    function showNotice(message, type='error') {
        const el = document.getElementById('notice');
        el.textContent = message;
        el.className = 'notice ' + type;
    }
    function clearNotice() {
        const el = document.getElementById('notice');
        el.textContent = ''; el.className = 'notice';
    }
    function setChart(id, config) {
        if (charts[id]) charts[id].destroy();
        const canvas = document.getElementById(id);
        charts[id] = new Chart(canvas, config);
    }
    function toggleEmpty(canvasId, emptyId, hasData) {
        document.getElementById(canvasId).style.display = hasData ? 'block' : 'none';
        document.getElementById(emptyId).style.display = hasData ? 'none' : 'grid';
    }

    function renderTrend(rows, currency) {
        const valid = Array.isArray(rows) ? rows : [];
        toggleEmpty('trendChart','trendEmpty',valid.length > 0);
        if (!valid.length) {
            if(charts.trendChart) charts.trendChart.destroy();
            document.getElementById('trendFilterState').textContent = 'No data';
            return;
        }
        const current = selectedFilters();
        const labels = valid.map(r => `${r.month_name || monthNames[(Number(r.month)||1)-1]} ${r.year}`);
        const activeIndex = valid.findIndex(r => current.year && current.month && Number(r.year) === Number(current.year) && Number(r.month) === Number(current.month));
        document.getElementById('trendFilterState').textContent = activeIndex >= 0 ? `Filtered: ${labels[activeIndex]}` : 'Click a data point';
        const dense = valid.length > 36;
        setChart('trendChart', {
            type:'line',
            plugins:[crosshair],
            data:{labels,datasets:[
                {label:`Net Sales (${currency})`,data:valid.map(r=>Number(r.total_net_sales||0)),borderColor:COLORS.blue,borderWidth:2.2,backgroundColor:areaGradient,fill:true,tension:.35,yAxisID:'y',pointRadius:valid.map((r,i)=>i===activeIndex?6:(dense?0:2)),pointHoverRadius:6,pointHoverBackgroundColor:'#fff',pointHoverBorderColor:COLORS.blue,pointHoverBorderWidth:3,pointBackgroundColor:valid.map((r,i)=>i===activeIndex?'#fff':COLORS.blue),pointBorderColor:COLORS.blue,pointBorderWidth:valid.map((r,i)=>i===activeIndex?3:0)},
                {label:'Transactions',data:valid.map(r=>Number(r.total_transactions||0)),borderColor:COLORS.teal,backgroundColor:COLORS.teal,borderWidth:1.8,borderDash:[5,4],tension:.35,yAxisID:'y1',pointRadius:valid.map((r,i)=>i===activeIndex?5:0),pointHoverRadius:5,pointHoverBackgroundColor:'#fff',pointHoverBorderColor:COLORS.teal,pointHoverBorderWidth:3}
            ]},
            options:{
                responsive:true,maintainAspectRatio:false,
                interaction:{mode:'index',intersect:false},
                onHover:(event,elements,chart)=>{ chart.canvas.style.cursor = elements.length ? 'pointer' : 'default'; },
                onClick:(event,elements)=>{
                    if(!elements.length) return;
                    const selected = valid[elements[0].index];
                    if(!selected) return;
                    // Cross-filter: select the exact year and month represented by the clicked point.
                    document.getElementById('year').value = String(selected.year);
                    document.getElementById('semester').value = '';
                    document.getElementById('quarter').value = '';
                    document.getElementById('month').value = String(selected.month);
                    loadDashboard();
                },
                plugins:{legend:{position:'top',align:'end',labels:{usePointStyle:true,boxWidth:7,boxHeight:7,padding:16,font:{size:11}}},tooltip:{padding:12,callbacks:{title:items=>items[0].label,label:c=>c.datasetIndex===0?` Net sales: ${money(c.raw,currency)}`:` Transactions: ${number(c.raw)}`,footer:()=>'Click to filter this month'}}},
                scales:{
                    x:{ticks:{font:{size:10},maxRotation:0,autoSkip:true,maxTicksLimit:12},grid:{display:false},border:{display:false}},
                    y:{beginAtZero:true,border:{display:false},ticks:{font:{size:10},callback:compact,maxTicksLimit:6}},
                    y1:{beginAtZero:true,position:'right',border:{display:false},grid:{drawOnChartArea:false},ticks:{font:{size:10},maxTicksLimit:6}}
                }
            }
        });
    }
    function barOptions(currency, labelSize) {
        return {indexAxis:'y',responsive:true,maintainAspectRatio:false,layout:{padding:{right:6}},plugins:{legend:{display:false},tooltip:{displayColors:false,callbacks:{label:c=>money(c.raw,currency)}}},scales:{x:{beginAtZero:true,border:{display:false},ticks:{font:{size:10},maxTicksLimit:5,callback:compact}},y:{border:{display:false},ticks:{font:{size:labelSize},callback(v){const l=String(this.getLabelForValue(v));return l.length>24?l.slice(0,23)+'…':l;}},grid:{display:false}}}};
    }
    function renderProducts(rows, currency) {
        const valid = Array.isArray(rows) ? rows : [];
        toggleEmpty('productChart','productEmpty',valid.length > 0);
        if (!valid.length) { if(charts.productChart) charts.productChart.destroy(); return; }
        // Top-ranked product gets the strong color, the rest stay soft
        setChart('productChart',{type:'bar',data:{labels:valid.map(r=>r.product_name),datasets:[{label:`Net Sales (${currency})`,data:valid.map(r=>Number(r.total_net_sales||0)),backgroundColor:valid.map((r,i)=>i===0?COLORS.blue:COLORS.soft),hoverBackgroundColor:COLORS.blue,borderRadius:6,borderSkipped:false,barPercentage:.72,categoryPercentage:.9}]},options:barOptions(currency,10)});
    }
    function renderTerritory(rows, currency) {
        const valid = Array.isArray(rows) ? rows : [];
        toggleEmpty('territoryChart','territoryEmpty',valid.length > 0);
        if (!valid.length) { if(charts.territoryChart) charts.territoryChart.destroy(); return; }
        const max = Math.max(...valid.map(r=>Number(r.total_net_sales||0)));
        setChart('territoryChart',{type:'bar',data:{labels:valid.map(r=>r.territory_name),datasets:[{label:`Net Sales (${currency})`,data:valid.map(r=>Number(r.total_net_sales||0)),backgroundColor:valid.map(r=>Number(r.total_net_sales||0)===max?COLORS.teal:COLORS.softTeal),hoverBackgroundColor:COLORS.teal,borderRadius:6,borderSkipped:false,barPercentage:.72,categoryPercentage:.9}]},options:barOptions(currency,11)});
    }
    function renderCustomers(rows, currency) {
        const tbody = document.getElementById('customerRows');
        if (!Array.isArray(rows) || !rows.length) { tbody.innerHTML='<tr><td colspan="5" class="empty">No customer data available.</td></tr>'; return; }
        tbody.innerHTML = rows.map((r,i)=>`<tr><td>${i+1}</td><td><strong>${escapeHtml(r.customer_name)}</strong>${r.store_name ? `<br><small>${escapeHtml(r.store_name)}</small>` : ''}</td><td>${escapeHtml(r.customer_type)}</td><td class="num">${number(r.total_transactions)}</td><td class="num">${money(r.total_net_sales,currency)}</td></tr>`).join('');
    }
    function renderPromotions(rows, currency) {
        const tbody = document.getElementById('promotionRows');
        if (!Array.isArray(rows) || !rows.length) { tbody.innerHTML='<tr><td colspan="5" class="empty">No promotion data available.</td></tr>'; return; }
        tbody.innerHTML = rows.map(r=>`<tr><td><strong>${escapeHtml(r.offer_type)}</strong><br><small>${escapeHtml(r.promotion_status)}</small></td><td>${escapeHtml(r.category)}</td><td class="num">${money(r.total_net_sales,currency)}</td><td class="num">${number(r.total_transactions)}</td><td class="num">${Number(r.total_discount_amount||0).toLocaleString('id-ID',{maximumFractionDigits:2})}</td></tr>`).join('');
    }
    function render(data) {
        const currency = data.filters?.currency || selectedFilters().currency || 'AUD';
        const kpi = data.kpi || {};
        document.getElementById('kpiSales').textContent = kpi.total_net_sales === null ? '—' : money(kpi.total_net_sales,currency);
        document.getElementById('kpiTransactions').textContent = number(kpi.total_transactions);
        document.getElementById('kpiQuantity').textContent = number(kpi.total_quantity);
        document.getElementById('kpiDiscount').textContent = kpi.average_discount === null ? '—' : `${Number(kpi.average_discount||0).toLocaleString('id-ID',{maximumFractionDigits:2})}%`;
        document.getElementById('kpiCurrency').textContent = `Currency: ${currency}`;
        renderTrend(data.monthly_trend,currency);
        renderProducts(data.top_products,currency);
        renderTerritory(data.territory_sales,currency);
        renderCustomers(data.top_customers,currency);
        renderPromotions(data.promotion_sales,currency);
    }
    let requestController = null;
    async function loadDashboard() {
        clearNotice();
        if (requestController) requestController.abort();
        requestController = new AbortController();
        const params = new URLSearchParams();
        Object.entries(selectedFilters()).forEach(([key,value])=>{ if(value !== '') params.set(key,value); });
        try {
            const response = await fetch(`${API_URL}?${params.toString()}`, {headers:{'Accept':'application/json'},signal:requestController.signal});
            const data = await response.json();
            if (!response.ok || data.status !== 'success') throw new Error(data.message || `Request failed (${response.status})`);
            render(data);
        } catch (error) {
            if (error.name === 'AbortError') return;
            showNotice(`Gagal memuat data dashboard: ${error.message}. Pastikan PHP server aktif dan endpoint API dapat diakses.`);
        }
    }

    // Cascading time filters: changing a higher level resets lower levels.
    document.getElementById('year').addEventListener('change',()=>{['semester','quarter','month'].forEach(id=>document.getElementById(id).value='');loadDashboard();});
    document.getElementById('semester').addEventListener('change',()=>{['quarter','month'].forEach(id=>document.getElementById(id).value='');loadDashboard();});
    document.getElementById('quarter').addEventListener('change',()=>{document.getElementById('month').value='';loadDashboard();});
    ['month','category','territory','currency'].forEach(id=>document.getElementById(id).addEventListener('change',loadDashboard));
    document.getElementById('resetFilters').addEventListener('click',()=>{
        filterIds.forEach(id=>document.getElementById(id).value = id==='currency' ? 'AUD' : '');
        loadDashboard();
    });
    loadDashboard();
})();
</script>
</body>
</html>
