<?php
$pageTitle = 'Eksplorasi Data';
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

/* Surfaces */
.panel,.chart-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:20px 22px;min-width:0}
.panel{margin-bottom:14px}
.panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px}
.panel-title{font-weight:700;font-size:14px;letter-spacing:-.2px;margin:0 0 4px}
.panel-desc{font-size:12px;color:var(--muted);line-height:1.5}
.tag{font-size:11px;font-weight:600;color:var(--ink-2);background:var(--blue-soft);border-radius:999px;padding:5px 11px;white-space:nowrap}

/* Filters */
.filters{display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap}
.field{min-width:170px}
.field label{display:block;font-size:11px;font-weight:600;color:var(--muted);margin-bottom:6px}
.field select{width:100%;height:38px;border:1px solid var(--line);border-radius:var(--r-sm);background:#f9fafc;padding:0 10px;font:500 12px 'Plus Jakarta Sans',sans-serif;color:var(--text);outline:none;cursor:pointer;transition:border-color .15s,box-shadow .15s,background .15s}
.field select:hover{background:#fff;border-color:#cfd7e6}
.field select:focus-visible{background:#fff;border-color:var(--blue);box-shadow:0 0 0 3px #dbe6ff}
.button{border:0;border-radius:var(--r-sm);height:38px;padding:0 16px;background:var(--blue-soft);color:var(--ink-2);font:600 12px 'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:background .15s}
.button:hover{background:#dde8ff}
.button#applyFilters{background:var(--ink-2);color:#fff}
.button#applyFilters:hover{background:var(--ink)}
.button:focus-visible,.sql-toggle:focus-visible{outline:2px solid var(--blue);outline-offset:2px}
.scope-note{font-size:12px;color:var(--muted);line-height:1.6;margin-top:14px;padding-top:12px;border-top:1px solid #eff2f7}

.notice{display:none;border-radius:var(--r-sm);padding:12px 14px;margin-bottom:14px;font-size:12px}
.notice.error{display:block;background:#fff1f1;color:#b42318;border:1px solid #fbd0d0}
.notice.info{display:block;background:var(--blue-soft);color:var(--ink-2);border:1px solid #cddcff}

/* Charts */
.chart-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.chart-card.wide{grid-column:1/-1}
.question{display:inline-flex;align-items:center;font-size:11px;font-weight:600;color:var(--ink-2);background:var(--blue-soft);border-radius:999px;padding:4px 10px;margin-bottom:12px}
.chart-title{font-weight:700;font-size:15px;letter-spacing:-.25px;line-height:1.4;margin:0 0 6px}
.chart-desc{font-size:12px;color:var(--muted);line-height:1.6;min-height:38px}
.chart-wrap{height:275px;position:relative;margin-top:12px}
.chart-wrap.compact{height:245px}
.chart-meta{display:flex;justify-content:space-between;gap:10px;align-items:center;margin-top:14px;padding-top:12px;border-top:1px solid #eff2f7}
.row-count{font-size:11px;color:var(--faint)}
.sql-toggle{background:#fff;border:1px solid var(--line);border-radius:var(--r-sm);padding:7px 12px;color:var(--muted);font:600 11px 'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:all .15s}
.sql-toggle:hover{color:var(--ink-2);border-color:#c5d3f5;background:var(--blue-soft)}
.sql-panel{display:none;margin-top:14px}
.sql-panel.open{display:block}
.sql-panel pre{white-space:pre-wrap;overflow-wrap:anywhere;background:#0f1b3d;color:#d6e2ff;border-radius:10px;padding:16px;font:12px/1.7 ui-monospace,SFMono-Regular,Consolas,monospace;max-height:320px;overflow:auto;margin:10px 0 0}
.sql-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.sql-actions .button{height:32px;padding:0 12px;font-size:11px}
.sql-help{font-size:11px;color:var(--muted);line-height:1.5}
.empty{display:grid;place-items:center;height:100%;font-size:12px;color:var(--faint);text-align:center}
.footer{text-align:center;color:var(--faint);font-size:11px;padding:18px 0 0}

@media(max-width:1100px){.main{padding:24px 22px}.chart-grid{grid-template-columns:1fr}}
@media(max-width:850px){.sidebar{width:68px;padding:20px 9px}.brand{padding:0 5px 25px}.brand-name,.brand-sub,.nav-label,.nav a span:not(.nav-icon),.sidebar-foot{display:none}.brand-mark{margin:auto}.nav a{justify-content:center;padding:12px 5px}.main{margin-left:68px;width:calc(100% - 68px)}}
@media(max-width:620px){.main{padding:20px 13px}.topbar{align-items:flex-start}.topbar h1{font-size:20px}.field{width:100%}.panel,.chart-card{padding:16px}.chart-wrap{height:235px}}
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
  <a href="analysis.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/></svg></span><span>Sales Analysis</span></a>
  <a href="olap.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 3 3 7.5 12 12l9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/></svg></span><span>OLAP View</span></a>
  <a class="active" href="eksplorasi.php"><span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="21" y2="21"/></svg></span><span>Eksplorasi</span></a>
 </nav>
 <div class="sidebar-foot">AdventureWorks<br>Online Sales Data Warehouse<br>Exploratory Analytics</div>
</aside>
<main class="main">
<header class="topbar"><div><h1>Eksplorasi Data</h1><div class="subtitle">Lima sudut pandang tambahan untuk membaca data Online Sales yang sama.</div></div></header>
<section class="panel">
 <div class="panel-head"><div><h2 class="panel-title">Ruang lingkup data</h2><div class="panel-desc">Pilih satu mata uang agar nilai penjualan tidak mencampur nominal dari mata uang berbeda.</div></div><span class="tag">5 pertanyaan · 5 visualisasi</span></div>
 <div class="filters">
  <div class="field"><label for="currency">Currency</label><select id="currency"><option value="AUD">AUD</option></select></div>
  <div class="field"><label for="year">Year</label><select id="year"><option value="">All available years</option></select></div>
  <button class="button" id="applyFilters" type="button">Terapkan filter</button>
  <button class="button" id="resetFilters" type="button">Reset</button>
 </div>
 <div class="scope-note" id="scopeNote">Memuat pilihan filter dan data dari Data Warehouse…</div>
</section>
<div id="notice" class="notice" role="status"></div>
<section class="chart-grid">
 <article class="chart-card"><div class="question">Pertanyaan 1</div><h2 class="chart-title" id="title-quarter">Kuartal mana yang menghasilkan penjualan bersih tertinggi?</h2><div class="chart-desc" id="desc-quarter">Perbandingan Net Sales per tahun dan kuartal.</div><div class="chart-wrap"><canvas id="chart-quarter"></canvas><div class="empty" id="empty-quarter" style="display:none">Tidak ada data untuk filter yang dipilih.</div></div><div class="chart-meta"><span class="row-count" id="count-quarter">—</span><button class="sql-toggle" data-sql="quarter">Lihat SQL yang menghasilkan chart</button></div><div class="sql-panel" id="sql-quarter"><div class="sql-actions"><button class="button copy-sql" data-copy="quarter">Salin SQL</button><span class="sql-help">SQL ekuivalen dengan filter aktif, siap dijalankan di phpMyAdmin.</span></div><pre id="sqltext-quarter">Loading SQL…</pre></div></article>
 <article class="chart-card"><div class="question">Pertanyaan 2</div><h2 class="chart-title" id="title-category">Kategori produk mana yang paling besar kontribusinya?</h2><div class="chart-desc" id="desc-category">Kontribusi kategori terhadap total Net Sales.</div><div class="chart-wrap"><canvas id="chart-category"></canvas><div class="empty" id="empty-category" style="display:none">Tidak ada data untuk filter yang dipilih.</div></div><div class="chart-meta"><span class="row-count" id="count-category">—</span><button class="sql-toggle" data-sql="category">Lihat SQL yang menghasilkan chart</button></div><div class="sql-panel" id="sql-category"><div class="sql-actions"><button class="button copy-sql" data-copy="category">Salin SQL</button><span class="sql-help">Persentase dihitung terhadap total Net Sales pada filter yang sama.</span></div><pre id="sqltext-category">Loading SQL…</pre></div></article>
 <article class="chart-card"><div class="question">Pertanyaan 3</div><h2 class="chart-title" id="title-subcategory">Subkategori apa yang menjadi penggerak penjualan?</h2><div class="chart-desc" id="desc-subcategory">10 subkategori teratas berdasarkan Net Sales.</div><div class="chart-wrap"><canvas id="chart-subcategory"></canvas><div class="empty" id="empty-subcategory" style="display:none">Tidak ada data untuk filter yang dipilih.</div></div><div class="chart-meta"><span class="row-count" id="count-subcategory">—</span><button class="sql-toggle" data-sql="subcategory">Lihat SQL yang menghasilkan chart</button></div><div class="sql-panel" id="sql-subcategory"><div class="sql-actions"><button class="button copy-sql" data-copy="subcategory">Salin SQL</button><span class="sql-help">Peringkat dibatasi 10 subkategori teratas.</span></div><pre id="sqltext-subcategory">Loading SQL…</pre></div></article>
 <article class="chart-card"><div class="question">Pertanyaan 4</div><h2 class="chart-title" id="title-territory">Wilayah mana yang memiliki rata-rata nilai transaksi tertinggi?</h2><div class="chart-desc" id="desc-territory">Average Order Value = Net Sales dibagi jumlah transaksi unik.</div><div class="chart-wrap"><canvas id="chart-territory"></canvas><div class="empty" id="empty-territory" style="display:none">Tidak ada data untuk filter yang dipilih.</div></div><div class="chart-meta"><span class="row-count" id="count-territory">—</span><button class="sql-toggle" data-sql="territory">Lihat SQL yang menghasilkan chart</button></div><div class="sql-panel" id="sql-territory"><div class="sql-actions"><button class="button copy-sql" data-copy="territory">Salin SQL</button><span class="sql-help">AOV memakai COUNT(DISTINCT sales_order_id), bukan jumlah baris detail.</span></div><pre id="sqltext-territory">Loading SQL…</pre></div></article>
 <article class="chart-card wide"><div class="question">Pertanyaan 5</div><h2 class="chart-title" id="title-basket">Seperti apa distribusi ukuran keranjang belanja?</h2><div class="chart-desc" id="desc-basket">Jumlah transaksi berdasarkan total unit pada setiap order.</div><div class="chart-wrap compact"><canvas id="chart-basket"></canvas><div class="empty" id="empty-basket" style="display:none">Tidak ada data untuk filter yang dipilih.</div></div><div class="chart-meta"><span class="row-count" id="count-basket">—</span><button class="sql-toggle" data-sql="basket">Lihat SQL yang menghasilkan chart</button></div><div class="sql-panel" id="sql-basket"><div class="sql-actions"><button class="button copy-sql" data-copy="basket">Salin SQL</button><span class="sql-help">Ukuran keranjang dihitung dari SUM(order_qty) per sales_order_id.</span></div><pre id="sqltext-basket">Loading SQL…</pre></div></article>
</section>
<div class="footer">Online Sales Performance · AdventureWorks Data Warehouse · Eksplorasi</div>
</main>
</div>
<script>
(() => {
 const API='api/exploration.php';
 const keys=['quarter','category','subcategory','territory','basket'];
 const charts={};
 const $=id=>document.getElementById(id);
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
 const money=(v,c)=>new Intl.NumberFormat('en-US',{style:'currency',currency:c||'AUD',maximumFractionDigits:0}).format(Number(v||0));
 const num=v=>new Intl.NumberFormat('id-ID',{maximumFractionDigits:0}).format(Number(v||0));
 const compact=v=>new Intl.NumberFormat('en',{notation:'compact'}).format(v);

 // Chart.js global look (same as the other pages)
 Chart.defaults.font.family="'Plus Jakarta Sans', system-ui, sans-serif";
 Chart.defaults.color='#6b778c';
 Chart.defaults.borderColor='#edf0f6';
 Object.assign(Chart.defaults.plugins.tooltip,{backgroundColor:'#0f1b3d',padding:12,cornerRadius:8,titleFont:{size:11,weight:'600'},bodyFont:{size:11},boxPadding:4});
 const C={blue:'#2f62e8',blueSoft:'#c9d7fb',teal:'#14a39a',tealSoft:'#b6e4e0',navy:'#1e3a8a',navySoft:'#cfd6ea',sand:'#f2b441',sandSoft:'#fbe3b3'};
 // Highest value gets the strong color, the rest stay soft
 const highlight=(values,strong,soft)=>{const max=Math.max(...values);return values.map(v=>v===max?strong:soft);};

 function showError(message){$('notice').textContent=message;$('notice').className='notice error'}
 function clearError(){$('notice').textContent='';$('notice').className='notice'}
 function destroy(key){if(charts[key]){charts[key].destroy();delete charts[key];}}
 function draw(key,type,labels,datasets,options={}){
  destroy(key);
  const canvas=$('chart-'+key);
  if(!labels.length){canvas.style.display='none';$('empty-'+key).style.display='grid';return;}
  canvas.style.display='block';$('empty-'+key).style.display='none';
  const horizontal=options.indexAxis==='y';
  const fmt=options.format||(options.currency?(v=>money(v,options.currency)):num);
  const valueAxis={beginAtZero:true,border:{display:false},ticks:{font:{size:10},maxTicksLimit:6,callback:v=>compact(v)}};
  const catAxis={grid:{display:false},border:{display:false},ticks:{font:{size:10},callback(v){const l=String(this.getLabelForValue(v));return l.length>24?l.slice(0,23)+'…':l;}}};
  const scales=type==='doughnut'?{}:(horizontal?{x:valueAxis,y:catAxis}:{x:catAxis,y:valueAxis});
  charts[key]=new Chart(canvas,{type,data:{labels,datasets},options:{
   responsive:true,maintainAspectRatio:false,indexAxis:options.indexAxis||'x',
   interaction:{mode:'index',intersect:false},
   onHover:(e,els,chart)=>{chart.canvas.style.cursor=els.length?'pointer':'default';},
   cutout:type==='doughnut'?'66%':undefined,
   plugins:{
    legend:{display:type==='doughnut'||datasets.length>1,position:type==='doughnut'?'right':'bottom',labels:{usePointStyle:true,boxWidth:7,boxHeight:7,padding:14,font:{size:11}}},
    tooltip:{displayColors:type==='doughnut',callbacks:{label:ctx=>{const v=typeof ctx.parsed==='number'?ctx.parsed:ctx.parsed[horizontal?'x':'y'];return type==='doughnut'?` ${ctx.label}: ${v.toFixed(1)}%`:` ${ctx.dataset.label||''}: ${fmt(v)}`;}}}
   },
   scales
  }});
 }
 function render(payload){
  clearError();
  const currency=payload.filters.currency;
  const year=payload.filters.year;
  $('scopeNote').textContent=`Sumber: dw_kelompok_5 · Currency: ${currency} · Tahun: ${year||'semua tahun'} · Nilai uang tidak dijumlahkan lintas mata uang.`;
  const currencies=payload.options.currencies||[];
  $('currency').innerHTML=currencies.map(v=>`<option value="${esc(v)}" ${v===currency?'selected':''}>${esc(v)}</option>`).join('');
  const years=payload.options.years||[];
  $('year').innerHTML='<option value="">All available years</option>'+years.map(v=>`<option value="${esc(v)}" ${String(v)===String(year)?'selected':''}>${esc(v)}</option>`).join('');
  const q=payload.charts;
  keys.forEach(k=>{
   $('title-'+k).textContent=q[k].title;
   $('desc-'+k).textContent=q[k].description;
   $('sqltext-'+k).textContent=q[k].sql;
   $('count-'+k).textContent=`${q[k].rows.length} kelompok data`;
  });
  const qr=q.quarter.rows,qv=qr.map(r=>Number(r.net_sales));
  draw('quarter','bar',qr.map(r=>`${r.year} · Q${r.quarter}`),[{label:'Net Sales',data:qv,backgroundColor:highlight(qv,C.blue,C.blueSoft),hoverBackgroundColor:C.blue,borderRadius:6,borderSkipped:false,maxBarThickness:36}],{currency});
  const cr=q.category.rows;
  draw('category','doughnut',cr.map(r=>r.category||'Not Assigned'),[{label:'Kontribusi (%)',data:cr.map(r=>Number(r.contribution_pct)),backgroundColor:[C.blue,C.teal,C.sand,'#7c6cf0','#94a3b8','#e879a8'],borderColor:'#fff',borderWidth:3,hoverOffset:4}],{});
  const sr=q.subcategory.rows,sv=sr.map(r=>Number(r.net_sales));
  draw('subcategory','bar',sr.map(r=>r.subcategory||'Not Assigned'),[{label:'Net Sales',data:sv,backgroundColor:highlight(sv,C.teal,C.tealSoft),hoverBackgroundColor:C.teal,borderRadius:6,borderSkipped:false,barPercentage:.72,categoryPercentage:.9}],{indexAxis:'y',currency});
  const tr=q.territory.rows,tv=tr.map(r=>Number(r.average_order_value));
  draw('territory','bar',tr.map(r=>r.territory||'Not Assigned'),[{label:'Average Order Value',data:tv,backgroundColor:highlight(tv,C.navy,C.navySoft),hoverBackgroundColor:C.navy,borderRadius:6,borderSkipped:false,barPercentage:.72,categoryPercentage:.9}],{indexAxis:'y',currency});
  const br=q.basket.rows,bv=br.map(r=>Number(r.transactions));
  draw('basket','bar',br.map(r=>r.basket_size),[{label:'Jumlah Transaksi',data:bv,backgroundColor:highlight(bv,C.sand,C.sandSoft),hoverBackgroundColor:C.sand,borderRadius:6,borderSkipped:false,maxBarThickness:40}],{});
 }
 async function load(){
  clearError();$('scopeNote').textContent='Memuat data dan menjalankan lima query SQL…';
  const params=new URLSearchParams({currency:$('currency').value||'AUD',year:$('year').value||''});
  try{const res=await fetch(`${API}?${params.toString()}`,{headers:{Accept:'application/json'}});const data=await res.json();if(!res.ok||data.status!=='success')throw new Error(data.message||'Gagal memuat data.');render(data);}
  catch(e){showError(e.message);$('scopeNote').textContent='Data belum dapat ditampilkan.';}
 }
 $('applyFilters').addEventListener('click',load);
 $('resetFilters').addEventListener('click',()=>{$('currency').value='AUD';$('year').value='';load();});
 document.querySelectorAll('.sql-toggle').forEach(btn=>btn.addEventListener('click',()=>{$('sql-'+btn.dataset.sql).classList.toggle('open');}));
 document.querySelectorAll('.copy-sql').forEach(btn=>btn.addEventListener('click',async()=>{const text=$('sqltext-'+btn.dataset.copy).textContent;try{await navigator.clipboard.writeText(text);btn.textContent='SQL tersalin';setTimeout(()=>btn.textContent='Salin SQL',1400);}catch(e){btn.textContent='Pilih SQL lalu salin';}}));
 load();
})();
</script>
</body>
</html>