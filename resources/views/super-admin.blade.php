<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Super Admin — Wowow</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#FFFFFF;
  --bg2:#F8F9FC;
  --bg3:#F0F3FA;
  --surface:#FFFFFF;
  --surface2:#F4F6FB;
  --border:rgba(0,0,0,0.08);
  --border2:rgba(0,0,0,0.12);
  --text:#0A0E1A;
  --text2:#4A5068;
  --text3:#8B93B0;
  --blue:#2563EB;
  --blue-dark:#1A4FCC;
  --blue-glow:rgba(37,99,235,0.12);
  --green:#059669;
  --green-bg:rgba(5,150,105,0.08);
  --amber:#D97706;
  --amber-bg:rgba(217,119,6,0.08);
  --red:#DC2626;
  --red-bg:rgba(220,38,38,0.08);
  --purple:#7C3AED;
  --purple-bg:rgba(124,58,237,0.08);
  --r:10px;
  --r2:16px;
  --font:'DM Sans',sans-serif;
  --mono:'DM Mono',monospace;
  --shadow:0 4px 24px rgba(0,0,0,0.08);
  --glow:0 0 40px rgba(37,99,235,0.06);
}
html,body{height:100%;overflow:hidden}
body{font-family:var(--font);color:var(--text);background:var(--bg);display:flex;font-size:14px}

