<?php
require_once __DIR__.'/inc/config.php';
require_once __DIR__.'/inc/i18n.php';
require_login();
?><!doctype html>
<html lang="<?=$lang?>" dir="<?=$dir?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=t('dashboard')?> — <?=t('app_title')?></title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap<?= $rtl ? '.rtl' : '' ?>.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

<style>

:root{
  --bs-body-color: #fff;
  --bs-heading-color: #fff;
  --bs-link-color: #fff;
  --bs-link-hover-color: #fff;
  --bs-secondary-color: rgba(255,255,255,.78);
  --bs-tertiary-color: rgba(255,255,255,.62);
}


.text-dark, .link-dark, .nav-link, .dropdown-item, .page-link {
  color: #fff !important;
}


.card, .table, .table th, .table td {
  color: var(--text) !important; 
}


.form-control,
.form-select,
.input-group-text {
  color: #fff !important;
  background: #0a1411;                 
  border-color: var(--line) !important;
}
.form-control::placeholder {
  color: rgba(255,255,255,.55);
}


.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate a {
  color:#fff !important;
}
.dataTables_wrapper .dataTables_filter input{
  color:#fff !important;
  background:#0a1411 !important;
  border:1px solid var(--line) !important;
}

.small, .text-body, .text-reset {
  color:#fff !important;
}


.leaflet-marker-pane i.fa,
.leaflet-marker-pane [class^="fa-"],
.leaflet-marker-pane [class*=" fa-"]{
  color:#000 !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  color: #000 !important;
  background: rgba(255,255,255,0.7) !important;
  border: 1px solid #ccc !important;
}

