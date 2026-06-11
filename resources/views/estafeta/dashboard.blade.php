<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wowow — Painel Estafeta</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#FFFFFF;--bg2:#F7F8FC;--bg3:#F0F2FA;--surface:#FFFFFF;--surface2:#F4F6FB;
  --border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);
  --text:#0A0E1A;--text2:#4A5068;--text3:#8B93B0;
  --blue:#4F8EF7;--blue-dark:#2563EB;--blue-glow:rgba(79,142,247,0.15);
  --green:#22D07A;--green-bg:rgba(34,208,122,0.10);
  --amber:#F5A623;--amber-bg:rgba(245,166,35,0.10);
  --red:#EF5350;--red-bg:rgba(239,83,80,0.10);
  --r:10px;--r2:16px;
  --font:'DM Sans',sans-serif;--mono:'DM Mono',monospace;
  --shadow:0 4px 24px rgba(0,0,0,0.3);
}
html,body{height:100%;overflow-x:hidden}
body{font-family:var(--font);color:var(--text);background:var(--bg);font-size:14px}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:100;background:var(--bg2);border-bottom:1px solid var(--border);height:62px;display:flex;align-items:center;padding:0 20px;gap:16px}
.logo{font-family:'DM Sans',sans-serif;font-size:20px;font-weight:700;color:var(--blue);text-decoration:none;letter-spacing:-0.3px}
.logo span{color:var(--amber)}
.nav-right{margin-left:auto;display:flex;align-items:center;gap:12px}
.estafeta-badge{display:flex;align-items:center;gap:8px;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:6px 12px}
.badge-avatar{width:28px;height:28px;border-radius:8px;background:var(--amber-bg);color:var(--amber);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700}
.badge-name{font-size:13px;font-weight:600;color:var(--text)}
.badge-role{font-size:10px;color:var(--amber);font-weight:500}
.status-toggle{display:flex;align-items:center;gap:8px;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:6px 12px;cursor:pointer;font-size:13px;font-weight:600;transition:all 0.2s}
.status-dot{width:8px;height:8px;border-radius:50%;background:var(--green);box-shadow:0 0 8px var(--green)}
.status-dot.offline{background:var(--text3);box-shadow:none}
.icon-btn{width:36px;height:36px;background:var(--surface);border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:15px;color:var(--text2);transition:all 0.15s;position:relative}
.icon-btn:hover{background:var(--surface2);color:var(--text)}
.notif-dot{position:absolute;top:6px;right:6px;width:7px;height:7px;background:var(--red);border-radius:50%;border:1.5px solid var(--bg2)}

/* MAIN */
.main{max-width:1100px;margin:0 auto;padding:82px 20px 40px}

/* STATS */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r2);padding:18px;transition:border-color 0.15s}
.stat:hover{border-color:var(--border2)}
.stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px}
.stat-val{font-size:26px;font-weight:700;color:var(--text);font-family:var(--mono);letter-spacing:-1px}
.stat-label{font-size:12px;color:var(--text3);margin-top:3px}
.stat-trend{font-size:11px;font-weight:600;margin-top:6px}
.up{color:var(--green)}.down{color:var(--red)}

/* SECÇÕES */
.section-row{display:grid;grid-template-columns:1fr 340px;gap:18px;margin-bottom:24px}
.card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r2);overflow:hidden}
.card-head{padding:16px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:14px;font-weight:700;color:var(--text)}
.card-sub{font-size:11px;color:var(--text3);margin-top:2px}
.pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:600}
.pill-green{background:var(--green-bg);color:var(--green)}
.pill-amber{background:var(--amber-bg);color:var(--amber)}
.pill-red{background:var(--red-bg);color:var(--red)}
.pill-blue{background:var(--blue-glow);color:var(--blue)}
.pill-gray{background:var(--surface2);color:var(--text3)}