/* ── SIDEBAR ── */
.sidebar{
  width:240px;flex-shrink:0;
  background:var(--bg2);
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  height:100vh;overflow-y:auto;
  transition:width 0.25s;
  position:relative;z-index:50;
}
.sidebar.collapsed{width:64px}
.sb-logo{padding:20px 18px;display:flex;align-items:center;gap:12px;border-bottom:1px solid var(--border);min-height:64px}
.sb-logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--blue) 0%,var(--blue-dark) 100%);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;box-shadow:0 4px 16px rgba(37,99,235,0.25)}
.sb-logo-text{font-size:16px;font-weight:700;color:var(--text);letter-spacing:-0.3px;white-space:nowrap;overflow:hidden}
.sb-logo-text span{color:var(--blue)}
.sb-role{font-size:10px;color:var(--text3);font-weight:500;letter-spacing:0.6px;text-transform:uppercase;white-space:nowrap;overflow:hidden}
.sb-collapse{position:absolute;top:20px;right:-12px;width:24px;height:24px;background:var(--surface);border:1px solid var(--border2);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:10px;color:var(--text2);transition:all 0.15s;z-index:10}
.sb-collapse:hover{background:var(--blue);color:#fff;border-color:var(--blue)}
.sb-nav{flex:1;padding:12px 8px;display:flex;flex-direction:column;gap:2px}
.sb-section-label{font-size:10px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text3);padding:10px 10px 4px;white-space:nowrap;overflow:hidden}
.nav-item{display:flex;align-items:center;gap:12px;padding:9px 10px;border-radius:var(--r);cursor:pointer;transition:all 0.15s;color:var(--text2);font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-decoration:none;position:relative}
.nav-item:hover{background:var(--surface);color:var(--text)}
.nav-item.active{background:var(--blue-glow);color:var(--blue)}
.nav-item.active::before{content:'';position:absolute;left:0;top:4px;bottom:4px;width:3px;background:var(--blue);border-radius:2px}
.nav-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;background:var(--surface)}
.nav-item.active .nav-icon{background:var(--blue-glow)}
.nav-badge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;font-weight:700;padding:2px 6px;border-radius:99px;flex-shrink:0}
.nav-text{overflow:hidden;text-overflow:ellipsis}
.sb-footer{padding:12px 8px;border-top:1px solid var(--border)}
.sb-user{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:var(--r);cursor:pointer;transition:background 0.15s}
.sb-user:hover{background:var(--surface)}
.sb-avatar{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--purple) 0%,var(--blue) 100%);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
.sb-user-info{min-width:0}
.sb-user-name{font-size:13px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sb-user-role{font-size:11px;color:var(--blue);font-weight:500}

/* ── MAIN ── */
.main{flex:1;display:flex;flex-direction:column;height:100vh;overflow:hidden;min-width:0}

/* ── TOPBAR ── */
.topbar{
  height:64px;flex-shrink:0;
  background:var(--bg2);border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:16px;padding:0 24px;
}
.topbar-title{font-size:17px;font-weight:700;color:var(--text);letter-spacing:-0.3px}
.topbar-sub{font-size:12px;color:var(--text3);margin-top:1px}
.topbar-right{margin-left:auto;display:flex;align-items:center;gap:10px}
.topbar-search{height:36px;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:0 12px 0 34px;font-size:13px;font-family:var(--font);color:var(--text);outline:none;width:220px;transition:all 0.2s}
.topbar-search::placeholder{color:var(--text3)}
.topbar-search:focus{border-color:var(--blue);width:280px;box-shadow:0 0 0 3px var(--blue-glow)}
.search-wrap{position:relative}
.search-ico{position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px;color:var(--text3);pointer-events:none}
.icon-btn{width:36px;height:36px;background:var(--surface);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:15px;transition:all 0.15s;position:relative;color:var(--text2)}
.icon-btn:hover{background:var(--surface2);border-color:var(--border2);color:var(--text)}
.notif-dot{position:absolute;top:6px;right:6px;width:7px;height:7px;background:var(--red);border-radius:50%;border:1.5px solid var(--bg2)}
.pill{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:99px;font-size:11px;font-weight:600;letter-spacing:0.3px}
.pill-green{background:var(--green-bg);color:var(--green)}
.pill-amber{background:var(--amber-bg);color:var(--amber)}
.pill-red{background:var(--red-bg);color:var(--red)}
.pill-blue{background:var(--blue-glow);color:var(--blue)}
.pill-purple{background:var(--purple-bg);color:var(--purple)}

/* ── CONTENT ── */
.content{flex:1;overflow-y:auto;padding:24px}
.page{display:none}
.page.active{display:block}

/* ── STAT CARDS ── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r2);padding:20px;position:relative;overflow:hidden;transition:border-color 0.15s}
.stat-card:hover{border-color:var(--border2)}
.stat-card::before{content:'';position:absolute;inset:0;background:var(--glow);opacity:0;transition:opacity 0.3s}
.stat-card:hover::before{opacity:1}
.stat-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px}
.stat-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px}
.stat-trend{display:flex;align-items:center;gap:4px;font-size:11px;font-weight:600}
.trend-up{color:var(--green)}
.trend-down{color:var(--red)}
.stat-value{font-size:28px;font-weight:700;color:var(--text);letter-spacing:-1px;line-height:1;margin-bottom:4px;font-family:var(--mono)}
.stat-label{font-size:12px;color:var(--text3);font-weight:500}
.stat-bar{height:3px;background:var(--surface2);border-radius:2px;margin-top:14px;overflow:hidden}
.stat-bar-fill{height:100%;border-radius:2px;transition:width 1s ease}

/* ── SECTION HEADER ── */
.section-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.section-title{font-size:15px;font-weight:700;color:var(--text);letter-spacing:-0.2px}
.section-sub{font-size:12px;color:var(--text3);margin-top:2px}
.btn{height:34px;padding:0 14px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;font-family:var(--font);transition:all 0.15s;display:inline-flex;align-items:center;gap:6px;border:none;white-space:nowrap}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-ghost{background:var(--surface);border:1px solid var(--border);color:var(--text2)}
.btn-ghost:hover{background:var(--surface2);color:var(--text);border-color:var(--border2)}
.btn-danger{background:var(--red-bg);color:var(--red);border:1px solid rgba(239,83,80,0.2)}
.btn-danger:hover{background:var(--red);color:#fff}
.btn-sm{height:28px;padding:0 10px;font-size:12px}

/* ── TABLE ── */
.table-wrap{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r2);overflow:hidden}
.table-toolbar{padding:14px 18px;border-bottom:1px solid var(--border);display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.filter-input{height:32px;background:var(--surface);border:1px solid var(--border);border-radius:7px;padding:0 10px;font-size:12px;font-family:var(--font);color:var(--text);outline:none;transition:border-color 0.15s}
.filter-input::placeholder{color:var(--text3)}
.filter-input:focus{border-color:var(--blue)}
.filter-select{height:32px;background:var(--surface);border:1px solid var(--border);border-radius:7px;padding:0 10px;font-size:12px;font-family:var(--font);color:var(--text);outline:none;cursor:pointer}
table{width:100%;border-collapse:collapse}
thead th{padding:10px 16px;text-align:left;font-size:11px;font-weight:600;color:var(--text3);letter-spacing:0.6px;text-transform:uppercase;border-bottom:1px solid var(--border);white-space:nowrap}
tbody tr{border-bottom:1px solid var(--border);transition:background 0.1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:var(--surface)}
tbody td{padding:11px 16px;font-size:13px;color:var(--text2);vertical-align:middle}
.td-main{color:var(--text);font-weight:500}
.td-mono{font-family:var(--mono);font-size:12px;color:var(--blue)}
.td-actions{display:flex;gap:6px;align-items:center}
.action-btn{width:28px;height:28px;border-radius:7px;background:var(--surface);border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;transition:all 0.15s;color:var(--text2)}
.action-btn:hover{background:var(--surface2);border-color:var(--border2);color:var(--text)}
.action-btn.del:hover{background:var(--red-bg);border-color:rgba(239,83,80,0.2);color:var(--red)}
.table-foot{padding:12px 18px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.pg-info{font-size:12px;color:var(--text3)}
.pg-btns{display:flex;gap:4px}
.pg-btn{width:28px;height:28px;border-radius:6px;background:var(--surface);border:1px solid var(--border);font-size:12px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text2);transition:all 0.15s;font-family:var(--mono)}
.pg-btn:hover,.pg-btn.active{background:var(--blue);border-color:var(--blue);color:#fff}

/* ── CHARTS ── */
.charts-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px}
.chart-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r2);padding:20px}
.chart-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.chart-title{font-size:14px;font-weight:600;color:var(--text)}
.chart-sub{font-size:11px;color:var(--text3);margin-top:2px}
.bar-chart{display:flex;align-items:flex-end;gap:6px;height:140px}
.bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px}
.bar{width:100%;border-radius:6px 6px 0 0;transition:height 1s ease;cursor:pointer;position:relative}
.bar:hover{opacity:0.85}
.bar-label{font-size:10px;color:var(--text3);font-family:var(--mono);white-space:nowrap}
.bar-val{font-size:9px;color:var(--text2);font-family:var(--mono);position:absolute;top:-16px;left:50%;transform:translateX(-50%);white-space:nowrap}
.donut-wrap{display:flex;align-items:center;gap:20px}
.donut-svg{flex-shrink:0}
.donut-legend{display:flex;flex-direction:column;gap:8px}
.legend-item{display:flex;align-items:center;gap:8px;font-size:12px}
.legend-dot{width:10px;height:10px;border-radius:3px;flex-shrink:0}
.legend-label{color:var(--text2)}
.legend-val{margin-left:auto;color:var(--text);font-weight:600;font-family:var(--mono)}
.mini-stats{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.mini-stat{background:var(--surface);border-radius:10px;padding:12px}
.mini-stat-val{font-size:20px;font-weight:700;color:var(--text);font-family:var(--mono)}
.mini-stat-label{font-size:11px;color:var(--text3);margin-top:3px}

/* ── ACTIVITY FEED ── */
.activity-feed{display:flex;flex-direction:column;gap:0}
.activity-item{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid var(--border)}
.activity-item:last-child{border-bottom:none}
.activity-dot{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.activity-body{flex:1;min-width:0}
.activity-text{font-size:13px;color:var(--text);line-height:1.5}
.activity-text strong{color:var(--blue)}
.activity-time{font-size:11px;color:var(--text3);margin-top:2px;font-family:var(--mono)}
.activity-action{margin-left:auto;flex-shrink:0}

/* ── USER CARD ── */
.user-avatar{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0}
.user-info{min-width:0}
.user-name{font-size:13px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.user-email{font-size:11px;color:var(--text3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.user-cell{display:flex;align-items:center;gap:10px}

/* ── MODAL ── */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.6);backdrop-filter:blur(6px);z-index:200;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity 0.2s}
.modal-overlay.open{opacity:1;pointer-events:all}
.modal{background:var(--bg2);border:1px solid var(--border2);border-radius:20px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,0.15);transform:scale(0.96);transition:transform 0.2s}
.modal-overlay.open .modal{transform:scale(1)}
.modal-head{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.modal-head h3{font-size:16px;font-weight:700;color:var(--text)}
.modal-close-btn{width:32px;height:32px;background:var(--surface);border:1px solid var(--border);border-radius:8px;cursor:pointer;font-size:16px;color:var(--text2);display:flex;align-items:center;justify-content:center;transition:all 0.15s}
.modal-close-btn:hover{background:var(--surface2);color:var(--text)}
.modal-body{padding:24px}
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:11px;font-weight:600;color:var(--text2);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px}
.form-input{width:100%;height:40px;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:0 12px;font-size:13px;font-family:var(--font);color:var(--text);outline:none;transition:all 0.15s}
.form-input:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-glow)}
.form-select{width:100%;height:40px;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:0 12px;font-size:13px;font-family:var(--font);color:var(--text);outline:none;cursor:pointer;transition:all 0.15s}
.form-select:focus{border-color:var(--blue)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.modal-actions{display:flex;gap:10px;margin-top:20px}

/* ── TOAST ── */
.toast-container{position:fixed;bottom:20px;right:20px;z-index:999;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast{background:var(--surface2);border:1px solid var(--border2);color:var(--text);padding:10px 16px;border-radius:10px;font-size:13px;display:flex;align-items:center;gap:8px;transform:translateX(110%);transition:transform 0.3s;pointer-events:all;box-shadow:var(--shadow);max-width:300px}
.toast.show{transform:translateX(0)}

/* ── TOGGLE ── */
.toggle{position:relative;width:36px;height:20px;cursor:pointer}
.toggle input{opacity:0;width:0;height:0}
.toggle-track{position:absolute;inset:0;background:var(--surface2);border-radius:99px;transition:background 0.2s}
.toggle input:checked+.toggle-track{background:var(--green)}
.toggle-thumb{position:absolute;width:14px;height:14px;background:#fff;border-radius:50%;top:3px;left:3px;transition:left 0.2s;box-shadow:0 1px 4px rgba(0,0,0,0.3)}
.toggle input:checked~.toggle-thumb{left:19px}

/* ── PERMISSIONS ── */
.perm-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.perm-item{background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--text2)}
.perm-item .perm-label{display:flex;align-items:center;gap:6px}

/* ── RESPONSIVE ── */
@media(max-width:1200px){.stats-grid{grid-template-columns:repeat(2,1fr)}.charts-row{grid-template-columns:1fr}}
@media(max-width:768px){
  .sidebar{position:fixed;z-index:100;height:100vh;transform:translateX(-100%)}
  .sidebar.mobile-open{transform:translateX(0)}
  .charts-row{grid-template-columns:1fr}
  .stats-grid{grid-template-columns:1fr 1fr}
  .perm-grid{grid-template-columns:1fr 1fr}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-icon">🚀</div>
    <div style="min-width:0">
      <div class="sb-logo-text">Wow<span>ow</span></div>
      <div class="sb-role">Super Admin</div>
    </div>
  </div>
  <button class="sb-collapse" id="sb-collapse" title="Colapsar">◀</button>
  <nav class="sb-nav">
    <div class="sb-section-label">Principal</div>
    <a class="nav-item active" data-page="dashboard" href="#">
      <span class="nav-icon">📊</span><span class="nav-text">Dashboard</span>
    </a>
    <a class="nav-item" data-page="compras" href="#">
      <span class="nav-icon">🛒</span><span class="nav-text">Compras</span>
      <span class="nav-badge" id="nb-compras">5</span>
    </a>
    <a class="nav-item" data-page="pedidos" href="#">
      <span class="nav-icon">📦</span><span class="nav-text">Pedidos de Entrega</span>
    </a>
    <a class="nav-item" data-page="produtos" href="#">
      <span class="nav-icon">🏷️</span><span class="nav-text">Produtos</span>
    </a>
    <div class="sb-section-label">Gestão</div>
    <a class="nav-item" data-page="utilizadores" href="#">
      <span class="nav-icon">👥</span><span class="nav-text">Utilizadores</span>
    </a>
    <a class="nav-item" data-page="estafetas" href="#">
      <span class="nav-icon">🏍️</span><span class="nav-text">Estafetas</span>
    </a>
    <a class="nav-item" data-page="admins" href="#">
      <span class="nav-icon">🛡️</span><span class="nav-text">Admins</span>
    </a>
    <div class="sb-section-label">Sistema</div>
    <a class="nav-item" data-page="relatorios" href="#">
      <span class="nav-icon">📈</span><span class="nav-text">Relatórios</span>
    </a>
    <a class="nav-item" data-page="permissoes" href="#">
      <span class="nav-icon">🔑</span><span class="nav-text">Permissões</span>
    </a>
    <a class="nav-item" data-page="definicoes" href="#">
      <span class="nav-icon">⚙️</span><span class="nav-text">Definições</span>
    </a>
  </nav>
  <div class="sb-footer">
    <div class="sb-user">
      <div class="sb-avatar">👑</div>
      <div class="sb-user-info">
        <div class="sb-user-name">Carlos Mendes</div>
        <div class="sb-user-role">Super Admin</div>
      </div>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <!-- TOPBAR -->
  <div class="topbar">
    <button class="icon-btn" id="menu-toggle" style="display:none">☰</button>
    <div>
      <div class="topbar-title" id="page-title">Dashboard</div>
      <div class="topbar-sub" id="page-sub">Visão geral do sistema Wowow</div>
    </div>
    <div class="topbar-right">
      <div class="search-wrap">
        <span class="search-ico">🔍</span>
        <input type="text" class="topbar-search" placeholder="Pesquisar…">
      </div>
      <div class="icon-btn" title="Notificações">🔔<span class="notif-dot"></span></div>
      <div class="icon-btn" title="Perfil">👑</div>
    </div>
  </div>

  <!-- CONTENT -->
  <div class="content">

    <!-- ── DASHBOARD ── -->
    <div class="page active" id="page-dashboard">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon" style="background:var(--blue-glow)">💰</div>
            <div class="stat-trend trend-up">↑ 18.4%</div>
          </div>
          <div class="stat-value" id="sv-receita">0</div>
          <div class="stat-label">Receita Total (Kz)</div>
          <div class="stat-bar"><div class="stat-bar-fill" style="width:72%;background:var(--blue)"></div></div>
        </div>
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon" style="background:var(--green-bg)">📦</div>
            <div class="stat-trend trend-up">↑ 9.2%</div>
          </div>
          <div class="stat-value" id="sv-pedidos">0</div>
          <div class="stat-label">Pedidos Hoje</div>
          <div class="stat-bar"><div class="stat-bar-fill" style="width:58%;background:var(--green)"></div></div>
        </div>
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon" style="background:var(--amber-bg)">👥</div>
            <div class="stat-trend trend-up">↑ 6.1%</div>
          </div>
          <div class="stat-value" id="sv-users">0</div>
          <div class="stat-label">Utilizadores Activos</div>
          <div class="stat-bar"><div class="stat-bar-fill" style="width:84%;background:var(--amber)"></div></div>
        </div>
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon" style="background:var(--purple-bg)">🏍️</div>
            <div class="stat-trend trend-down">↓ 2.3%</div>
          </div>
          <div class="stat-value" id="sv-estafetas">0</div>
          <div class="stat-label">Estafetas Online</div>
          <div class="stat-bar"><div class="stat-bar-fill" style="width:45%;background:var(--purple)"></div></div>
        </div>
      </div>

      <div class="charts-row">
        <div class="chart-card">
          <div class="chart-header">
            <div>
              <div class="chart-title">Compras por Mês</div>
              <div class="chart-sub">Últimos 6 meses · Kz</div>
            </div>
            <span class="pill pill-green">↑ 18%</span>
          </div>
          <div class="bar-chart" id="bar-chart"></div>
          <div style="display:flex;justify-content:space-between;margin-top:8px" id="bar-labels"></div>
        </div>
        <div class="chart-card">
          <div class="chart-header">
            <div>
              <div class="chart-title">Categorias de Compras</div>
              <div class="chart-sub">Distribuição por categoria</div>
            </div>
          </div>
          <div class="donut-wrap">
            <svg class="donut-svg" viewBox="0 0 120 120" width="120" height="120" id="donut-svg">
              <circle cx="60" cy="60" r="45" fill="none" stroke="var(--surface2)" stroke-width="18"/>
            </svg>
            <div class="donut-legend" id="donut-legend"></div>
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 360px;gap:16px">
        <div>
          <div class="section-header">
            <div><div class="section-title">Últimas Compras</div><div class="section-sub">Pedidos recentes da loja</div></div>
            <button class="btn btn-ghost btn-sm" onclick="showPage('compras')">Ver todas →</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>ID</th><th>Cliente</th><th>Produtos</th><th>Total</th><th>Estado</th><th></th></tr></thead>
              <tbody id="tb-compras-recent"></tbody>
            </table>
          </div>
        </div>
        <div>
          <div class="section-header">
            <div><div class="section-title">Actividade Recente</div><div class="section-sub">Eventos do sistema</div></div>
          </div>
          <div class="table-wrap" style="padding:0 4px">
            <div class="activity-feed" id="activity-feed"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- ── COMPRAS ── -->
    <div class="page" id="page-compras">
      <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
        <div class="stat-card"><div class="stat-top"><div class="stat-icon" style="background:var(--amber-bg)">⏳</div><span class="pill pill-amber">Aguarda</span></div><div class="stat-value">5</div><div class="stat-label">Pendentes</div></div>
        <div class="stat-card"><div class="stat-top"><div class="stat-icon" style="background:var(--blue-glow)">🔄</div><span class="pill pill-blue">Em curso</span></div><div class="stat-value">12</div><div class="stat-label">A processar</div></div>
        <div class="stat-card"><div class="stat-top"><div class="stat-icon" style="background:var(--green-bg)">✅</div><span class="pill pill-green">Entregue</span></div><div class="stat-value">87</div><div class="stat-label">Concluídas</div></div>
        <div class="stat-card"><div class="stat-top"><div class="stat-icon" style="background:var(--red-bg)">❌</div><span class="pill pill-red">Cancelado</span></div><div class="stat-value">3</div><div class="stat-label">Canceladas</div></div>
      </div>
      <div class="table-wrap">
        <div class="table-toolbar">
          <input type="text" class="filter-input" placeholder="🔍 Pesquisar compra…" style="width:200px">
          <select class="filter-select"><option>Todos os estados</option><option>Pendente</option><option>A processar</option><option>Entregue</option><option>Cancelado</option></select>
          <select class="filter-select"><option>Todas as zonas</option><option>Luanda Centro</option><option>Viana</option><option>Cacuaco</option><option>Talatona</option></select>
          <input type="date" class="filter-input">
          <button class="btn btn-primary btn-sm" style="margin-left:auto">⬇ Exportar CSV</button>
        </div>
        <table>
          <thead><tr><th>Código</th><th>Cliente</th><th>Produtos</th><th>Zona</th><th>Pagamento</th><th>Total</th><th>Data</th><th>Estado</th><th>Ações</th></tr></thead>
          <tbody id="tb-compras"></tbody>
        </table>
        <div class="table-foot">
          <span class="pg-info">Mostrando 1–10 de 107</span>
          <div class="pg-btns">
            <button class="pg-btn">‹</button>
            <button class="pg-btn active">1</button>
            <button class="pg-btn">2</button>
            <button class="pg-btn">3</button>
            <button class="pg-btn">›</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ── PEDIDOS ENTREGA ── -->
    <div class="page" id="page-pedidos">
      <div class="table-wrap">
        <div class="table-toolbar">
          <input type="text" class="filter-input" placeholder="🔍 Código do pedido…" style="width:200px">
          <select class="filter-select"><option>Todos</option><option>Em trânsito</option><option>Entregue</option><option>Pendente</option></select>
          <button class="btn btn-primary btn-sm" style="margin-left:auto" onclick="openModal('modal-pedido')">+ Novo Pedido</button>
        </div>
        <table>
          <thead><tr><th>Código</th><th>Cliente</th><th>Estafeta</th><th>Origem</th><th>Destino</th><th>Data</th><th>Estado</th><th>Ações</th></tr></thead>
          <tbody id="tb-pedidos"></tbody>
        </table>
        <div class="table-foot">
          <span class="pg-info">Mostrando 1–10 de 54</span>
          <div class="pg-btns"><button class="pg-btn">‹</button><button class="pg-btn active">1</button><button class="pg-btn">2</button><button class="pg-btn">›</button></div>
        </div>
      </div>
    </div>

    <!-- ── PRODUTOS ── -->
    <div class="page" id="page-produtos">
      <div class="section-header">
        <div><div class="section-title">Catálogo de Produtos</div><div class="section-sub">Gerir produtos disponíveis na loja</div></div>
        <button class="btn btn-primary" onclick="openModal('modal-produto')">+ Novo Produto</button>
      </div>
      <div class="table-wrap">
        <div class="table-toolbar">
          <input type="text" class="filter-input" placeholder="🔍 Nome do produto…" style="width:200px">
          <select class="filter-select"><option>Todas as categorias</option><option>Alimentos</option><option>Tecnologia</option><option>Vestuário</option><option>Casa</option><option>Beleza</option></select>
          <select class="filter-select"><option>Estado</option><option>Activo</option><option>Inactivo</option></select>
        </div>
        <table>
          <thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Stock</th><th>Avaliação</th><th>Vendas</th><th>Estado</th><th>Ações</th></tr></thead>
          <tbody id="tb-produtos"></tbody>
        </table>
        <div class="table-foot">
          <span class="pg-info">24 produtos</span>
          <div class="pg-btns"><button class="pg-btn active">1</button><button class="pg-btn">2</button></div>
        </div>
      </div>
    </div>

    <!-- ── UTILIZADORES ── -->
    <div class="page" id="page-utilizadores">
      <div class="section-header">
        <div><div class="section-title">Utilizadores Registados</div><div class="section-sub">Gestão de clientes e contas</div></div>
        <button class="btn btn-primary" onclick="openModal('modal-user')">+ Novo Utilizador</button>
      </div>
      <div class="table-wrap">
        <div class="table-toolbar">
          <input type="text" class="filter-input" placeholder="🔍 Nome ou email…" style="width:220px">
          <select class="filter-select"><option>Todos</option><option>Activo</option><option>Bloqueado</option></select>
          <select class="filter-select"><option>Todas as zonas</option><option>Luanda</option><option>Viana</option><option>Cacuaco</option></select>
        </div>
        <table>
          <thead><tr><th>Utilizador</th><th>Telefone</th><th>Zona</th><th>Compras</th><th>Total Gasto</th><th>Desde</th><th>Estado</th><th>Ações</th></tr></thead>
          <tbody id="tb-users"></tbody>
        </table>
        <div class="table-foot">
          <span class="pg-info">247 utilizadores</span>
          <div class="pg-btns"><button class="pg-btn active">1</button><button class="pg-btn">2</button><button class="pg-btn">3</button><button class="pg-btn">›</button></div>
        </div>
      </div>
    </div>

    <!-- ── ESTAFETAS ── -->
    <div class="page" id="page-estafetas">
      <div class="section-header">
        <div><div class="section-title">Gestão de Estafetas</div><div class="section-sub">Estafetas registados na plataforma</div></div>
        <button class="btn btn-primary" onclick="openModal('modal-estafeta')">+ Novo Estafeta</button>
      </div>
      <div class="table-wrap">
        <div class="table-toolbar">
          <input type="text" class="filter-input" placeholder="🔍 Nome ou matrícula…" style="width:220px">
          <select class="filter-select"><option>Todos</option><option>Online</option><option>Offline</option><option>Em entrega</option></select>
          <select class="filter-select"><option>Todas as zonas</option><option>Luanda Centro</option><option>Viana</option><option>Cacuaco</option></select>
        </div>
        <table>
          <thead><tr><th>Estafeta</th><th>Veículo</th><th>Zona</th><th>Entregas Hoje</th><th>Rating</th><th>Ganhos (Mês)</th><th>Estado</th><th>Ações</th></tr></thead>
          <tbody id="tb-estafetas"></tbody>
        </table>
        <div class="table-foot">
          <span class="pg-info">38 estafetas</span>
          <div class="pg-btns"><button class="pg-btn active">1</button><button class="pg-btn">2</button></div>
        </div>
      </div>
    </div>

    <!-- ── ADMINS ── -->
    <div class="page" id="page-admins">
      <div class="section-header">
        <div><div class="section-title">Administradores</div><div class="section-sub">Contas com acesso administrativo</div></div>
        <button class="btn btn-primary" onclick="openModal('modal-admin')">+ Novo Admin</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Admin</th><th>Nível</th><th>Área</th><th>Último Acesso</th><th>2FA</th><th>Estado</th><th>Ações</th></tr></thead>
          <tbody id="tb-admins"></tbody>
        </table>
      </div>
    </div>

    <!-- ── RELATÓRIOS ── -->
    <div class="page" id="page-relatorios">
      <div class="charts-row" style="grid-template-columns:repeat(2,1fr)">
        <div class="chart-card">
          <div class="chart-header"><div><div class="chart-title">Receita Mensal</div><div class="chart-sub">Jan–Jun 2026</div></div><span class="pill pill-green">↑ 22%</span></div>
          <div class="bar-chart" id="bar-receita"></div>
        </div>
        <div class="chart-card">
          <div class="chart-header"><div><div class="chart-title">Novos Utilizadores</div><div class="chart-sub">Por mês</div></div><span class="pill pill-blue">↑ 15%</span></div>
          <div class="bar-chart" id="bar-users"></div>
        </div>
      </div>
      <div class="charts-row" style="grid-template-columns:repeat(2,1fr)">
        <div class="chart-card">
          <div class="chart-header"><div><div class="chart-title">Métodos de Pagamento</div></div></div>
          <div class="mini-stats">
            <div class="mini-stat"><div class="mini-stat-val" style="color:var(--blue)">47%</div><div class="mini-stat-label">🏦 Multicaixa</div></div>
            <div class="mini-stat"><div class="mini-stat-val" style="color:var(--green)">31%</div><div class="mini-stat-label">🔄 Transferência</div></div>
            <div class="mini-stat"><div class="mini-stat-val" style="color:var(--amber)">15%</div><div class="mini-stat-label">💵 Dinheiro</div></div>
            <div class="mini-stat"><div class="mini-stat-val" style="color:var(--purple)">7%</div><div class="mini-stat-label">📱 Express</div></div>
          </div>
        </div>
        <div class="chart-card">
          <div class="chart-header"><div><div class="chart-title">Top Zonas de Entrega</div></div></div>
          <div id="zone-bars"></div>
        </div>
      </div>
      <div style="display:flex;gap:12px;margin-top:4px">
        <button class="btn btn-ghost">⬇ Relatório PDF</button>
        <button class="btn btn-ghost">⬇ Exportar Excel</button>
        <button class="btn btn-primary">📧 Enviar por Email</button>
      </div>
    </div>

    <!-- ── PERMISSÕES ── -->
    <div class="page" id="page-permissoes">
      <div class="section-header">
        <div><div class="section-title">Gestão de Permissões</div><div class="section-sub">Controlo de acesso por papel</div></div>
        <button class="btn btn-primary">💾 Guardar Alterações</button>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="table-wrap" style="padding:20px">
          <div class="section-title" style="margin-bottom:14px">🛡️ Super Admin</div>
          <div class="perm-grid" id="perm-superadmin"></div>
        </div>
        <div class="table-wrap" style="padding:20px">
          <div class="section-title" style="margin-bottom:14px">👤 Admin</div>
          <div class="perm-grid" id="perm-admin"></div>
        </div>
        <div class="table-wrap" style="padding:20px">
          <div class="section-title" style="margin-bottom:14px">🏍️ Estafeta</div>
          <div class="perm-grid" id="perm-estafeta"></div>
        </div>
        <div class="table-wrap" style="padding:20px">
          <div class="section-title" style="margin-bottom:14px">👥 Cliente</div>
          <div class="perm-grid" id="perm-cliente"></div>
        </div>
      </div>
    </div>

    <!-- ── DEFINIÇÕES ── -->
    <div class="page" id="page-definicoes">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="table-wrap" style="padding:24px">
          <div class="section-title" style="margin-bottom:16px">⚙️ Configurações Gerais</div>
          <div class="form-group"><label class="form-label">Nome da Plataforma</label><input class="form-input" value="Wowow — Entregas Angola"></div>
          <div class="form-group"><label class="form-label">Email de Suporte</label><input class="form-input" value="suporte@wowow.ao"></div>
          <div class="form-group"><label class="form-label">Telefone</label><input class="form-input" value="+244 923 000 000"></div>
          <div class="form-group"><label class="form-label">Taxa de Entrega Padrão (Kz)</label><input class="form-input" type="number" value="1500"></div>
          <div class="form-group"><label class="form-label">Taxa Expressa (Kz)</label><input class="form-input" type="number" value="3000"></div>
          <button class="btn btn-primary" style="margin-top:8px">💾 Guardar</button>
        </div>
        <div class="table-wrap" style="padding:24px">
          <div class="section-title" style="margin-bottom:16px">🔒 Segurança</div>
          <div style="display:flex;flex-direction:column;gap:14px">
            <div style="display:flex;align-items:center;justify-content:space-between">
              <div><div style="font-size:13px;color:var(--text)">Autenticação 2 Factores</div><div style="font-size:11px;color:var(--text3)">Obrigar 2FA para admins</div></div>
              <label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between">
              <div><div style="font-size:13px;color:var(--text)">Log de Auditoria</div><div style="font-size:11px;color:var(--text3)">Registar todas as acções</div></div>
              <label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between">
              <div><div style="font-size:13px;color:var(--text)">Modo Manutenção</div><div style="font-size:11px;color:var(--text3)">Desactivar plataforma</div></div>
              <label class="toggle"><input type="checkbox"><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between">
              <div><div style="font-size:13px;color:var(--text)">Notificações SMS</div><div style="font-size:11px;color:var(--text3)">Enviar SMS aos clientes</div></div>
              <label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between">
              <div><div style="font-size:13px;color:var(--text)">Registo Público</div><div style="font-size:11px;color:var(--text3)">Permitir novos registos</div></div>
              <label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /content -->
</div><!-- /main -->

<!-- MODALS -->
<div class="modal-overlay" id="modal-user">
  <div class="modal">
    <div class="modal-head"><h3>👤 Novo Utilizador</h3><button class="modal-close-btn" onclick="closeModal('modal-user')">✕</button></div>
    <div class="modal-body">
      <div class="form-row"><div class="form-group"><label class="form-label">Nome</label><input class="form-input" placeholder="Nome completo"></div><div class="form-group"><label class="form-label">Apelido</label><input class="form-input" placeholder="Apelido"></div></div>
      <div class="form-group"><label class="form-label">Email</label><input class="form-input" placeholder="email@exemplo.ao" type="email"></div>
      <div class="form-group"><label class="form-label">Telefone</label><input class="form-input" placeholder="+244 9XX XXX XXX"></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Zona</label><select class="form-select"><option>Luanda Centro</option><option>Viana</option><option>Cacuaco</option><option>Talatona</option></select></div><div class="form-group"><label class="form-label">Estado</label><select class="form-select"><option>Activo</option><option>Bloqueado</option></select></div></div>
      <div class="form-group"><label class="form-label">Senha temporária</label><input class="form-input" type="password" placeholder="Mínimo 8 caracteres"></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal('modal-user')">Cancelar</button><button class="btn btn-primary" onclick="saveAndClose('modal-user')">Criar Utilizador</button></div>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modal-estafeta">
  <div class="modal">
    <div class="modal-head"><h3>🏍️ Novo Estafeta</h3><button class="modal-close-btn" onclick="closeModal('modal-estafeta')">✕</button></div>
    <div class="modal-body">
      <div class="form-row"><div class="form-group"><label class="form-label">Nome</label><input class="form-input" placeholder="Nome completo"></div><div class="form-group"><label class="form-label">Telefone</label><input class="form-input" placeholder="+244 9XX XXX XXX"></div></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Tipo de Veículo</label><select class="form-select"><option>🏍️ Mota</option><option>🚗 Carro</option><option>🚲 Bicicleta</option></select></div><div class="form-group"><label class="form-label">Matrícula</label><input class="form-input" placeholder="LD-00-00-AA"></div></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Zona Principal</label><select class="form-select"><option>Luanda Centro</option><option>Viana</option><option>Cacuaco</option><option>Talatona</option></select></div><div class="form-group"><label class="form-label">BI / NIF</label><input class="form-input" placeholder="Nº documento"></div></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal('modal-estafeta')">Cancelar</button><button class="btn btn-primary" onclick="saveAndClose('modal-estafeta')">Registar Estafeta</button></div>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modal-admin">
  <div class="modal">
    <div class="modal-head"><h3>🛡️ Novo Administrador</h3><button class="modal-close-btn" onclick="closeModal('modal-admin')">✕</button></div>
    <div class="modal-body">
      <div class="form-group"><label class="form-label">Nome Completo</label><input class="form-input" placeholder="Nome do administrador"></div>
      <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" placeholder="admin@wowow.ao"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Nível</label><select class="form-select"><option>Admin</option><option>Super Admin</option></select></div>
        <div class="form-group"><label class="form-label">Área</label><select class="form-select"><option>Operações</option><option>Financeiro</option><option>Suporte</option><option>Marketing</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Permissões</label>
        <div style="display:flex;flex-direction:column;gap:8px;margin-top:4px">
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text2);cursor:pointer"><input type="checkbox" checked> Gerir Compras e Pedidos</label>
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text2);cursor:pointer"><input type="checkbox" checked> Gerir Utilizadores</label>
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text2);cursor:pointer"><input type="checkbox"> Gerir Estafetas</label>
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text2);cursor:pointer"><input type="checkbox"> Ver Relatórios Financeiros</label>
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text2);cursor:pointer"><input type="checkbox"> Alterar Definições do Sistema</label>
        </div>
      </div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal('modal-admin')">Cancelar</button><button class="btn btn-primary" onclick="saveAndClose('modal-admin')">Criar Admin</button></div>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modal-produto">
  <div class="modal">
    <div class="modal-head"><h3>🏷️ Novo Produto</h3><button class="modal-close-btn" onclick="closeModal('modal-produto')">✕</button></div>
    <div class="modal-body">
      <div class="form-group"><label class="form-label">Nome do Produto</label><input class="form-input" placeholder="Ex: Smartphone Samsung A54"></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Categoria</label><select class="form-select"><option>Alimentos</option><option>Tecnologia</option><option>Vestuário</option><option>Casa</option><option>Beleza</option></select></div><div class="form-group"><label class="form-label">Emoji / Ícone</label><input class="form-input" placeholder="Ex: 📱"></div></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Preço (Kz)</label><input class="form-input" type="number" placeholder="0"></div><div class="form-group"><label class="form-label">Preço Antigo (Kz)</label><input class="form-input" type="number" placeholder="0 (opcional)"></div></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Stock</label><input class="form-input" type="number" placeholder="Unidades disponíveis"></div><div class="form-group"><label class="form-label">Badge</label><select class="form-select"><option value="">Nenhum</option><option>Novo</option><option>Popular</option><option>Sale</option></select></div></div>
      <div class="form-group"><label class="form-label">Descrição</label><input class="form-input" placeholder="Breve descrição do produto"></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal('modal-produto')">Cancelar</button><button class="btn btn-primary" onclick="saveAndClose('modal-produto')">Adicionar Produto</button></div>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modal-pedido">
  <div class="modal">
    <div class="modal-head"><h3>📦 Novo Pedido de Entrega</h3><button class="modal-close-btn" onclick="closeModal('modal-pedido')">✕</button></div>
    <div class="modal-body">
      <div class="form-row"><div class="form-group"><label class="form-label">Cliente</label><input class="form-input" placeholder="Nome do cliente"></div><div class="form-group"><label class="form-label">Telefone</label><input class="form-input" placeholder="+244 9XX XXX XXX"></div></div>
      <div class="form-group"><label class="form-label">Morada de Origem</label><input class="form-input" placeholder="Onde recolher"></div>
      <div class="form-group"><label class="form-label">Morada de Destino</label><input class="form-input" placeholder="Onde entregar"></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Estafeta</label><select class="form-select"><option>Auto-atribuir</option><option>Miguel Santos</option><option>Domingos Lopes</option><option>Ana Paulo</option></select></div><div class="form-group"><label class="form-label">Tipo</label><select class="form-select"><option>Standard</option><option>Expresso</option><option>Noturno</option></select></div></div>
      <div class="modal-actions"><button class="btn btn-ghost" onclick="closeModal('modal-pedido')">Cancelar</button><button class="btn btn-primary" onclick="saveAndClose('modal-pedido')">Criar Pedido</button></div>
    </div>
  </div>