.leaflet-marker-pane *{
  color:#000 !important;
}
:root{--bg:#0c1512;--panel:#0f1b16;--line:#1b2a24;--text:#e7f0ec;--muted:#9fb0aa;--brand:#137a4d;--brand-2:#18a06b;--ok:#22c55e;--warn:#f59e0b;--danger:#ef4444}
body{background:var(--bg); color:var(--text); font-family: "Tajawal", system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;}
.bg-geo{position:fixed; inset:0; z-index:-2; display:block; pointer-events:none; opacity:.9}
.bg-geo svg{width:100%; height:100%; display:block}
.bg-line{fill:none; stroke:rgba(255,255,255,0.14); stroke-width:1}
.bg-bus{stroke-width:1.5}
.flow{stroke-dasharray:8 12; animation:dashflow 12s linear infinite; filter: drop-shadow(0 0 2px rgba(255,255,255,.15))}
@keyframes dashflow{0%{stroke-dashoffset:0;opacity:.65} 50%{opacity:.95} 100%{stroke-dashoffset:-200;opacity:.65}}
.node{fill:transparent; stroke:rgba(255,255,255,.4); stroke-width:1.2}
.glow{filter: drop-shadow(0 0 6px rgba(255,255,255,.25))}
.navbar{background:linear-gradient(90deg, rgba(19,122,77,.7), rgba(24,160,107,.45), rgba(15,27,22,.9)); border-bottom:1px solid var(--line); backdrop-filter: blur(8px)}
.navbar .navbar-brand{font-weight:700}
.card{background: rgba(15,27,22,.82); border:1px solid var(--line); border-radius:16px; box-shadow:0 8px 28px rgba(0,0,0,.35)}
.section-title{display:flex;align-items:center;gap:10px;margin-bottom:8px}
.section-title i{color:var(--brand-2)}
.badge.ON{background:linear-gradient(135deg,#1f8a58,#1bbf7a)}
.badge.DIM{background:linear-gradient(135deg,#5f6d2f,#9bbf55)}
.badge.OFF{background:linear-gradient(135deg,#5c1f1f,#c24141)}
.mode{font-size:.8rem; color:var(--muted)}
#map{height: 430px; border-radius: 12px; border:1px solid var(--line); overflow:hidden}
.btn-accent{background:linear-gradient(135deg,var(--brand),var(--brand-2)); color:#fff; border:none}
.btn-accent:hover{opacity:.95; color:#fff}
.btn-ghost{background:transparent;border:1px solid var(--line);color:var(--text)}
.kpis .card{transition:.2s transform ease}
.kpis .card:hover{transform:translateY(-2px)}
.kpi-num{font-weight:800;font-size:1.6rem}
.kpi-label{color:var(--muted); font-size:.9rem}
.filter-chips{display:flex;gap:8px;flex-wrap:wrap}
.chip{border:1px solid var(--line); padding:6px 10px; border-radius:999px; font-size:.85rem; color:var(--muted); cursor:pointer; user-select:none}
.chip.active, .chip:hover{background:rgba(34,197,94,.08); color:#cfe7db}
.table{--bs-table-bg: transparent; --bs-table-color: var(--text)}
.dataTables_wrapper .dataTables_filter input{background:#0a1411; border:1px solid var(--line); color:var(--text)}
footer{color:var(--muted)}
.footer-logos{position:fixed; <?= $rtl ? 'right' : 'left' ?>:18px; bottom:18px; display:flex; align-items:center; gap:14px; z-index:5}
.footer-logos .logo{width:80px;height:80px;border-radius:14px;overflow:hidden;border:1px solid var(--line); background:#0a1411; display:grid; place-items:center}
.footer-logos .logo img{max-width:100%; max-height:100%; object-fit:contain}

.footer-logos .logo img{
  filter: brightness(0) invert(1) contrast(100%);
}

.navbar .navbar-brand,
.navbar .nav-text,
.navbar .btn-ghost,
.navbar .btn-ghost i{
  color:#fff !important;
}


.navbar .btn-ghost{
  border-color: rgba(255,255,255,.35);
}
.navbar .btn-ghost:hover{
  background: rgba(255,255,255,.08);
}
</style>
</head>
<body>

<div class="bg-geo" aria-hidden="true">
  <svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice">
    <g class="bg-line" opacity="0.5">
      <g opacity="0.45">
        <line x1="-200" y1="120" x2="1800" y2="120"/><line x1="-200" y1="240" x2="1800" y2="240"/>
        <line x1="-200" y1="360" x2="1800" y2="360"/><line x1="-200" y1="480" x2="1800" y2="480"/>
        <line x1="-200" y1="600" x2="1800" y2="600"/><line x1="-200" y1="720" x2="1800" y2="720"/>
      </g>
      <g opacity="0.35">
        <line x1="140" y1="-200" x2="140" y2="1100"/><line x1="300" y1="-200" x2="300" y2="1100"/>
        <line x1="460" y1="-200" x2="460" y2="1100"/><line x1="620" y1="-200" x2="620" y2="1100"/>
        <line x1="780" y1="-200" x2="780" y2="1100"/><line x1="940" y1="-200" x2="940" y2="1100"/>
        <line x1="1100" y1="-200" x2="1100" y2="1100"/><line x1="1260" y1="-200" x2="1260" y2="1100"/>
        <line x1="1420" y1="-200" x2="1420" y2="1100"/>
      </g>
    </g>
    <path class="bg-line bg-bus flow" d="M -100,780 C 260,760 420,700 740,720 960,735 1180,790 1700,760" />
    <g class="bg-line">
      <path class="flow" d="M 260,760 Q 300,700 360,660 T 460,640" />
      <path class="flow" d="M 580,720 Q 610,670 650,640 T 720,620" />
      <path class="flow" d="M 900,735 Q 940,690 990,660 T 1080,640" />
      <path class="flow" d="M 1180,780 Q 1220,740 1260,710 T 1340,690" />
    </g>
    <g>
      <circle cx="360" cy="660" r="8" class="node glow"/><circle cx="460" cy="640" r="6" class="node"/>
      <circle cx="650" cy="640" r="8" class="node glow"/><circle cx="720" cy="620" r="6" class="node"/>
      <circle cx="990" cy="660" r="8" class="node glow"/><circle cx="1080" cy="640" r="6" class="node"/>
      <circle cx="1260" cy="710" r="8" class="node glow"/><circle cx="1340" cy="690" r="6" class="node"/>
    </g>
  </svg>
</div>

<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <a class="navbar-brand" href="#"><i class="fa-solid fa-lightbulb"></i> <?=t('app_title')?></a>
 <div class="ms-auto d-flex align-items-center gap-2">


  <span class="small nav-text">
    <?= $rtl ? 'مسجّل الدخول' : 'Signed in as' ?>
    <?=$_SESSION['name']?> (<?=$_SESSION['role']?>)
  </span>


  <a class="btn btn-sm btn-ghost" href="?lang=<?=$lang==='ar'?'en':'ar'?>" title="<?=t('lang_toggle')?>">
    <i class="fa-solid fa-language"></i>
  </a>

 
  <a class="btn btn-sm btn-ghost" href="/logout.php" title="<?=t('logout')?>">
    <i class="fa-solid fa-right-from-bracket"></i>
    <span class="d-none d-md-inline"> <?=t('logout')?> </span>
  </a>
</div>
</nav>

<div class="container-fluid py-4">

  <div class="row g-3 kpis mb-1">
    <div class="col-6 col-lg-3">
      <div class="card p-3 h-100" data-aos="fade-up">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="kpi-label"><?=t('kpi_total')?></div>
            <div class="kpi-num" id="kpiTotal">0</div>
          </div>
          <i class="fa-solid fa-city fa-lg text-success"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card p-3 h-100" data-aos="fade-up" data-aos-delay="50">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="kpi-label"><?=t('kpi_on')?></div>
            <div class="kpi-num" id="kpiOn">0</div>
          </div>
          <i class="fa-solid fa-sun fa-lg" style="color:var(--ok)"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card p-3 h-100" data-aos="fade-up" data-aos-delay="100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="kpi-label"><?=t('kpi_dim')?></div>
            <div class="kpi-num" id="kpiDim">0</div>
          </div>
          <i class="fa-solid fa-adjust fa-lg" style="color:var(--warn)"></i>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card p-3 h-100" data-aos="fade-up" data-aos-delay="150">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="kpi-label"><?=t('kpi_off')?></div>
            <div class="kpi-num" id="kpiOff">0</div>
          </div>
          <i class="fa-solid fa-power-off fa-lg" style="color:var(--danger)"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    
    <div class="col-lg-8">
      <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="section-title">
            <i class="fa-solid fa-map-location-dot"></i><h5 class="m-0"><?=t('map_live')?></h5>
          </div>
          <div class="input-group input-group-sm" style="max-width:300px">
            <span class="input-group-text btn-ghost"><i class="fa fa-search"></i></span>
            <input id="q" class="form-control" placeholder="<?=t('search_ph')?>">
          </div>
        </div>

        
        <div class="filter-chips mb-2">
          <span class="chip active" data-filter="ALL"><?=t('filter_all')?></span>
          <span class="chip" data-filter="ON"><?=t('filter_on')?></span>
          <span class="chip" data-filter="DIM"><?=t('filter_dim')?></span>
          <span class="chip" data-filter="OFF"><?=t('filter_off')?></span>
          <span class="chip" data-filter="AUTO"><?=t('filter_auto')?></span>
          <span class="chip" data-filter="MANUAL"><?=t('filter_manual')?></span>
        </div>

        <div id="map"></div>
        <div class="small text-muted mt-2"><?=t('auto_refresh_hint')?></div>
      </div>
    </div>

   
    <div class="col-lg-4">
      <div class="card p-3">
        <div class="section-title"><i class="fa-solid fa-sliders"></i><h5 class="m-0"><?=t('quick_actions')?></h5></div>
        <div class="row g-2">
          <div class="col-6">
            <button class="btn btn-accent w-100" onclick="refreshAll()"><i class="fa fa-rotate"></i> <?=t('refresh')?></button>
          </div>
          <div class="col-6">
            <button class="btn btn-ghost w-100" onclick="showSimulator()"><i class="fa fa-bolt"></i> <?=t('simulator')?></button>
          </div>
        </div>
        <hr>
        <div id="selectedLamp" class="small"></div>
        <form id="controlForm" class="vstack gap-2 mt-2" onsubmit="return setStatus(event)" style="display:none">
          <input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>">
          <input type="hidden" name="lamp_id" id="lamp_id">
          <div class="d-flex gap-2">
            <select id="status" name="status" class="form-select">
              <option>OFF</option><option>DIM</option><option>ON</option>
            </select>
            <input id="brightness" name="brightness" class="form-control" type="number" min="0" max="100" value="0" placeholder="<?=t('ph_brightness')?>">
          </div>
          <div class="d-flex gap-2">
            <select id="mode" name="mode" class="form-select">
              <option>AUTO</option><option>MANUAL</option>
            </select>
            <button class="btn btn-accent flex-grow-1"><?=t('apply')?></button>
          </div>
        </form>
      </div>

      <div class="card p-3 mt-3">
        <div class="section-title"><i class="fa-regular fa-clock"></i><h5 class="m-0"><?=t('recent_events')?></h5></div>
        <div class="table-responsive">
          <table id="eventsTable" class="table table-sm align-middle mb-0">
            <thead><tr><th><?=t('th_id')?></th><th><?=t('th_lamp')?></th><th><?=t('th_type')?></th><th><?=t('th_source')?></th><th><?=t('th_time')?></th></tr></thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

    
    <div class="col-12">
      <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center">
          <div class="section-title"><i class="fa-solid fa-table"></i><h5 class="m-0"><?=t('lamps_grid')?></h5></div>
          <div class="small text-muted"><?=t('tip_ctrl_click')?> <span class="badge bg-secondary"><?=t('tip_ctrl_key')?></span> <?=t('tip_ctrl_tail')?></div>
        </div>
        <div class="table-responsive">
          <table id="lampsTable" class="table table-striped align-middle">
            <thead><tr>
              <th><?=t('col_id')?></th><th><?=t('col_code')?></th><th><?=t('col_name')?></th><th><?=t('col_zone')?></th><th><?=t('col_status')?></th><th><?=t('col_mode')?></th><th><?=t('col_brightness')?></th><th><?=t('col_actions')?></th>
            </tr></thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<footer class="py-4 text-center small">© <?=date('Y')?> <?=t('copyright')?></footer>


<div class="footer-logos">
  <div class="logo"><img src="assets/logo1.png" alt="Logo 1" onerror="this.outerHTML='<span style=&quot;color:var(--muted);font-size:.8rem&quot;>Logo 1</span>';"></div>
  <div class="logo"><img src="assets/logo2.png" alt="Logo 2" onerror="this.outerHTML='<span style=&quot;color:var(--muted);font-size:.8rem&quot;>Logo 2</span>';"></div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();

let map, markers=[], lamps=[], eventsDt, lampsDt;
let currentFilter = 'ALL';


const DT_LANG = <?= json_encode([
  'search'     => t('dt_search'),
  'lengthMenu' => t('dt_length'),
  'info'       => t('dt_info'),
  'emptyTable' => t('dt_empty'),
  'zeroRecords'=> t('dt_zero'),
  'paginate'   => ['previous'=>t('dt_prev'),'next'=>t('dt_next')]
], JSON_UNESCAPED_UNICODE) ?>;



function badge(status){ return `<span class="badge ${status}">${status}</span>`; }
function mkmode(m){ return `<span class="mode">${m}</span>`; }

function applyFilter(list){
  if(currentFilter==='ALL') return list;
  return list.filter(l => l.status===currentFilter || l.mode===currentFilter);
}

function setKpis(list){
  const total = list.length;
  const on = list.filter(l=>l.status==='ON').length;
  const dim = list.filter(l=>l.status==='DIM').length;
  const off = list.filter(l=>l.status==='OFF').length;
  document.getElementById('kpiTotal').textContent = total;
  document.getElementById('kpiOn').textContent = on;
  document.getElementById('kpiDim').textContent = dim;
  document.getElementById('kpiOff').textContent = off;
}

async function fetchLamps(q=''){
  const url = '/api.php?action=list_lamps'+(q?`&q=${encodeURIComponent(q)}`:'');
  const {data} = await axios.get(url);
  if(!data.ok) return;
  lamps = data.lamps;
  setKpis(lamps);
  renderMap();
  renderTable();
}

async function fetchEvents(){
  const {data} = await axios.get('/api.php?action=get_events');
  if(!data.ok) return;
  const tbody = document.querySelector('#eventsTable tbody');
  tbody.innerHTML = '';
  data.events.forEach(e=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${e.id}</td><td>${e.lamp_name}</td><td>${e.event_type_label ?? e.event_type}</td><td>${e.source_label ?? e.source}</td><td>${e.created_at}</td>`;
    tbody.appendChild(tr);
  });
}

function ensureMapInit(){
  if(!map){
    map = L.map('map').setView([27.52,41.69], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);
  }
}

function renderMap(){
  ensureMapInit();
  const list = applyFilter(lamps);
  markers.forEach(m=> map.removeLayer(m));
  markers = [];
  list.forEach(l=>{
    if(l.latitude && l.longitude){
      const bulb = l.status==='ON' ? 'fa-solid fa-lightbulb' :
                   (l.status==='DIM' ? 'fa-regular fa-lightbulb' : 'fa-regular fa-circle');
      const icon = L.divIcon({
        className:'',
        html:`<div style="transform:translate(-50%,-50%);text-align:center">
                <i class="${bulb}" style="font-size:22px"></i>
                <div style="font-size:11px">${l.name}</div>
              </div>`
      });
      const mk = L.marker([l.latitude, l.longitude], {icon}).addTo(map).on('click',()=>selectLamp(l));
      markers.push(mk);
    }
  });
}

function renderTable(){
  const list = applyFilter(lamps);
  const tbody = document.querySelector('#lampsTable tbody');
  tbody.innerHTML = '';
  list.forEach(l=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${l.id}</td>
      <td>${l.lamp_code}</td>
      <td>${l.name}</td>
      <td>${l.zone ?? ''}</td>
      <td>${badge(l.status)}</td>
      <td>${mkmode(l.mode)}</td>
      <td>${l.brightness}%</td>
      <td>
        <button class="btn btn-ghost btn-sm" onclick='selectLamp(${JSON.stringify(l)})'>
          <i class="fa-solid fa-sliders"></i> <?=t('btn_control')?>
        </button>
      </td>`;
    tr.addEventListener('click', (ev)=>{ if(ev.ctrlKey){ selectLamp(l); } });
    tbody.appendChild(tr);
  });
  if(!lampsDt){
    lampsDt = new DataTable('#lampsTable', {language: DT_LANG});
  }else{
    lampsDt.destroy();
    lampsDt = new DataTable('#lampsTable', {language: DT_LANG});
  }
}

function selectLamp(l){
  document.getElementById('controlForm').style.display='block';
  document.getElementById('selectedLamp').innerHTML =
    `<b>${l.name}</b> · ${l.lamp_code} · <?=t('region_label')?>: ${l.zone ?? '-'} · <span class="badge ${l.status}">${l.status}</span>`;
  document.getElementById('lamp_id').value = l.id;
  document.getElementById('status').value = l.status;
  document.getElementById('mode').value = l.mode;
  document.getElementById('brightness').value = l.brightness;
}

async function setStatus(e){
  e.preventDefault();
  const fd = new FormData(e.target);
  fd.append('action','set_status');
  const {data} = await axios.post('/api.php', fd);
  if(data.ok){ refreshAll(); }
  return false;
}

function refreshAll(){
  ensureMapInit(); 
  fetchLamps(document.getElementById('q').value);
  fetchEvents();
}

function showSimulator(){
  const modal = document.createElement('div');
  modal.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
  modal.style.background = 'rgba(0,0,0,.55)';
  const options = lamps.map(l=> `<option value="${l.id}">${l.name} (${l.lamp_code})</option>`).join('');
  modal.innerHTML = `
    <div class="card p-3" style="min-width:340px; max-width:520px;">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="m-0"><i class="fa fa-bolt"></i> <?=t('simulator')?></h5>
        <button class="btn btn-ghost btn-sm" onclick="this.closest('.position-fixed').remove()">×</button>
      </div>
      <div class="vstack gap-2">
        <label><?=t('select_lamp')?></label>
        <select id="simLamp" class="form-select">${options}</select>
        <div class="d-flex gap-2 align-items-center">
          <button class="btn btn-accent flex-grow-1" onclick="simulateMotion()"><i class="fa fa-person-running"></i> <?=t('motion_event')?></button>
          <input id="lux" type="number" class="form-control" placeholder="<?=t('lux_placeholder')?>" value="30">
          <button class="btn btn-ghost" onclick="simulateLight()"><?=t('set_lux')?></button>
        </div>
      </div>
    </div>`;
  document.body.appendChild(modal);
}

async function simulateMotion(){
  const lamp_id = document.getElementById('simLamp').value;
  const fd = new FormData();
  fd.append('csrf','<?=$_SESSION['csrf']?>');
  fd.append('action','simulate_motion');
  fd.append('lamp_id',lamp_id);
  await axios.post('/api.php', fd);
  refreshAll();
}

async function simulateLight(){
  const lamp_id = document.getElementById('simLamp').value;
  const lux = document.getElementById('lux').value || 60;
  const fd = new FormData();
  fd.append('csrf','<?=$_SESSION['csrf']?>');
  fd.append('action','update_light');
  fd.append('lamp_id',lamp_id);
  fd.append('lux',lux);
  await axios.post('/api.php', fd);
  refreshAll();
}


document.getElementById('q').addEventListener('input', e=> fetchLamps(e.target.value));
document.querySelectorAll('.chip').forEach(c=>{
  c.addEventListener('click', ()=>{
    document.querySelectorAll('.chip').forEach(x=>x.classList.remove('active'));
    c.classList.add('active');
    currentFilter = c.getAttribute('data-filter');
    renderMap(); renderTable();
  });
});


refreshAll();
setInterval(refreshAll, 5000);
</script>
</body>
</html>