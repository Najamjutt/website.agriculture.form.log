<?php
require_once("config.php");
requireLogin();

$userName = htmlspecialchars($_SESSION['user_name']);
$farmName = htmlspecialchars($_SESSION['farm_name']);
$avatar   = htmlspecialchars($_SESSION['avatar'] ?? 'F');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>FarmLog Dashboard — <?= $farmName ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --forest:#0d2b0e; --green:#1e5c22; --lime:#4caf50;
  --mint:#a8d5a2; --cream:#faf8f2; --gold:#d4a017;
  --text:#1a2e1b; --muted:#5a7a5c; --border:#d0e4d1;
  --card-bg:#fff; --sidebar-w:260px;
}
body{font-family:'Outfit',sans-serif;background:var(--cream);color:var(--text);}

/* ── SIDEBAR ── */
.sidebar{
  position:fixed;left:0;top:0;bottom:0;width:var(--sidebar-w);
  background:linear-gradient(180deg,#0a2210 0%,#0f3311 40%,#0a1f0b 100%);
  display:flex;flex-direction:column;z-index:100;
  box-shadow:4px 0 24px rgba(0,0,0,0.2);
}
.sb-brand{
  padding:24px 22px 20px;border-bottom:1px solid rgba(255,255,255,0.08);
}
.sb-brand .logo{
  display:flex;align-items:center;gap:12px;
  font-family:'Playfair Display',serif;font-size:1.35rem;color:#fff;font-weight:700;
}
.sb-brand .logo-icon{
  width:40px;height:40px;background:rgba(76,175,80,0.2);border-radius:11px;
  display:flex;align-items:center;justify-content:center;font-size:1.2rem;
  border:1px solid rgba(76,175,80,0.3);
}
.sb-farm{font-size:0.75rem;color:rgba(255,255,255,0.45);margin-top:5px;margin-left:52px;}

.sb-nav{flex:1;padding:18px 12px;overflow-y:auto;}
.sb-nav-label{font-size:0.67rem;color:rgba(255,255,255,0.3);text-transform:uppercase;letter-spacing:0.1em;padding:0 10px;margin:14px 0 6px;}
.sb-nav a{
  display:flex;align-items:center;gap:12px;
  padding:10px 14px;border-radius:10px;
  color:rgba(255,255,255,0.65);font-size:0.88rem;font-weight:500;
  text-decoration:none;transition:all 0.2s;margin-bottom:3px;
}
.sb-nav a:hover{background:rgba(255,255,255,0.08);color:#fff;}
.sb-nav a.active{background:rgba(76,175,80,0.2);color:#a8d5a2;border:1px solid rgba(76,175,80,0.25);}
.sb-nav a i{font-size:1rem;width:20px;text-align:center;}
.sb-nav .badge-count{margin-left:auto;background:rgba(76,175,80,0.3);color:#a8d5a2;font-size:0.7rem;padding:2px 8px;border-radius:99px;font-weight:700;}

.sb-user{
  padding:16px;border-top:1px solid rgba(255,255,255,0.08);
  display:flex;align-items:center;gap:12px;
}
.avatar{
  width:38px;height:38px;border-radius:10px;
  background:linear-gradient(135deg,var(--lime),#2e7d32);
  display:flex;align-items:center;justify-content:center;
  font-size:0.85rem;font-weight:700;color:#fff;flex-shrink:0;
}
.sb-user-info .name{color:#fff;font-size:0.88rem;font-weight:600;}
.sb-user-info .role{color:rgba(255,255,255,0.4);font-size:0.72rem;}
.btn-logout{
  margin-left:auto;background:none;border:none;color:rgba(255,255,255,0.35);
  cursor:pointer;font-size:1rem;transition:color 0.2s;padding:4px;
}
.btn-logout:hover{color:#ef4444;}

/* ── MAIN ── */
.main{margin-left:var(--sidebar-w);min-height:100vh;display:flex;flex-direction:column;}

.topbar{
  background:#fff;border-bottom:1px solid var(--border);
  padding:16px 28px;display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:50;
}
.topbar-title{font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--forest);}
.topbar-right{display:flex;align-items:center;gap:14px;}
.weather-chip{
  background:var(--cream);border:1px solid var(--border);border-radius:99px;
  padding:6px 14px;font-size:0.82rem;color:var(--muted);
  display:flex;align-items:center;gap:6px;font-weight:500;
}
.btn-add-top{
  background:var(--green);color:#fff;border:none;border-radius:99px;
  padding:8px 20px;font-family:'Outfit',sans-serif;font-size:0.85rem;font-weight:700;
  cursor:pointer;transition:background 0.2s;display:flex;align-items:center;gap:6px;
}
.btn-add-top:hover{background:var(--forest);}

.content{padding:28px;flex:1;}

/* ── STATS ── */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:28px;}
.stat-card{
  background:var(--card-bg);border-radius:16px;padding:20px 22px;
  box-shadow:0 2px 16px rgba(26,74,31,0.07);border:1px solid rgba(208,228,209,0.5);
  transition:transform 0.2s,box-shadow 0.2s;
}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(26,74,31,0.12);}
.stat-icon{font-size:1.8rem;margin-bottom:10px;line-height:1;}
.stat-value{font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;line-height:1;color:var(--forest);}
.stat-label{font-size:0.77rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-top:4px;font-weight:600;}
.stat-sub{font-size:0.78rem;color:var(--lime);margin-top:3px;font-weight:600;}
.stat-card.s-green .stat-value{color:var(--green);}
.stat-card.s-amber .stat-value{color:#b45309;}
.stat-card.s-blue  .stat-value{color:#1d4ed8;}
.stat-card.s-red   .stat-value{color:#dc2626;}

/* ── WORK CARDS SECTION ── */
.section-title{
  font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--forest);
  margin-bottom:16px;display:flex;align-items:center;gap:10px;
}
.section-title::after{content:'';flex:1;height:1px;background:var(--border);}

.work-cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:14px;margin-bottom:32px;}
.work-card{
  background:var(--card-bg);border-radius:14px;overflow:hidden;
  box-shadow:0 2px 12px rgba(26,74,31,0.07);border:1px solid rgba(208,228,209,0.5);
  cursor:pointer;transition:transform 0.22s,box-shadow 0.22s;
}
.work-card:hover{transform:translateY(-4px);box-shadow:0 10px 30px rgba(26,74,31,0.15);}
.wc-img{height:100px;overflow:hidden;}
.wc-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.4s;}
.work-card:hover .wc-img img{transform:scale(1.06);}
.wc-body{padding:10px 12px;}
.wc-name{font-size:0.83rem;font-weight:700;color:var(--forest);margin-bottom:3px;}
.wc-tag{font-size:0.68rem;padding:2px 8px;border-radius:99px;font-weight:700;}
.wc-tag.soil   {background:#efebe9;color:#5d4037;}
.wc-tag.crop   {background:#e8f5e9;color:#2e7d32;}
.wc-tag.water  {background:#e3f2fd;color:#1565c0;}
.wc-tag.pest   {background:#fff3e0;color:#e65100;}
.wc-tag.harvest{background:#fce4ec;color:#880e4f;}
.wc-tag.store  {background:#f3e5f5;color:#6a1b9a;}

/* ── TASK FORM ── */
.form-panel{
  background:var(--card-bg);border-radius:18px;padding:28px;
  box-shadow:0 2px 16px rgba(26,74,31,0.07);border:1px solid rgba(208,228,209,0.5);
  margin-bottom:28px;
}
.form-panel h4{
  font-family:'Playfair Display',serif;font-size:1.15rem;color:var(--forest);
  margin-bottom:20px;display:flex;align-items:center;gap:10px;
}
.form-label-sm{font-size:0.74rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;display:block;}
.form-control,.form-select{
  border:1.5px solid var(--border);border-radius:10px;
  padding:9px 13px;font-family:'Outfit',sans-serif;font-size:0.9rem;
  transition:border-color 0.2s,box-shadow 0.2s;background:var(--cream);
}
.form-control:focus,.form-select:focus{border-color:var(--lime);box-shadow:0 0 0 3px rgba(76,175,80,0.12);outline:none;background:#fff;}
textarea.form-control{resize:vertical;min-height:80px;}

.status-pills-row{display:flex;gap:8px;flex-wrap:wrap;}
.sp{padding:7px 16px;border-radius:99px;font-size:0.8rem;font-weight:700;cursor:pointer;border:2px solid transparent;transition:all 0.18s;user-select:none;}
.sp-planned {background:#fff8e1;color:#b45309;border-color:#fde68a;}
.sp-progress{background:#dbeafe;color:#1d4ed8;border-color:#93c5fd;}
.sp-done    {background:#dcfce7;color:#15803d;border-color:#86efac;}
.sp-delayed {background:#fee2e2;color:#dc2626;border-color:#fca5a5;}
.sp.active  {transform:scale(1.05);box-shadow:0 2px 10px rgba(0,0,0,0.12);}

.btn-log{
  background:var(--forest);color:#fff;border:none;border-radius:11px;
  padding:11px 28px;font-family:'Outfit',sans-serif;font-size:0.95rem;font-weight:700;
  cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:8px;
}
.btn-log:hover{background:var(--green);transform:translateY(-1px);}

/* ── LOG TABLE ── */
.log-panel{
  background:var(--card-bg);border-radius:18px;overflow:hidden;
  box-shadow:0 2px 16px rgba(26,74,31,0.07);border:1px solid rgba(208,228,209,0.5);
}
.log-top{
  padding:18px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;
  border-bottom:1px solid var(--border);
}
.log-top h5{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--forest);margin:0;}
.filter-pills{display:flex;gap:6px;flex-wrap:wrap;}
.fp{padding:5px 14px;border-radius:99px;border:1.5px solid var(--border);background:#fff;
    color:var(--muted);font-size:0.78rem;font-weight:700;cursor:pointer;transition:all 0.18s;}
.fp.active,.fp:hover{background:var(--green);color:#fff;border-color:var(--green);}

.task-tbl{width:100%;font-size:0.85rem;border-collapse:collapse;}
.task-tbl thead th{background:#f0f7f0;color:var(--forest);font-weight:700;font-size:0.73rem;text-transform:uppercase;letter-spacing:0.05em;padding:12px 16px;border:none;}
.task-tbl tbody td{padding:13px 16px;border-bottom:1px solid #f0f4f0;vertical-align:middle;}
.task-tbl tbody tr:last-child td{border:none;}
.task-tbl tbody tr:hover{background:#f9fdf9;}
.sb{padding:4px 11px;border-radius:99px;font-size:0.72rem;font-weight:700;white-space:nowrap;}
.sb-planned {background:#fff8e1;color:#b45309;}
.sb-progress{background:#dbeafe;color:#1d4ed8;}
.sb-done    {background:#dcfce7;color:#15803d;}
.sb-delayed {background:#fee2e2;color:#dc2626;}
.prio-urgent{color:#dc2626;font-weight:700;}
.prio-high  {color:#d97706;font-weight:700;}
.prio-normal{color:var(--muted);}
.prio-low   {color:#0d9488;}
.btn-del{background:none;border:none;color:#d1d5db;cursor:pointer;padding:4px 8px;border-radius:7px;transition:all 0.18s;font-size:0.95rem;}
.btn-del:hover{color:#ef4444;background:#fee2e2;}
.empty-tbl{text-align:center;padding:48px;color:var(--muted);}
.empty-tbl .ei{font-size:2.5rem;margin-bottom:10px;}

/* ── TOAST ── */
.toast-farm{
  position:fixed;bottom:26px;right:26px;z-index:9999;
  background:#fff;color:var(--forest);
  padding:13px 22px;border-radius:14px;
  box-shadow:0 8px 36px rgba(0,0,0,0.18);
  font-weight:600;font-size:0.9rem;
  transform:translateY(80px);opacity:0;
  transition:all 0.4s cubic-bezier(.34,1.56,.64,1);
  display:flex;align-items:center;gap:10px;
  border-left:4px solid var(--lime);
}
.toast-farm.show{transform:translateY(0);opacity:1;}

/* Mobile sidebar toggle */
.sb-toggle{display:none;background:none;border:none;font-size:1.4rem;color:var(--forest);cursor:pointer;}
@media(max-width:900px){
  .sidebar{transform:translateX(-100%);transition:transform 0.3s;}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .sb-toggle{display:block;}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="logo"><div class="logo-icon">🌾</div> FarmLog</div>
    <div class="sb-farm"><?= $farmName ?></div>
  </div>

  <nav class="sb-nav">
    <div class="sb-nav-label">Main</div>
    <a href="#overview" class="active"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="#addTaskSection"><i class="bi bi-plus-circle"></i> Add Task</a>
    <a href="#logSection"><i class="bi bi-journal-text"></i> Work Log <span class="badge-count" id="sbCount">0</span></a>

    <div class="sb-nav-label">Farm Tasks</div>
    <a href="#" onclick="quickFill('Plowing / Tilling')"><i class="bi bi-tools"></i> Plowing</a>
    <a href="#" onclick="quickFill('Seed Sowing')"><i class="bi bi-flower1"></i> Seed Sowing</a>
    <a href="#" onclick="quickFill('Crop Harvesting')"><i class="bi bi-basket"></i> Harvesting</a>
    <a href="#" onclick="quickFill('Irrigation / Watering')"><i class="bi bi-droplet"></i> Irrigation</a>
    <a href="#" onclick="quickFill('Fertilizer Application')"><i class="bi bi-bag"></i> Fertilizer</a>
    <a href="#" onclick="quickFill('Pesticide / Spraying')"><i class="bi bi-shield-check"></i> Spraying</a>
    <a href="#" onclick="quickFill('Crop Threshing')"><i class="bi bi-wind"></i> Threshing</a>
    <a href="#" onclick="quickFill('Storage / Packaging')"><i class="bi bi-box-seam"></i> Storage</a>

    <div class="sb-nav-label">Account</div>
    <a href="#" onclick="doLogout()"><i class="bi bi-box-arrow-left"></i> Sign Out</a>
  </nav>

  <div class="sb-user">
    <div class="avatar"><?= $avatar ?></div>
    <div class="sb-user-info">
      <div class="name"><?= $userName ?></div>
      <div class="role">Farm Manager</div>
    </div>
    <button class="btn-logout" title="Logout" onclick="doLogout()"><i class="bi bi-power"></i></button>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:14px;">
      <button class="sb-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="bi bi-list"></i></button>
      <div class="topbar-title">Good day, <?= strtok($userName,' ') ?> 👋</div>
    </div>
    <div class="topbar-right">
      <div class="weather-chip">☀️ <?= date('D, d M Y') ?></div>
      <button class="btn-add-top" onclick="document.getElementById('addTaskSection').scrollIntoView({behavior:'smooth'})">
        <i class="bi bi-plus-lg"></i> New Task
      </button>
    </div>
  </div>

  <div class="content">

    <!-- STATS -->
    <div class="stats-grid" id="statsGrid">
      <div class="stat-card s-green"><div class="stat-icon">📋</div><div class="stat-value" id="sTot">0</div><div class="stat-label">Total Tasks</div><div class="stat-sub" id="sPct">0% complete</div></div>
      <div class="stat-card s-green"><div class="stat-icon">✅</div><div class="stat-value" id="sDone">0</div><div class="stat-label">Completed</div></div>
      <div class="stat-card s-amber"><div class="stat-icon">⚙️</div><div class="stat-value" id="sProgress">0</div><div class="stat-label">In Progress</div></div>
      <div class="stat-card s-red"><div class="stat-icon">⏳</div><div class="stat-value" id="sDelayed">0</div><div class="stat-label">Delayed</div></div>
      <div class="stat-card s-blue"><div class="stat-icon">💰</div><div class="stat-value">Rs.<span id="sCost">0</span></div><div class="stat-label">Total Cost</div></div>
    </div>

    <!-- WORK TYPE CARDS -->
    <div class="section-title">Quick Task Log</div>
    <div class="work-cards-grid">
      <?php
      $wc = [
        ['Plowing / Tilling','https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=400&q=75','Plowing','soil'],
        ['Seed Sowing','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&q=75','Sowing','crop'],
        ['Crop Harvesting','https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=400&q=75','Harvest','harvest'],
        ['Irrigation / Watering','https://images.unsplash.com/photo-1563514227347-4b26eda4de2c?w=400&q=75','Water','water'],
        ['Fertilizer Application','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&q=75&fit=crop&crop=bottom','Fertilizer','soil'],
        ['Pesticide / Spraying','https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=400&q=75','Spraying','pest'],
        ['Weeding','https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?w=400&q=75','Weeding','crop'],
        ['Crop Threshing','https://images.unsplash.com/photo-1599059813005-11265ba4b4ce?w=400&q=75','Threshing','harvest'],
        ['Storage / Packaging','https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=400&q=75','Storage','store'],
      ];
      foreach ($wc as $c): ?>
      <div class="work-card" onclick="quickFill('<?= $c[0] ?>')">
        <div class="wc-img"><img src="<?= $c[1] ?>" alt="<?= $c[2] ?>" loading="lazy"/></div>
        <div class="wc-body">
          <div class="wc-name"><?= $c[2] ?></div>
          <span class="wc-tag <?= $c[3] ?>"><?= ucfirst($c[3]) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- ADD TASK FORM -->
    <div id="addTaskSection">
    <div class="section-title">Log New Farm Work</div>
    <div class="form-panel">
      <h4><i class="bi bi-plus-circle-fill" style="color:var(--lime)"></i> New Task Entry</h4>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label-sm">Task Type *</label>
          <select class="form-select" id="taskType">
            <option value="">— Select Task —</option>
            <option>Plowing / Tilling</option>
            <option>Seed Sowing</option>
            <option>Irrigation / Watering</option>
            <option>Fertilizer Application</option>
            <option>Pesticide / Spraying</option>
            <option>Weeding</option>
            <option>Crop Harvesting</option>
            <option>Crop Threshing</option>
            <option>Land Preparation</option>
            <option>Storage / Packaging</option>
            <option>Equipment Maintenance</option>
            <option>Soil Testing</option>
            <option>Transplanting</option>
            <option>Custom Task</option>
          </select>
        </div>
        <div class="col-md-4" id="customRow" style="display:none">
          <label class="form-label-sm">Custom Task Name *</label>
          <input class="form-control" id="customTask" placeholder="Enter task name..."/>
        </div>
        <div class="col-md-4">
          <label class="form-label-sm">Field / Area</label>
          <input class="form-control" id="fieldName" placeholder="e.g. North Field, Plot A"/>
        </div>
        <div class="col-md-2">
          <label class="form-label-sm">Area (Acres)</label>
          <input class="form-control" id="area" type="number" min="0" step="0.1" placeholder="0.0"/>
        </div>
        <div class="col-md-3">
          <label class="form-label-sm">Crop / Plant</label>
          <input class="form-control" id="crop" placeholder="e.g. Wheat, Cotton..."/>
        </div>
        <div class="col-md-3">
          <label class="form-label-sm">Worker / Operator</label>
          <input class="form-control" id="worker" placeholder="Name or team..."/>
        </div>
        <div class="col-md-4">
          <label class="form-label-sm">Equipment</label>
          <input class="form-control" id="equipment" placeholder="e.g. Tractor, Combine..."/>
        </div>
        <div class="col-md-2">
          <label class="form-label-sm">Cost (Rs.)</label>
          <input class="form-control" id="cost" type="number" min="0" placeholder="0"/>
        </div>
        <div class="col-md-3">
          <label class="form-label-sm">Start Date</label>
          <input class="form-control" id="startDate" type="date"/>
        </div>
        <div class="col-md-3">
          <label class="form-label-sm">End Date</label>
          <input class="form-control" id="endDate" type="date"/>
        </div>
        <div class="col-md-2">
          <label class="form-label-sm">Priority</label>
          <select class="form-select" id="priority">
            <option>Normal</option><option>High</option>
            <option>Urgent</option><option>Low</option>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label-sm">Status</label>
          <div class="status-pills-row">
            <span class="sp sp-planned active" data-val="Planned" onclick="pickSP(this)">📋 Planned</span>
            <span class="sp sp-progress" data-val="In Progress" onclick="pickSP(this)">⚙️ In Progress</span>
            <span class="sp sp-done" data-val="Done" onclick="pickSP(this)">✅ Done</span>
            <span class="sp sp-delayed" data-val="Delayed" onclick="pickSP(this)">⏳ Delayed</span>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label-sm">Notes</label>
          <textarea class="form-control" id="notes" rows="3" placeholder="Observations, weather, issues..."></textarea>
        </div>
        <div class="col-12">
          <button class="btn-log" onclick="addTask()">
            <i class="bi bi-plus-circle"></i> Add to Farm Log
          </button>
        </div>
      </div>
    </div>
    </div>

    <!-- TASK LOG -->
    <div id="logSection">
    <div class="log-panel">
      <div class="log-top">
        <h5><i class="bi bi-journal-text me-2"></i> Farm Work Records</h5>
        <div class="filter-pills">
          <button class="fp active" onclick="setFilter('All',this)">All</button>
          <button class="fp" onclick="setFilter('Planned',this)">📋 Planned</button>
          <button class="fp" onclick="setFilter('In Progress',this)">⚙️ In Progress</button>
          <button class="fp" onclick="setFilter('Done',this)">✅ Done</button>
          <button class="fp" onclick="setFilter('Delayed',this)">⏳ Delayed</button>
        </div>
      </div>
      <div style="overflow-x:auto;">
        <table class="task-tbl">
          <thead><tr>
            <th>#</th><th>Task</th><th>Field</th><th>Crop</th>
            <th>Worker</th><th>Dates</th><th>Cost</th>
            <th>Status</th><th>Priority</th><th></th>
          </tr></thead>
          <tbody id="taskBody">
            <tr><td colspan="10" class="empty-tbl">
              <div class="ei">🌾</div>Loading tasks...
            </td></tr>
          </tbody>
        </table>
      </div>
    </div>
    </div>

  </div><!-- /content -->
</div><!-- /main -->

<div class="toast-farm" id="toast">
  <i class="bi bi-check-circle-fill" style="color:var(--lime);font-size:1.1rem;"></i>
  <span id="toastMsg">Done!</span>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let tasks = [];
let selStatus = 'Planned';
let activeFilter = 'All';

document.getElementById('startDate').value = new Date().toISOString().split('T')[0];
document.getElementById('taskType').addEventListener('change', function(){
  document.getElementById('customRow').style.display = this.value==='Custom Task'?'block':'none';
});

function quickFill(type){
  const sel = document.getElementById('taskType');
  for(let i=0;i<sel.options.length;i++){if(sel.options[i].value===type){sel.selectedIndex=i;break;}}
  document.getElementById('customRow').style.display='none';
  document.getElementById('addTaskSection').scrollIntoView({behavior:'smooth'});
  showToast('Task type pre-filled ✓');
}

function pickSP(el){
  document.querySelectorAll('.sp').forEach(s=>s.classList.remove('active'));
  el.classList.add('active'); selStatus=el.dataset.val;
}

function setFilter(f,el){
  activeFilter=f;
  document.querySelectorAll('.fp').forEach(b=>b.classList.remove('active'));
  el.classList.add('active');
  renderTable();
}

function addTask(){
  const typeEl=document.getElementById('taskType');
  let type=typeEl.value;
  if(type==='Custom Task') type=document.getElementById('customTask').value.trim();
  if(!type){showToast('Please select a task type!',true);return;}

  const fd=new FormData();
  fd.append('action','add_task');
  fd.append('task_type',type);
  fd.append('field_name',document.getElementById('fieldName').value.trim());
  fd.append('area',document.getElementById('area').value);
  fd.append('crop',document.getElementById('crop').value.trim());
  fd.append('worker',document.getElementById('worker').value.trim());
  fd.append('equipment',document.getElementById('equipment').value.trim());
  fd.append('start_date',document.getElementById('startDate').value);
  fd.append('end_date',document.getElementById('endDate').value);
  fd.append('cost',document.getElementById('cost').value||0);
  fd.append('priority',document.getElementById('priority').value);
  fd.append('status',selStatus);
  fd.append('notes',document.getElementById('notes').value.trim());

  fetch('auth.php',{method:'POST',body:fd})
    .then(r=>r.json()).then(data=>{
      if(data.success){
        loadTasks();
        resetForm();
        showToast('✅ Task logged successfully!');
        document.getElementById('logSection').scrollIntoView({behavior:'smooth'});
      } else { showToast(data.message||'Error',true); }
    }).catch(()=>showToast('Server error.',true));
}

function deleteTask(id){
  if(!confirm('Remove this task from the log?')) return;
  const fd=new FormData();
  fd.append('action','delete_task'); fd.append('task_id',id);
  fetch('auth.php',{method:'POST',body:fd})
    .then(r=>r.json()).then(data=>{
      if(data.success){loadTasks();showToast('Task removed.');}
    });
}

function loadTasks(){
  const fd=new FormData(); fd.append('action','get_tasks');
  fetch('auth.php',{method:'POST',body:fd})
    .then(r=>r.json()).then(data=>{
      if(data.success){ tasks=data.data.tasks; renderTable(); updateStats(); }
    });
}

function updateStats(){
  const tot=tasks.length;
  const done=tasks.filter(t=>t.status==='Done').length;
  const prog=tasks.filter(t=>t.status==='In Progress').length;
  const del=tasks.filter(t=>t.status==='Delayed').length;
  const cost=tasks.reduce((s,t)=>s+parseFloat(t.cost||0),0);
  const pct=tot?Math.round(done/tot*100):0;
  document.getElementById('sTot').textContent=tot;
  document.getElementById('sDone').textContent=done;
  document.getElementById('sProgress').textContent=prog;
  document.getElementById('sDelayed').textContent=del;
  document.getElementById('sCost').textContent=cost.toLocaleString();
  document.getElementById('sPct').textContent=pct+'% complete';
  document.getElementById('sbCount').textContent=tot;
}

const sbMap={'Planned':'sb-planned','In Progress':'sb-progress','Done':'sb-done','Delayed':'sb-delayed'};
const pClass={'Urgent':'prio-urgent','High':'prio-high','Normal':'prio-normal','Low':'prio-low'};

function renderTable(){
  const body=document.getElementById('taskBody');
  const filtered=activeFilter==='All'?tasks:tasks.filter(t=>t.status===activeFilter);
  if(!filtered.length){
    body.innerHTML=`<tr><td colspan="10" class="empty-tbl"><div class="ei">🌱</div>${tasks.length?'No tasks match this filter.':'No tasks yet — add your first task above.'}</td></tr>`;
    return;
  }
  body.innerHTML=filtered.map((t,i)=>`
  <tr>
    <td style="color:#9ca3af;font-size:0.78rem;">${i+1}</td>
    <td><strong>${esc(t.task_type)}</strong>${t.equipment?`<br><small style="color:#9ca3af">🚜 ${esc(t.equipment)}</small>`:''}</td>
    <td>${esc(t.field_name||'—')}${t.area?`<br><small style="color:#9ca3af">${t.area} ac</small>`:''}</td>
    <td>${esc(t.crop||'—')}</td>
    <td>${esc(t.worker||'—')}</td>
    <td style="font-size:0.8rem;">${t.start_date||'—'}${t.end_date?'<br>→ '+t.end_date:''}</td>
    <td style="font-weight:700;color:#059669;">${t.cost>0?'Rs.'+Number(t.cost).toLocaleString():'—'}</td>
    <td><span class="sb ${sbMap[t.status]||'sb-planned'}">${t.status}</span></td>
    <td><span class="${pClass[t.priority]||'prio-normal'}" style="font-size:0.8rem;">${t.priority}</span></td>
    <td><button class="btn-del" onclick="deleteTask(${t.id})"><i class="bi bi-trash3"></i></button></td>
  </tr>`).join('');
}

function resetForm(){
  document.getElementById('taskType').value='';
  ['customTask','fieldName','area','crop','worker','equipment','cost','notes'].forEach(id=>document.getElementById(id).value='');
  document.getElementById('startDate').value=new Date().toISOString().split('T')[0];
  document.getElementById('endDate').value='';
  document.getElementById('priority').value='Normal';
  document.getElementById('customRow').style.display='none';
  document.querySelectorAll('.sp').forEach(s=>s.classList.remove('active'));
  document.querySelector('.sp-planned').classList.add('active');
  selStatus='Planned';
}

function doLogout(){
  const fd=new FormData(); fd.append('action','logout');
  fetch('auth.php',{method:'POST',body:fd})
    .then(r=>r.json()).then(d=>{ if(d.success) window.location.href=d.data.redirect; });
}

function showToast(msg,err=false){
  const t=document.getElementById('toast');
  document.getElementById('toastMsg').textContent=msg;
  t.style.borderLeftColor=err?'#ef4444':'var(--lime)';
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),3000);
}

function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}

// Load tasks on start
loadTasks();
</script>
</body>
</html>