</div>

<div class="toast-container" id="toast-container"></div>

<script>
// ── DATA ──────────────────────────────────────────────────
const COMPRAS = [
  {id:'WW-A1F2G3',cliente:'Maria Esperança',tel:'+244 923 111 222',zona:'Talatona',produtos:'Smartphone + Auriculares',total:107000,pay:'Multicaixa',data:'2026-06-10',estado:'Pendente'},
  {id:'WW-B4C5D6',cliente:'João Manuel',tel:'+244 924 333 444',zona:'Viana',produtos:'Café + Mel + Frutas',total:10200,pay:'Dinheiro',data:'2026-06-10',estado:'A processar'},
  {id:'WW-E7F8G9',cliente:'Ana Luísa',tel:'+244 925 555 666',zona:'Luanda Centro',produtos:'Vestido Capulana',total:7500,pay:'Transferência',data:'2026-06-09',estado:'Entregue'},
  {id:'WW-H1I2J3',cliente:'Pedro Ferreira',tel:'+244 926 777 888',zona:'Cacuaco',produtos:'Power Bank + Teclado',total:27000,pay:'Express',data:'2026-06-09',estado:'Entregue'},
  {id:'WW-K4L5M6',cliente:'Sofia Cardoso',tel:'+244 927 999 000',zona:'Belas',produtos:'Kit Skincare',total:12500,pay:'Multicaixa',data:'2026-06-08',estado:'Cancelado'},
  {id:'WW-N7O8P9',cliente:'António Silva',tel:'+244 928 111 333',zona:'Talatona',produtos:'Perfume L\'eau',total:18000,pay:'Transferência',data:'2026-06-08',estado:'Entregue'},
  {id:'WW-Q1R2S3',cliente:'Clara Neto',tel:'+244 929 444 555',zona:'Luanda Centro',produtos:'Ghd + Paleta',total:43000,pay:'Multicaixa',data:'2026-06-07',estado:'A processar'},
  {id:'WW-T4U5V6',cliente:'Miguel Brito',tel:'+244 921 666 777',zona:'Viana',produtos:'Quadro Decorativo',total:11000,pay:'Dinheiro',data:'2026-06-07',estado:'Entregue'},
];