/* PEDIDOS */
.pedido-card{padding:16px 18px;border-bottom:1px solid var(--border);transition:background 0.1s}
.pedido-card:last-child{border-bottom:none}
.pedido-card:hover{background:var(--surface)}
.pedido-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:10px}
.pedido-id{font-family:var(--mono);font-size:13px;font-weight:500;color:var(--blue)}
.pedido-tipo{font-size:11px;color:var(--text3);margin-top:2px}
.pedido-route{display:flex;flex-direction:column;gap:6px;margin-bottom:12px}
.route-point{display:flex;align-items:flex-start;gap:10px;font-size:13px;color:var(--text2)}
.route-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;margin-top:2px}
.route-dot.origem{background:var(--blue)}
.route-dot.destino{background:var(--green)}
.route-line{width:1px;height:16px;background:var(--border2);margin-left:4.5px}
.pedido-info{display:flex;gap:16px;margin-bottom:12px;flex-wrap:wrap}
.info-chip{font-size:12px;color:var(--text3);display:flex;align-items:center;gap:4px}
.info-chip strong{color:var(--text2)}
.pedido-actions{display:flex;gap:8px;flex-wrap:wrap}
.btn{height:34px;padding:0 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;font-family:var(--font);transition:all 0.15s;display:inline-flex;align-items:center;gap:6px;border:none;white-space:nowrap}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-green{background:var(--green-bg);color:var(--green);border:1px solid rgba(34,208,122,0.2)}
.btn-green:hover{background:var(--green);color:#fff}
.btn-ghost{background:var(--surface);border:1px solid var(--border);color:var(--text2)}
.btn-ghost:hover{background:var(--surface2);color:var(--text)}
.btn-sm{height:28px;padding:0 10px;font-size:11px}
.btn-danger{background:var(--red-bg);color:var(--red);border:1px solid rgba(239,83,80,0.2)}
.btn-danger:hover{background:var(--red);color:#fff}

/* MAPA SIMULADO */
.map-placeholder{height:200px;background:linear-gradient(135deg,var(--surface) 0%,var(--surface2) 100%);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;font-size:13px;color:var(--text3);position:relative;overflow:hidden}
.map-placeholder::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(0deg,transparent,transparent 30px,rgba(255,255,255,0.02) 30px,rgba(255,255,255,0.02) 31px),repeating-linear-gradient(90deg,transparent,transparent 30px,rgba(255,255,255,0.02) 30px,rgba(255,255,255,0.02) 31px)}
.map-icon{font-size:32px;margin-bottom:4px}
.map-route-line{position:absolute;left:30%;right:30%;height:2px;background:linear-gradient(90deg,var(--blue),var(--green));border-radius:2px;top:50%;transform:translateY(-50%)}
.map-pin{position:absolute;font-size:20px;top:calc(50% - 20px)}
.map-pin-a{left:28%;color:var(--blue)}
.map-pin-b{right:28%;color:var(--green)}

/* ACTIVIDADE */
.activity-item{padding:12px 18px;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:flex-start}
.activity-item:last-child{border-bottom:none}
.activity-dot{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
.activity-text{font-size:13px;color:var(--text2);line-height:1.4}
.activity-text strong{color:var(--blue)}
.activity-time{font-size:11px;color:var(--text3);margin-top:3px;font-family:var(--mono)}

/* PROGRESSO DO DIA */
.progress-item{margin-bottom:14px}
.progress-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;font-size:12px}
.progress-label{color:var(--text2)}
.progress-val{color:var(--text);font-weight:600;font-family:var(--mono)}
.progress-bar{height:6px;background:var(--surface2);border-radius:3px;overflow:hidden}
.progress-fill{height:100%;border-radius:3px;transition:width 1s ease}

/* GANHOS */
.ganho-row{display:flex;justify-content:space-between;align-items:center;padding:10px 18px;border-bottom:1px solid var(--border)}
.ganho-row:last-child{border-bottom:none}
.ganho-label{font-size:13px;color:var(--text2)}
.ganho-val{font-size:14px;font-weight:700;color:var(--green);font-family:var(--mono)}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.6);backdrop-filter:blur(6px);z-index:200;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity 0.2s}
.modal-overlay.open{opacity:1;pointer-events:all}
.modal{background:var(--bg2);border:1px solid var(--border2);border-radius:20px;width:100%;max-width:440px;box-shadow:var(--shadow);transform:scale(0.96);transition:transform 0.2s}
.modal-overlay.open .modal{transform:scale(1)}
.modal-head{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.modal-head h3{font-size:16px;font-weight:700;color:var(--text)}
.modal-close{width:30px;height:30px;background:var(--surface);border:1px solid var(--border);border-radius:7px;cursor:pointer;font-size:15px;color:var(--text2);display:flex;align-items:center;justify-content:center}
.modal-body{padding:20px 22px}
.estado-options{display:flex;flex-direction:column;gap:8px;margin-bottom:20px}
.estado-opt{padding:12px 14px;border:1.5px solid var(--border);border-radius:10px;cursor:pointer;transition:all 0.15s;display:flex;align-items:center;gap:10px;font-size:13px;font-weight:500;color:var(--text2)}
.estado-opt:hover,.estado-opt.selected{border-color:var(--blue);background:var(--blue-glow);color:var(--text)}
.estado-opt .opt-icon{font-size:18px}

/* TOAST */
.toast-container{position:fixed;bottom:20px;right:20px;z-index:999;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast{background:var(--surface2);border:1px solid var(--border2);color:var(--text);padding:10px 16px;border-radius:10px;font-size:13px;display:flex;align-items:center;gap:8px;transform:translateX(110%);transition:transform 0.3s;pointer-events:all;box-shadow:var(--shadow)}
.toast.show{transform:translateX(0)}

/* TOGGLE */
.toggle{position:relative;width:40px;height:22px;cursor:pointer}
.toggle input{opacity:0;width:0;height:0}
.toggle-track{position:absolute;inset:0;background:var(--surface2);border-radius:99px;transition:background 0.2s}
.toggle input:checked+.toggle-track{background:var(--green)}
.toggle-thumb{position:absolute;width:16px;height:16px;background:#fff;border-radius:50%;top:3px;left:3px;transition:left 0.2s;box-shadow:0 1px 4px rgba(0,0,0,0.3)}
.toggle input:checked~.toggle-thumb{left:21px}

@media(max-width:900px){.section-row{grid-template-columns:1fr}.stats-row{grid-template-columns:1fr 1fr}}
@media(max-width:500px){.stats-row{grid-template-columns:1fr 1fr}.pedido-actions{flex-direction:column}}
</style>
</head>
<body>

<nav>
  <a href="/" class="logo">Wow<span>ow</span></a>
  <div class="nav-right">
    <div class="status-toggle" id="status-btn" onclick="toggleStatus()">
      <div class="status-dot" id="status-dot"></div>
      <span id="status-txt">Online</span>
    </div>
    <div class="estafeta-badge">
      <div class="badge-avatar">M</div>
      <div class="badge-name">{{ Auth::user()->nome ?? 'Estafeta' }}</div><div class="badge-role">🚴 Estafeta</div>
    </div>
    <div class="icon-btn">🔔<span class="notif-dot"></span></div>
    <div class="icon-btn" onclick="fetch('/logout',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token()}}'}}).then(()=>window.location.href='/login')" title="Sair">🚪</div>
  </div>
</nav>

<div class="main">

  <!-- KPIs -->
  <div class="stats-row">
    <div class="stat">
      <div class="stat-icon" style="background:var(--green-bg)">📦</div>
      <div class="stat-val" id="kpi-hoje">8</div>
      <div class="stat-label">Entregas Hoje</div>
      <div class="stat-trend up">↑ Meta: 10</div>
    </div>
    <div class="stat">
      <div class="stat-icon" style="background:var(--amber-bg)">⏳</div>
      <div class="stat-val" id="kpi-pend">2</div>
      <div class="stat-label">Pendentes</div>
      <div class="stat-trend" style="color:var(--amber)">A aguardar</div>
    </div>
    <div class="stat">
      <div class="stat-icon" style="background:var(--blue-glow)">💰</div>
      <div class="stat-val" id="kpi-ganhos">85K</div>
      <div class="stat-label">Ganhos (Mês)</div>
      <div class="stat-trend up">↑ +12%</div>
    </div>
    <div class="stat">
      <div class="stat-icon" style="background:rgba(167,139,250,0.1)">⭐</div>
      <div class="stat-val">4.9</div>
      <div class="stat-label">Avaliação</div>
      <div class="stat-trend up">Top Estafeta</div>
    </div>
  </div>

  <!-- PEDIDOS + LATERAL -->
  <div class="section-row">

    <!-- PEDIDOS ACTIVOS -->
    <div>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <div>
          <div style="font-size:15px;font-weight:700;color:var(--text)">Pedidos Atribuídos</div>
          <div style="font-size:12px;color:var(--text3);margin-top:2px">2 pendentes · 1 em trânsito</div>
        </div>
        <button class="btn btn-ghost btn-sm" onclick="toast('A actualizar…','🔄')">🔄 Actualizar</button>
      </div>
      <div class="card" id="pedidos-list"></div>
    </div>

    <!-- LATERAL -->
    <div style="display:flex;flex-direction:column;gap:16px">

      <!-- MAPA -->
      <div class="card">
        <div class="card-head">
          <div><div class="card-title">🗺️ Rota Actual</div><div class="card-sub">PD-001 — Em trânsito</div></div>
          <button class="btn btn-primary btn-sm" onclick="toast('A abrir mapa completo','🗺️')">Ver Mapa</button>
        </div>
        <div class="map-placeholder">
          <div class="map-route-line"></div>
          <div class="map-pin map-pin-a">📦</div>
          <div class="map-pin map-pin-b">📍</div>
          <div style="position:relative;z-index:1;text-align:center">
            <div class="map-icon">🏍️</div>
            <div>Loja Central → Talatona</div>
            <div style="font-size:11px;margin-top:4px;color:var(--blue)">~18 min estimado</div>
          </div>
        </div>
      </div>

      <!-- PROGRESSO DO DIA -->
      <div class="card">
        <div class="card-head"><div class="card-title">📊 Progresso do Dia</div></div>
        <div style="padding:16px 18px">
          <div class="progress-item">
            <div class="progress-top"><span class="progress-label">Entregas</span><span class="progress-val">8 / 10</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:80%;background:var(--green)"></div></div>
          </div>
          <div class="progress-item">
            <div class="progress-top"><span class="progress-label">Km percorridos</span><span class="progress-val">47 km</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:62%;background:var(--blue)"></div></div>
          </div>
          <div class="progress-item">
            <div class="progress-top"><span class="progress-label">Tempo activo</span><span class="progress-val">6h 20m</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:79%;background:var(--amber)"></div></div>
          </div>
          <div class="progress-item" style="margin-bottom:0">
            <div class="progress-top"><span class="progress-label">Taxa de sucesso</span><span class="progress-val">100%</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:100%;background:var(--green)"></div></div>
          </div>
        </div>
      </div>

      <!-- GANHOS -->
      <div class="card">
        <div class="card-head"><div class="card-title">💰 Resumo de Ganhos</div></div>
        <div class="ganho-row"><span class="ganho-label">Hoje</span><span class="ganho-val">12.000 Kz</span></div>
        <div class="ganho-row"><span class="ganho-label">Esta semana</span><span class="ganho-val">38.500 Kz</span></div>
        <div class="ganho-row"><span class="ganho-label">Este mês</span><span class="ganho-val">85.000 Kz</span></div>
        <div class="ganho-row" style="border-top:1px solid var(--border2)">
          <span class="ganho-label" style="font-weight:600;color:var(--text)">Bónus mérito</span>
          <span class="ganho-val" style="color:var(--amber)">+5.000 Kz</span>
        </div>
      </div>
    </div>
  </div>

  <!-- ACTIVIDADE RECENTE -->
  <div>
    <div style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:12px">Histórico de Hoje</div>
    <div class="card" id="activity-list"></div>
  </div>

</div>

<!-- MODAL ESTADO -->
<div class="modal-overlay" id="modal-estado">
  <div class="modal">
    <div class="modal-head">
      <h3>📦 Actualizar Estado</h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <div style="font-size:13px;color:var(--text3);margin-bottom:14px">Pedido <span id="modal-pedido-id" style="color:var(--blue);font-family:var(--mono)"></span></div>
      <div class="estado-options" id="estado-options"></div>
      <button class="btn btn-primary" style="width:100%;height:42px;font-size:14px" onclick="saveEstado()">Confirmar</button>
    </div>
  </div>
</div>

<div class="toast-container" id="toast-container"></div>

<script>
const PEDIDOS = [
  {
    id:'PD-001',tipo:'Expresso',estado:'em_transito',
    origem:'Loja Central, Av. 4 de Fevereiro',
    destino:'Talatona, Rua 25, Casa 8',
    cliente:'Maria Esperança',tel:'+244 923 111 222',
    taxa:'2.000 Kz',dist:'14 km',tempo:'18 min',hora:'14:35'
  },
  {
    id:'PD-002',tipo:'Standard',estado:'pendente',
    origem:'Armazém Norte, Viana',
    destino:'Viana, Km 18, Bairro Sol',
    cliente:'João Manuel',tel:'+244 924 333 444',
    taxa:'1.500 Kz',dist:'6 km',tempo:'12 min',hora:'15:00'
  },
  {
    id:'PD-003',tipo:'Standard',estado:'pendente',
    origem:'Loja Central, Av. 4 de Fevereiro',
    destino:'Cacuaco, Bairro Operário',
    cliente:'Pedro Ferreira',tel:'+244 926 777 888',
    taxa:'1.500 Kz',dist:'22 km',tempo:'35 min',hora:'15:30'
  },
];

const ACTIVITY = [
  {icon:'✅',bg:'var(--green-bg)',text:'<strong>PD-998</strong> entregue com sucesso — Luanda Centro',time:'13:47'},
  {icon:'✅',bg:'var(--green-bg)',text:'<strong>PD-997</strong> entregue com sucesso — Talatona',time:'12:20'},
  {icon:'📦',bg:'var(--blue-glow)',text:'<strong>PD-001</strong> recolhido da loja — Em trânsito',time:'14:05'},
  {icon:'⭐',bg:'rgba(167,139,250,0.1)',text:'Avaliação 5★ recebida do cliente <strong>Ana Luísa</strong>',time:'11:55'},
  {icon:'📦',bg:'var(--blue-glow)',text:'<strong>PD-996</strong> atribuído pelo sistema',time:'11:10'},
  {icon:'✅',bg:'var(--green-bg)',text:'<strong>PD-995</strong> entregue — Viana',time:'10:30'},
  {icon:'✅',bg:'var(--green-bg)',text:'<strong>PD-994</strong> entregue — Belas',time:'09:45'},
  {icon:'🏍️',bg:'var(--amber-bg)',text:'Turno iniciado — Online às 08:30',time:'08:30'},
];

const ESTADOS_OPT = [
  {val:'aceite',icon:'👍',label:'Aceitar Pedido'},
  {val:'recolhido',icon:'📦',label:'Recolhido na Origem'},
  {val:'em_transito',icon:'🏍️',label:'Em Trânsito'},
  {val:'entregue',icon:'✅',label:'Entregue com Sucesso'},
  {val:'falhado',icon:'❌',label:'Tentativa Falhada'},
];

let selectedEstado='', currentPedidoId='', isOnline=true;

// ── RENDER PEDIDOS ────────────────────────────────────────
function renderPedidos(){
  const lista = document.getElementById('pedidos-list');
  lista.innerHTML = PEDIDOS.map(p=>`
    <div class="pedido-card">
      <div class="pedido-top">
        <div>
          <div class="pedido-id">${p.id}</div>
          <div class="pedido-tipo">🚚 ${p.tipo}</div>
        </div>
        ${estadoPill(p.estado)}
      </div>
      <div class="pedido-route">
        <div class="route-point">
          <div class="route-dot origem"></div>
          <span>${p.origem}</span>
        </div>
        <div class="route-line" style="margin-left:4.5px"></div>
        <div class="route-point">
          <div class="route-dot destino"></div>
          <span>${p.destino}</span>
        </div>
      </div>
      <div class="pedido-info">
        <span class="info-chip">👤 <strong>${p.cliente}</strong></span>
        <span class="info-chip">📞 ${p.tel}</span>
        <span class="info-chip">📍 ${p.dist}</span>
        <span class="info-chip">⏱️ ${p.tempo}</span>
        <span class="info-chip">💰 ${p.taxa}</span>
        <span class="info-chip">🕐 ${p.hora}</span>
      </div>
      <div class="pedido-actions">
        <button class="btn btn-primary btn-sm" onclick="openEstado('${p.id}')">📝 Actualizar Estado</button>
        <button class="btn btn-ghost btn-sm" onclick="ligar('${p.tel}')">📞 Ligar Cliente</button>
        <button class="btn btn-ghost btn-sm" onclick="toast('A abrir mapa para ${p.id}','🗺️')">🗺️ Ver Rota</button>
        ${p.estado==='pendente'?`<button class="btn btn-danger btn-sm" onclick="recusar('${p.id}')">✕ Recusar</button>`:''}
      </div>
    </div>
  `).join('');
}

function estadoPill(s){
  const map={
    'pendente':'pill-amber',
    'aceite':'pill-blue',
    'recolhido':'pill-blue',
    'em_transito':'pill-blue',
    'entregue':'pill-green',
    'falhado':'pill-red',
  };
  const labels={pendente:'⏳ Pendente',aceite:'👍 Aceite',recolhido:'📦 Recolhido',em_transito:'🏍️ Em trânsito',entregue:'✅ Entregue',falhado:'❌ Falhado'};
  return `<span class="pill ${map[s]||'pill-gray'}">${labels[s]||s}</span>`;
}

// ── RENDER ACTIVITY ───────────────────────────────────────
function renderActivity(){
  document.getElementById('activity-list').innerHTML = ACTIVITY.map(a=>`
    <div class="activity-item">
      <div class="activity-dot" style="background:${a.bg}">${a.icon}</div>
      <div>
        <div class="activity-text">${a.text}</div>
        <div class="activity-time">${a.time}</div>
      </div>
    </div>
  `).join('');
}

// ── MODAL ESTADO ──────────────────────────────────────────
function openEstado(id){
  currentPedidoId=id;selectedEstado='';
  document.getElementById('modal-pedido-id').textContent=id;
  document.getElementById('estado-options').innerHTML = ESTADOS_OPT.map(o=>`
    <div class="estado-opt" onclick="selectEstado('${o.val}',this)">
      <span class="opt-icon">${o.icon}</span>${o.label}
    </div>
  `).join('');
  document.getElementById('modal-estado').classList.add('open');
}

function selectEstado(val, el){
  selectedEstado=val;
  document.querySelectorAll('.estado-opt').forEach(o=>o.classList.remove('selected'));
  el.classList.add('selected');
}

function saveEstado(){
  if(!selectedEstado){toast('Selecciona um estado','⚠️');return}
  const p=PEDIDOS.find(x=>x.id===currentPedidoId);
  if(p){ p.estado=selectedEstado; renderPedidos(); }
  toast(`${currentPedidoId} actualizado!`,'✅');
  closeModal();
}

function closeModal(){ document.getElementById('modal-estado').classList.remove('open'); }
document.getElementById('modal-estado').addEventListener('click', e=>{ if(e.target===e.currentTarget) closeModal(); });

// ── UTILS ─────────────────────────────────────────────────
function toggleStatus(){
  isOnline=!isOnline;
  document.getElementById('status-dot').classList.toggle('offline',!isOnline);
  document.getElementById('status-txt').textContent=isOnline?'Online':'Offline';
  toast(isOnline?'Estás Online — a receber pedidos':'Estás Offline', isOnline?'🟢':'🔴');
}

function ligar(tel){ toast(`A ligar para ${tel}`,'📞'); }
function recusar(id){
  const idx=PEDIDOS.findIndex(p=>p.id===id);
  if(idx>-1){ PEDIDOS.splice(idx,1); renderPedidos(); }
  toast(`${id} recusado`,'❌');
}

function toast(msg, icon='✅'){
  const el=document.createElement('div');
  el.className='toast';el.innerHTML=`<span>${icon}</span>${msg}`;
  document.getElementById('toast-container').appendChild(el);
  requestAnimationFrame(()=>requestAnimationFrame(()=>el.classList.add('show')));
  setTimeout(()=>{el.classList.remove('show');setTimeout(()=>el.remove(),300)},2800);
}

// ── INIT ─────────────────────────────────────────────────
renderPedidos();
renderActivity();
</script>
</body>
</html>