const PEDIDOS = [
  {id:'PD-001',cliente:'Maria Esperança',estafeta:'Miguel Santos',origem:'Loja Central, Luanda',destino:'Talatona, R. 25',data:'2026-06-10',estado:'Em trânsito'},
  {id:'PD-002',cliente:'João Manuel',estafeta:'Domingos Lopes',origem:'Armazém Norte',destino:'Viana, Km 18',data:'2026-06-10',estado:'Pendente'},
  {id:'PD-003',cliente:'Ana Luísa',estafeta:'Ana Paulo',origem:'Loja Central, Luanda',destino:'Av. 1° Congresso',data:'2026-06-09',estado:'Entregue'},
  {id:'PD-004',cliente:'Pedro Ferreira',estafeta:'Miguel Santos',origem:'Armazém Norte',destino:'Cacuaco, B. Operário',data:'2026-06-09',estado:'Entregue'},
];

const USERS = [
  {nome:'Maria Esperança',email:'maria.e@gmail.com',tel:'+244 923 111 222',zona:'Talatona',compras:12,gasto:245000,desde:'Jan 2026',estado:'Activo',color:'#4F8EF7'},
  {nome:'João Manuel',email:'joao.m@hotmail.com',tel:'+244 924 333 444',zona:'Viana',compras:7,gasto:89000,desde:'Mar 2026',estado:'Activo',color:'#22D07A'},
  {nome:'Ana Luísa',email:'ana.luisa@gmail.com',tel:'+244 925 555 666',zona:'Luanda Centro',compras:23,gasto:412000,desde:'Nov 2025',estado:'Activo',color:'#F5A623'},
  {nome:'Pedro Ferreira',email:'pedro.f@yahoo.com',tel:'+244 926 777 888',zona:'Cacuaco',compras:4,gasto:54000,desde:'Abr 2026',estado:'Bloqueado',color:'#EF5350'},
  {nome:'Sofia Cardoso',email:'sofia.c@gmail.com',tel:'+244 927 999 000',zona:'Belas',compras:9,gasto:175000,desde:'Dez 2025',estado:'Activo',color:'#A78BFA'},
];

const ESTAFETAS = [
  {nome:'Miguel Santos',veiculo:'🏍️ Mota',matricula:'LD-12-34-AA',zona:'Luanda Centro',entregas:8,rating:4.9,ganhos:85000,estado:'Em entrega'},
  {nome:'Domingos Lopes',veiculo:'🏍️ Mota',matricula:'LD-56-78-BB',zona:'Viana',entregas:5,rating:4.7,ganhos:62000,estado:'Online'},
  {nome:'Ana Paulo',veiculo:'🚗 Carro',matricula:'LD-90-12-CC',zona:'Talatona',entregas:11,rating:4.8,ganhos:110000,estado:'Em entrega'},
  {nome:'Carlos Bento',veiculo:'🏍️ Mota',matricula:'LD-34-56-DD',zona:'Cacuaco',entregas:0,rating:4.5,ganhos:41000,estado:'Offline'},
];

const ADMINS = [
  {nome:'Carlos Mendes',email:'carlos@wowow.ao',nivel:'Super Admin',area:'Sistema',acesso:'Agora',twofa:true,estado:'Activo'},
  {nome:'Rosa Teixeira',email:'rosa@wowow.ao',nivel:'Admin',area:'Operações',acesso:'Há 2h',twofa:true,estado:'Activo'},
  {nome:'David Neto',email:'david@wowow.ao',nivel:'Admin',area:'Financeiro',acesso:'Ontem',twofa:false,estado:'Activo'},
];

const PRODUTOS_ADMIN = [
  {nome:'🍎 Cesta de Frutas Premium',cat:'Alimentos',preco:4500,stock:18,rating:4.8,vendas:32,estado:'Activo'},
  {nome:'📱 Smartphone Xiaomi 13T',cat:'Tecnologia',preco:85000,stock:7,rating:4.6,vendas:87,estado:'Activo'},
  {nome:'👗 Vestido Capulana',cat:'Vestuário',preco:7500,stock:24,rating:4.9,vendas:38,estado:'Activo'},
  {nome:'☕ Café Angolano Premium',cat:'Alimentos',preco:3200,stock:45,rating:4.9,vendas:56,estado:'Activo'},
  {nome:'🎧 Auriculares Bluetooth JBL',cat:'Tecnologia',preco:22000,stock:12,rating:4.7,vendas:43,estado:'Activo'},
  {nome:'💇 Chapinha Ghd Gold',cat:'Beleza',preco:35000,stock:3,rating:4.9,vendas:61,estado:'Activo'},
  {nome:'🖼️ Quadro Decorativo Angola',cat:'Casa',preco:11000,stock:0,rating:4.8,vendas:33,estado:'Inactivo'},
];

const ACTIVITY = [
  {icon:'🛒',color:'var(--blue-glow)',text:'<strong>Maria Esperança</strong> fez uma compra de <strong>107.000 Kz</strong>',time:'Há 5 min'},
  {icon:'🏍️',color:'var(--green-bg)',text:'<strong>Miguel Santos</strong> aceitou pedido <strong>PD-001</strong>',time:'Há 12 min'},
  {icon:'✅',color:'var(--green-bg)',text:'Pedido <strong>PD-003</strong> entregue com sucesso',time:'Há 28 min'},
  {icon:'👤',color:'var(--purple-bg)',text:'Novo utilizador registado: <strong>Luís Baptista</strong>',time:'Há 41 min'},
  {icon:'⚠️',color:'var(--amber-bg)',text:'Stock baixo: <strong>Ghd Gold</strong> — apenas 3 unidades',time:'Há 1h'},
  {icon:'❌',color:'var(--red-bg)',text:'Compra <strong>WW-K4L5M6</strong> cancelada por Sofia',time:'Há 2h'},
];

const PERMS = {
  superadmin:['Ver Dashboard','Gerir Compras','Gerir Pedidos','Gerir Produtos','Gerir Utilizadores','Gerir Estafetas','Gerir Admins','Ver Relatórios','Permissões','Definições do Sistema'],
  admin:['Ver Dashboard','Gerir Compras','Gerir Pedidos','Gerir Produtos','Gerir Utilizadores','Gerir Estafetas','Ver Relatórios'],
  estafeta:['Ver Pedidos Atribuídos','Actualizar Estado Entrega','Ver Perfil','Ver Ganhos'],
  cliente:['Fazer Compras','Ver Histórico','Rastrear Pedido','Editar Perfil'],
};

const ESTADO_PILL = {
  'Pendente':'pill-amber','A processar':'pill-blue','Entregue':'pill-green','Cancelado':'pill-red',
  'Em trânsito':'pill-blue','Em entrega':'pill-blue','Online':'pill-green','Offline':'pill-red','Activo':'pill-green','Bloqueado':'pill-red',
};
const fmt = n => n.toLocaleString('pt-AO') + ' Kz';
const pill = (s) => `<span class="pill ${ESTADO_PILL[s]||'pill-blue'}">${s}</span>`;

// ── RENDER TABLES ─────────────────────────────────────────
function renderCompras(){
  document.getElementById('tb-compras-recent').innerHTML = COMPRAS.slice(0,5).map(c=>`
    <tr><td class="td-mono">${c.id}</td>
    <td class="td-main">${c.cliente}</td>
    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${c.produtos}</td>
    <td>${fmt(c.total)}</td>
    <td>${pill(c.estado)}</td>
    <td><button class="btn btn-ghost btn-sm" onclick="toast('A abrir detalhes de '+' ${c.id}','📦')">Ver</button></td></tr>
  `).join('');

  document.getElementById('tb-compras').innerHTML = COMPRAS.map(c=>`
    <tr>
      <td class="td-mono">${c.id}</td>
      <td><div class="td-main">${c.cliente}</div><div style="font-size:11px;color:var(--text3)">${c.tel}</div></td>
      <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px">${c.produtos}</td>
      <td>${c.zona}</td>
      <td><span style="font-size:12px">${c.pay}</span></td>
      <td style="font-weight:600;color:var(--text)">${fmt(c.total)}</td>
      <td style="font-size:12px;font-family:var(--mono)">${c.data}</td>
      <td>${pill(c.estado)}</td>
      <td><div class="td-actions">
        <button class="action-btn" title="Ver" onclick="toast('Detalhes: ${c.id}','📦')">👁</button>
        <button class="action-btn" title="Editar" onclick="toast('Editando ${c.id}','✏️')">✏️</button>
        <button class="action-btn del" title="Cancelar" onclick="toast('${c.id} cancelado','❌')">✕</button>
      </div></td>
    </tr>
  `).join('');
}

function renderPedidos(){
  document.getElementById('tb-pedidos').innerHTML = PEDIDOS.map(p=>`
    <tr>
      <td class="td-mono">${p.id}</td>
      <td class="td-main">${p.cliente}</td>
      <td>${p.estafeta}</td>
      <td style="font-size:12px">${p.origem}</td>
      <td style="font-size:12px">${p.destino}</td>
      <td style="font-size:12px;font-family:var(--mono)">${p.data}</td>
      <td>${pill(p.estado)}</td>
      <td><div class="td-actions">
        <button class="action-btn" onclick="toast('Mapa: ${p.id}','🗺️')">🗺️</button>
        <button class="action-btn" onclick="toast('Editando ${p.id}','✏️')">✏️</button>
      </div></td>
    </tr>
  `).join('');
}

function renderProdutos(){
  document.getElementById('tb-produtos').innerHTML = PRODUTOS_ADMIN.map(p=>`
    <tr>
      <td class="td-main">${p.nome}</td>
      <td><span class="pill pill-blue">${p.cat}</span></td>
      <td style="font-weight:600">${fmt(p.preco)}</td>
      <td style="color:${p.stock===0?'var(--red)':p.stock<5?'var(--amber)':'var(--green)'};font-weight:600">${p.stock===0?'Esgotado':p.stock+' un.'}</td>
      <td>⭐ ${p.rating}</td>
      <td>${p.vendas}</td>
      <td>${pill(p.estado)}</td>
      <td><div class="td-actions">
        <button class="action-btn" onclick="toast('Editando: ${p.nome.replace(/['"]/g,'')}','✏️')">✏️</button>
        <button class="action-btn del" onclick="toast('Produto removido','🗑️')">🗑</button>
      </div></td>
    </tr>
  `).join('');
}

function renderUsers(){
  document.getElementById('tb-users').innerHTML = USERS.map(u=>`
    <tr>
      <td><div class="user-cell"><div class="user-avatar" style="background:${u.color}20;color:${u.color}">${u.nome[0]}</div><div class="user-info"><div class="user-name">${u.nome}</div><div class="user-email">${u.email}</div></div></div></td>
      <td style="font-size:12px">${u.tel}</td>
      <td>${u.zona}</td>
      <td style="font-weight:600">${u.compras}</td>
      <td style="font-weight:600;color:var(--green)">${fmt(u.gasto)}</td>
      <td style="font-size:12px;color:var(--text3)">${u.desde}</td>
      <td>${pill(u.estado)}</td>
      <td><div class="td-actions">
        <button class="action-btn" onclick="toast('Ver perfil de ${u.nome}','👤')">👁</button>
        <button class="action-btn" onclick="toast('Editando ${u.nome}','✏️')">✏️</button>
        <button class="action-btn del" onclick="toast('${u.nome} bloqueado','🔒')">🚫</button>
      </div></td>
    </tr>
  `).join('');
}

function renderEstafetas(){
  document.getElementById('tb-estafetas').innerHTML = ESTAFETAS.map(e=>`
    <tr>
      <td><div class="user-cell"><div class="user-avatar" style="background:var(--amber-bg);color:var(--amber)">${e.nome[0]}</div><div class="user-info"><div class="user-name">${e.nome}</div><div class="user-email">${e.matricula}</div></div></div></td>
      <td>${e.veiculo}</td>
      <td>${e.zona}</td>
      <td style="font-weight:600">${e.entregas}</td>
      <td>⭐ ${e.rating}</td>
      <td style="font-weight:600;color:var(--green)">${fmt(e.ganhos)}</td>
      <td>${pill(e.estado)}</td>
      <td><div class="td-actions">
        <button class="action-btn" onclick="toast('Ver ${e.nome}','🏍️')">👁</button>
        <button class="action-btn del" onclick="toast('${e.nome} suspenso','🚫')">🚫</button>
      </div></td>
    </tr>
  `).join('');
}

function renderAdmins(){
  document.getElementById('tb-admins').innerHTML = ADMINS.map(a=>`
    <tr>
      <td><div class="user-cell"><div class="user-avatar" style="background:var(--blue-glow);color:var(--blue)">${a.nome[0]}</div><div class="user-info"><div class="user-name">${a.nome}</div><div class="user-email">${a.email}</div></div></div></td>
      <td><span class="pill ${a.nivel==='Super Admin'?'pill-purple':'pill-blue'}">${a.nivel}</span></td>
      <td>${a.area}</td>
      <td style="font-size:12px;color:var(--text3)">${a.acesso}</td>
      <td><span class="pill ${a.twofa?'pill-green':'pill-red'}">${a.twofa?'✓ Activo':'✗ Inactivo'}</span></td>
      <td>${pill(a.estado)}</td>
      <td><div class="td-actions">
        <button class="action-btn" onclick="toast('Editando ${a.nome}','✏️')">✏️</button>
        <button class="action-btn del" onclick="toast('${a.nome} suspenso','🚫')">🚫</button>
      </div></td>
    </tr>
  `).join('');
}

function renderActivity(){
  document.getElementById('activity-feed').innerHTML = ACTIVITY.map(a=>`
    <div class="activity-item">
      <div class="activity-dot" style="background:${a.color}">${a.icon}</div>
      <div class="activity-body">
        <div class="activity-text">${a.text}</div>
        <div class="activity-time">${a.time}</div>
      </div>
    </div>
  `).join('');
}

function renderPermissions(){
  Object.entries(PERMS).forEach(([role,perms])=>{
    const el = document.getElementById('perm-'+role);
    if(!el) return;
    el.innerHTML = perms.map(p=>`
      <div class="perm-item">
        <span class="perm-label">✓ ${p}</span>
        <label class="toggle" style="transform:scale(0.8)">
          <input type="checkbox" checked>
          <div class="toggle-track"></div>
          <div class="toggle-thumb"></div>
        </label>
      </div>
    `).join('');
  });
}

// ── CHARTS ────────────────────────────────────────────────
function renderBarChart(id, data, color){
  const el = document.getElementById(id);
  if(!el) return;
  const max = Math.max(...data.map(d=>d.v));
  el.innerHTML = data.map(d=>{
    const h = Math.round((d.v/max)*120);
    return `<div class="bar-col">
      <div class="bar" style="height:${h}px;background:${color};position:relative">
        <span class="bar-val">${d.v>1000?(d.v/1000).toFixed(0)+'K':d.v}</span>
      </div>
      <span class="bar-label">${d.l}</span>
    </div>`;
  }).join('');
}

function renderDonut(){
  const cats = [
    {l:'Tecnologia',v:38,c:'#4F8EF7'},{l:'Alimentos',v:24,c:'#22D07A'},
    {l:'Vestuário',v:20,c:'#F5A623'},{l:'Beleza',v:11,c:'#A78BFA'},{l:'Casa',v:7,c:'#EF5350'},
  ];
  const total = cats.reduce((a,c)=>a+c.v,0);
  const R=45, cx=60, cy=60;
  let offset=0;
  const svg = document.getElementById('donut-svg');
  const segs = cats.map(cat=>{
    const pct = cat.v/total;
    const len = pct * 2*Math.PI*R;
    const seg = `<circle cx="${cx}" cy="${cy}" r="${R}" fill="none" stroke="${cat.c}" stroke-width="18"
      stroke-dasharray="${len} ${2*Math.PI*R}" stroke-dashoffset="${-offset}" transform="rotate(-90 ${cx} ${cy})"/>`;
    offset += len;
    return seg;
  }).join('');
  svg.innerHTML = `<circle cx="${cx}" cy="${cy}" r="${R}" fill="none" stroke="var(--surface2)" stroke-width="18"/>` + segs;

  document.getElementById('donut-legend').innerHTML = cats.map(c=>`
    <div class="legend-item">
      <div class="legend-dot" style="background:${c.c}"></div>
      <span class="legend-label">${c.l}</span>
      <span class="legend-val">${c.v}%</span>
    </div>
  `).join('');
}

function renderZoneBars(){
  const zones=[{l:'Talatona',v:31},{l:'Luanda Ctr',v:27},{l:'Viana',v:22},{l:'Cacuaco',v:14},{l:'Belas',v:6}];
  const max = zones[0].v;
  document.getElementById('zone-bars').innerHTML = zones.map(z=>`
    <div style="margin-bottom:10px">
      <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text2);margin-bottom:4px">
        <span>${z.l}</span><span style="font-family:var(--mono)">${z.v}%</span>
      </div>
      <div style="height:6px;background:var(--surface2);border-radius:3px;overflow:hidden">
        <div style="height:100%;width:${z.v/max*100}%;background:var(--blue);border-radius:3px;transition:width 1s"></div>
      </div>
    </div>
  `).join('');
}

// ── NAVIGATION ────────────────────────────────────────────
const PAGE_INFO = {
  dashboard:{title:'Dashboard',sub:'Visão geral do sistema Wowow'},
  compras:{title:'Gestão de Compras',sub:'Todas as compras da loja online'},
  pedidos:{title:'Pedidos de Entrega',sub:'Gestão e rastreamento de entregas'},
  produtos:{title:'Catálogo de Produtos',sub:'Gerir produtos disponíveis na loja'},
  utilizadores:{title:'Utilizadores',sub:'Clientes registados na plataforma'},
  estafetas:{title:'Estafetas',sub:'Gerir equipa de entregadores'},
  admins:{title:'Administradores',sub:'Contas de administração'},
  relatorios:{title:'Relatórios & Analytics',sub:'Métricas e estatísticas do sistema'},
  permissoes:{title:'Gestão de Permissões',sub:'Controlo de acesso por papel'},
  definicoes:{title:'Definições do Sistema',sub:'Configurações gerais da plataforma'},
};

function showPage(id){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.getElementById('page-'+id).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  document.querySelector(`.nav-item[data-page="${id}"]`).classList.add('active');
  const info = PAGE_INFO[id];
  if(info){ document.getElementById('page-title').textContent=info.title; document.getElementById('page-sub').textContent=info.sub; }
}

document.querySelectorAll('.nav-item').forEach(item=>{
  item.addEventListener('click', e=>{ e.preventDefault(); showPage(item.dataset.page); });
});

// ── SIDEBAR COLLAPSE ──────────────────────────────────────
let collapsed = false;
document.getElementById('sb-collapse').addEventListener('click', ()=>{
  collapsed = !collapsed;
  document.getElementById('sidebar').classList.toggle('collapsed', collapsed);
  document.getElementById('sb-collapse').textContent = collapsed ? '▶' : '◀';
});

// ── MODAL ─────────────────────────────────────────────────
function openModal(id){ document.getElementById(id).classList.add('open'); }
function closeModal(id){ document.getElementById(id).classList.remove('open'); }
function saveAndClose(id){ toast('Guardado com sucesso!','✅'); closeModal(id); }
document.querySelectorAll('.modal-overlay').forEach(o=>{ o.addEventListener('click', e=>{ if(e.target===o) o.classList.remove('open'); }); });

// ── TOAST ─────────────────────────────────────────────────
function toast(msg, icon='✅'){
  const el = document.createElement('div');
  el.className='toast';
  el.innerHTML=`<span>${icon}</span>${msg}`;
  document.getElementById('toast-container').appendChild(el);
  requestAnimationFrame(()=>requestAnimationFrame(()=>el.classList.add('show')));
  setTimeout(()=>{ el.classList.remove('show'); setTimeout(()=>el.remove(),300); }, 2500);
}

// ── ANIMATE NUMBERS ───────────────────────────────────────
function animateNum(id, target, suffix=''){
  const el = document.getElementById(id);
  if(!el) return;
  let cur=0; const step=target/40;
  const t=setInterval(()=>{ cur=Math.min(cur+step,target); el.textContent=Math.floor(cur).toLocaleString('pt-AO')+suffix; if(cur>=target)clearInterval(t); },30);
}

// ── INIT ──────────────────────────────────────────────────
renderCompras();
renderPedidos();
renderProdutos();
renderUsers();
renderEstafetas();
renderAdmins();
renderActivity();
renderPermissions();
renderBarChart('bar-chart',[{l:'Jan',v:42},{l:'Fev',v:58},{l:'Mar',v:51},{l:'Abr',v:67},{l:'Mai',v:83},{l:'Jun',v:95}],'var(--blue)');
renderBarChart('bar-receita',[{l:'Jan',v:4200000},{l:'Fev',v:5800000},{l:'Mar',v:5100000},{l:'Abr',v:6700000},{l:'Mai',v:8300000},{l:'Jun',v:9500000}],'var(--green)');
renderBarChart('bar-users',[{l:'Jan',v:24},{l:'Fev',v:31},{l:'Mar',v:28},{l:'Abr',v:42},{l:'Mai',v:38},{l:'Jun',v:47}],'var(--purple)');
renderDonut();
renderZoneBars();
setTimeout(()=>{
  animateNum('sv-receita',9547000);
  animateNum('sv-pedidos',47);
  animateNum('sv-users',247);
  animateNum('sv-estafetas',14);
},300);

// ── AUTH DISPLAY ──────────────────────────────────────────
(function(){
  const user = (() => { try { return JSON.parse(localStorage.getItem('wowow_user')||'null'); } catch(e){ return null; } })();
  if(!user || (user.role!=='superadmin' && user.role!=='admin')){
    // Not logged in as admin — redirect
    // (In production, middleware handles this; here we just show a warning)
    // Uncomment to enforce: window.location.href='login.html';
  }
  if(user){
    const nameEl = document.querySelector('.sb-user-name');
    const roleEl = document.querySelector('.sb-user-role');
    if(nameEl) nameEl.textContent = user.name;
    if(roleEl) roleEl.textContent = user.role==='superadmin' ? 'Super Admin' : 'Admin';
    // Add logout button after user info
    const footer = document.querySelector('.sb-footer');
    if(footer){
      const logoutBtn = document.createElement('button');
      logoutBtn.textContent = '🚪 Sair';
      logoutBtn.style.cssText = 'width:100%;height:34px;margin-top:6px;background:var(--red-bg);border:1px solid rgba(220,38,38,0.15);border-radius:8px;font-size:12px;font-weight:600;color:var(--red);cursor:pointer;font-family:var(--font)';
      logoutBtn.onclick = ()=>{ localStorage.removeItem('wowow_user'); window.location.href='login.html'; };
      footer.appendChild(logoutBtn);
    }
  }
})();
</script>
</body>
</html>

