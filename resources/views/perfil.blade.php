<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wowow — Meu Perfil</title>
<link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --primary:#0057FF;--primary-light:#EEF3FF;--primary-dark:#003DBF;
  --accent:#FF6B00;--text:#0A0E1A;--text2:#4A5068;--text3:#9298AE;
  --bg:#FFFFFF;--bg2:#F7F8FC;--bg3:#F0F2FA;--border:#E4E7F0;
  --r:12px;--r2:20px;
  --font-head:'Clash Display',sans-serif;--font-body:'Plus Jakarta Sans',sans-serif;
  --shadow:0 4px 24px rgba(0,87,255,0.10);--shadow2:0 2px 12px rgba(10,14,26,0.08);
  --green:#0DBF7A;--green-light:#E6FAF3;
}
html{scroll-behavior:smooth}
body{font-family:var(--font-body);color:var(--text);background:var(--bg2);overflow-x:hidden}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:100;background:rgba(255,255,255,0.95);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);height:70px;display:flex;align-items:center}
.nav-inner{max-width:1200px;margin:0 auto;padding:0 24px;width:100%;display:flex;align-items:center;gap:32px}
.logo{font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--primary);text-decoration:none;letter-spacing:-0.5px}
.logo span{color:var(--accent)}
.nav-links{display:flex;align-items:center;gap:4px;margin-left:auto}
.nav-links a{padding:8px 16px;border-radius:8px;color:var(--text2);font-size:14px;font-weight:500;text-decoration:none;transition:all 0.15s}
.nav-links a:hover{background:var(--bg2);color:var(--text)}
.nav-links a.active{color:var(--primary);background:var(--primary-light)}
.nav-cta{background:var(--primary);color:#fff!important;padding:9px 20px!important;border-radius:8px!important;font-weight:600!important}

/* LAYOUT */
.wrap{max-width:1100px;margin:0 auto;padding:90px 20px 40px;display:grid;grid-template-columns:260px 1fr;gap:24px;align-items:start}

/* SIDEBAR PERFIL */
.profile-sidebar{background:#fff;border:1px solid var(--border);border-radius:var(--r2);overflow:hidden;box-shadow:var(--shadow2);position:sticky;top:86px}
.profile-cover{height:80px;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);position:relative}
.profile-avatar{width:68px;height:68px;border-radius:18px;background:var(--primary-light);border:3px solid #fff;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;color:var(--primary);position:absolute;bottom:-34px;left:20px;box-shadow:var(--shadow2)}
.profile-info{padding:44px 20px 20px}
.profile-name{font-family:var(--font-head);font-size:18px;font-weight:700;color:var(--text);letter-spacing:-0.3px}
.profile-email{font-size:12px;color:var(--text3);margin-top:2px}
.profile-zona{display:inline-flex;align-items:center;gap:5px;background:var(--primary-light);color:var(--primary);font-size:11px;font-weight:600;padding:4px 10px;border-radius:99px;margin-top:8px}
.profile-stats{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:16px 0;padding:16px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border)}
.ps-item{text-align:center}
.ps-val{font-size:20px;font-weight:700;color:var(--text);font-family:var(--font-head)}
.ps-label{font-size:11px;color:var(--text3);margin-top:2px}

.profile-nav{display:flex;flex-direction:column;gap:2px;padding-bottom:8px}
.pnav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;cursor:pointer;font-size:13px;font-weight:500;color:var(--text2);transition:all 0.15s}
.pnav-item:hover{background:var(--bg2);color:var(--text)}
.pnav-item.active{background:var(--primary-light);color:var(--primary)}
.pnav-icon{width:28px;height:28px;border-radius:7px;background:var(--bg3);display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
.pnav-item.active .pnav-icon{background:var(--primary-light)}
.btn-logout{width:calc(100% - 24px);margin:0 12px 12px;height:36px;background:none;border:1px solid var(--border);border-radius:8px;font-family:var(--font-body);font-size:13px;color:var(--text3);cursor:pointer;transition:all 0.15s}
.btn-logout:hover{border-color:#EF5350;color:#EF5350;background:#FFF5F5}

/* MAIN CONTENT */
.profile-main{}
.section{display:none}
.section.active{display:block}

.card{background:#fff;border:1px solid var(--border);border-radius:var(--r2);margin-bottom:16px;box-shadow:var(--shadow2);overflow:hidden}
.card-head{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:15px;font-weight:700;color:var(--text)}
.card-sub{font-size:12px;color:var(--text3);margin-top:2px}
.card-body{padding:20px 22px}

/* COMPRAS */
.compra-item{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:16px;transition:background 0.1s}
.compra-item:last-child{border-bottom:none}
.compra-item:hover{background:var(--bg2)}
.compra-emoji{width:48px;height:48px;background:var(--bg3);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.compra-info{flex:1;min-width:0}
.compra-id{font-size:12px;font-weight:700;color:var(--primary);font-family:'DM Mono',monospace}
.compra-desc{font-size:13px;font-weight:500;color:var(--text);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.compra-date{font-size:11px;color:var(--text3);margin-top:2px}
.compra-right{text-align:right;flex-shrink:0}
.compra-total{font-size:15px;font-weight:700;color:var(--text)}
.pill{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:99px;font-size:10px;font-weight:600;margin-top:5px}
.pill-green{background:var(--green-light);color:var(--green)}
.pill-amber{background:#FEF3C7;color:#D97706}
.pill-blue{background:var(--primary-light);color:var(--primary)}
.pill-red{background:#FEE2E2;color:#DC2626}
.btn-sm{height:30px;padding:0 12px;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;font-family:var(--font-body);transition:all 0.15s;border:1px solid var(--border);background:var(--bg2);color:var(--text2);margin-top:6px;display:inline-flex;align-items:center;gap:5px}
.btn-sm:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-light)}

/* FORMULÁRIO PERFIL */
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:11px;font-weight:600;color:var(--text2);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.4px}
.form-input{width:100%;height:44px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;transition:all 0.15s}
.form-input:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(0,87,255,0.08)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-select{width:100%;height:44px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;cursor:pointer}
.btn-save{height:44px;padding:0 24px;background:var(--primary);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;font-family:var(--font-body);transition:all 0.15s;display:inline-flex;align-items:center;gap:6px}
.btn-save:hover{background:var(--primary-dark)}

/* WISHLIST */
.wish-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;padding:18px}
.wish-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r2);overflow:hidden;transition:all 0.2s}
.wish-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.wish-img{height:120px;background:var(--bg3);display:flex;align-items:center;justify-content:center;font-size:42px;position:relative}
.wish-remove{position:absolute;top:6px;right:6px;width:24px;height:24px;border-radius:50%;background:#fff;border:1px solid var(--border);cursor:pointer;font-size:11px;display:flex;align-items:center;justify-content:center;transition:all 0.15s}
.wish-remove:hover{background:#FEE2E2;color:#DC2626}
.wish-body{padding:10px 12px}
.wish-name{font-size:12px;font-weight:600;color:var(--text);margin-bottom:4px}
.wish-price{font-size:14px;font-weight:700;color:var(--primary)}
.btn-wish-add{width:100%;height:30px;background:var(--primary);color:#fff;border:none;border-radius:7px;font-size:11px;font-weight:600;cursor:pointer;margin-top:6px;font-family:var(--font-body);transition:all 0.15s}
.btn-wish-add:hover{background:var(--primary-dark)}

/* NOTIFICAÇÕES */
.notif-item{padding:14px 22px;border-bottom:1px solid var(--border);display:flex;gap:12px;align-items:flex-start}
.notif-item:last-child{border-bottom:none}
.notif-item.unread{background:var(--primary-light)}
.notif-dot-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.notif-text{font-size:13px;color:var(--text);flex:1;line-height:1.5}
.notif-time{font-size:11px;color:var(--text3);margin-top:4px}
.unread-dot{width:8px;height:8px;border-radius:50%;background:var(--primary);flex-shrink:0;margin-top:6px}

/* TOAST */
.toast-container{position:fixed;bottom:24px;right:24px;z-index:999;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast{background:#1a1a2e;color:#fff;padding:12px 18px;border-radius:12px;font-size:13px;display:flex;align-items:center;gap:10px;transform:translateX(110%);transition:transform 0.3s;pointer-events:all}
.toast.show{transform:translateX(0)}

@media(max-width:860px){.wrap{grid-template-columns:1fr}.profile-sidebar{position:static}}
@media(max-width:500px){.form-row{grid-template-columns:1fr}}
</style>
</head>
<body>

<nav>
  <div class="nav-inner">
    <a href="/" class="logo">Wow<span>ow</span></a>
    <div class="nav-links">
      <a href="/">Início</a>
      <a href="/">Serviços</a>
      <a href="/loja">Loja</a>
      <a href="/">Rastrear</a>
      <a href="/">Contacto</a>
      <a href="/loja" class="nav-cta">🛒 Loja</a>
    </div>
  </div>
</nav>

<div class="wrap">

  <!-- SIDEBAR -->
  <aside class="profile-sidebar">
    <div class="profile-cover"></div>
    <div class="profile-avatar">M</div>
    <div class="profile-info">
      <div class="profile-name">Maria Esperança</div>
      <div class="profile-email">maria.esperanca@gmail.com</div>
      <div class="profile-zona">📍 Talatona</div>
      <div class="profile-stats">
        <div class="ps-item">
          <div class="ps-val">12</div>
          <div class="ps-label">Compras</div>
        </div>
        <div class="ps-item">
          <div class="ps-val">5</div>
          <div class="ps-label">Favoritos</div>
        </div>
      </div>
      <div class="profile-nav">
        <div class="pnav-item active" onclick="showSection('compras',this)">
          <span class="pnav-icon">📦</span> As Minhas Compras
        </div>
        <div class="pnav-item" onclick="showSection('wishlist',this)">
          <span class="pnav-icon">❤️</span> Lista de Desejos
        </div>
        <div class="pnav-item" onclick="showSection('dados',this)">
          <span class="pnav-icon">👤</span> Dados Pessoais
        </div>
        <div class="pnav-item" onclick="showSection('moradas',this)">
          <span class="pnav-icon">📍</span> Moradas
        </div>
        <div class="pnav-item" onclick="showSection('notificacoes',this)">
          <span class="pnav-icon">🔔</span> Notificações <span style="margin-left:auto;background:var(--primary);color:#fff;font-size:9px;font-weight:700;padding:1px 6px;border-radius:99px">3</span>
        </div>
        <div class="pnav-item" onclick="showSection('seguranca',this)">
          <span class="pnav-icon">🔒</span> Segurança
        </div>
      </div>
    </div>
    <button class="btn-logout" onclick="window.location.href='login.html'">🚪 Terminar Sessão</button>
  </aside>

  <!-- MAIN -->
  <div class="profile-main">

    <!-- COMPRAS -->
    <div class="section active" id="section-compras">
      <div class="card">
        <div class="card-head">
          <div><div class="card-title">As Minhas Compras</div><div class="card-sub">Histórico completo de pedidos</div></div>
          <a href="/loja" class="btn-sm">+ Nova Compra</a>
        </div>
        <div id="compras-list"></div>
      </div>
    </div>

    <!-- WISHLIST -->
    <div class="section" id="section-wishlist">
      <div class="card">
        <div class="card-head">
          <div><div class="card-title">Lista de Desejos</div><div class="card-sub">Produtos guardados</div></div>
        </div>
        <div class="wish-grid" id="wish-grid"></div>
      </div>
    </div>

    <!-- DADOS PESSOAIS -->
    <div class="section" id="section-dados">
      <div class="card">
        <div class="card-head"><div class="card-title">Dados Pessoais</div></div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group"><label class="form-label">Nome</label><input class="form-input" value="Maria"></div>
            <div class="form-group"><label class="form-label">Apelido</label><input class="form-input" value="Esperança"></div>
          </div>
          <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" value="maria.esperanca@gmail.com"></div>
          <div class="form-row">
            <div class="form-group"><label class="form-label">Telefone</label><input class="form-input" value="+244 923 111 222"></div>
            <div class="form-group"><label class="form-label">Data de Nascimento</label><input class="form-input" type="date" value="1995-07-14"></div>
          </div>
          <div class="form-group"><label class="form-label">Zona Principal</label>
            <select class="form-select">
              <option selected>Talatona</option><option>Luanda Centro</option><option>Viana</option>
              <option>Cacuaco</option><option>Belas</option><option>Samba</option>
            </select>
          </div>
          <button class="btn-save" onclick="toast('Dados guardados!','✅')">💾 Guardar Alterações</button>
        </div>
      </div>
    </div>

    <!-- MORADAS -->
    <div class="section" id="section-moradas">
      <div class="card">
        <div class="card-head">
          <div><div class="card-title">Moradas de Entrega</div></div>
          <button class="btn-sm" onclick="toast('A adicionar morada…','📍')">+ Adicionar</button>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:12px" id="moradas-list"></div>
      </div>
    </div>

    <!-- NOTIFICAÇÕES -->
    <div class="section" id="section-notificacoes">
      <div class="card">
        <div class="card-head">
          <div><div class="card-title">Notificações</div></div>
          <button class="btn-sm" onclick="toast('Todas marcadas como lidas','✅')">Marcar todas</button>
        </div>
        <div id="notif-list"></div>
      </div>
    </div>

    <!-- SEGURANÇA -->
    <div class="section" id="section-seguranca">
      <div class="card">
        <div class="card-head"><div class="card-title">Alterar Senha</div></div>
        <div class="card-body">
          <div class="form-group"><label class="form-label">Senha Actual</label><input class="form-input" type="password" placeholder="••••••••"></div>
          <div class="form-group"><label class="form-label">Nova Senha</label><input class="form-input" type="password" placeholder="Mínimo 8 caracteres"></div>
          <div class="form-group"><label class="form-label">Confirmar Nova Senha</label><input class="form-input" type="password" placeholder="Repete a nova senha"></div>
          <button class="btn-save" onclick="toast('Senha alterada com sucesso!','🔒')">🔒 Alterar Senha</button>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><div class="card-title">Sessões Activas</div></div>
        <div class="card-body">
          <div style="display:flex;flex-direction:column;gap:12px">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px;background:var(--primary-light);border-radius:10px;border:1px solid rgba(0,87,255,0.1)">
              <div><div style="font-size:13px;font-weight:600;color:var(--text)">💻 Chrome — Luanda, Angola</div><div style="font-size:11px;color:var(--text3);margin-top:2px">Sessão actual · Há 5 min</div></div>
              <span style="font-size:11px;font-weight:600;color:var(--primary)">ACTIVA</span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px;background:var(--bg2);border-radius:10px;border:1px solid var(--border)">
              <div><div style="font-size:13px;font-weight:600;color:var(--text)">📱 Safari iPhone — Luanda</div><div style="font-size:11px;color:var(--text3);margin-top:2px">Há 2 dias</div></div>
              <button class="btn-sm" style="color:#DC2626;border-color:#FEE2E2;background:#FFF5F5" onclick="toast('Sessão encerrada','🔒')">Encerrar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="toast-container" id="toast-container"></div>

<script>
const COMPRAS = [
  {id:'WW-A1F2G3',desc:'Smartphone Xiaomi + Auriculares JBL',emoji:'📱',total:107000,data:'10 Jun 2026',estado:'A processar'},
  {id:'WW-B4C5D6',desc:'Café + Mel + Cesta de Frutas',emoji:'☕',total:10200,data:'8 Jun 2026',estado:'Entregue'},
  {id:'WW-C7D8E9',desc:'Vestido Capulana',emoji:'👗',total:7500,data:'3 Jun 2026',estado:'Entregue'},
  {id:'WW-D1E2F3',desc:'Kit Skincare Coreano',emoji:'✨',total:12500,data:'28 Mai 2026',estado:'Entregue'},
  {id:'WW-E4F5G6',desc:'Chapinha Ghd Gold',emoji:'💇',total:35000,data:'15 Mai 2026',estado:'Entregue'},
  {id:'WW-F7G8H9',desc:'Power Bank 20000mAh',emoji:'🔋',total:12000,data:'2 Mai 2026',estado:'Cancelado'},
];

const WISHLIST = [
  {emoji:'📱',nome:'Smartphone Xiaomi 13T',preco:85000},
  {emoji:'🎧',nome:'Auriculares JBL Tune',preco:22000},
  {emoji:'🏠',nome:'Quadro Decorativo Angola',preco:11000},
  {emoji:'🌸',nome:'Perfume L\'eau d\'Issey',preco:18000},
  {emoji:'☕',nome:'Café Angolano Premium',preco:3200},
];

const MORADAS = [
  {label:'Casa',emoji:'🏠',end:'Rua das Acácias, Nr 14, Talatona',principal:true},
  {label:'Trabalho',emoji:'🏢',end:'Av. 4 de Fevereiro, Edificio Ensa, 3º Andar',principal:false},
];

const NOTIFS = [
  {icon:'📦',bg:'#EEF3FF',text:'O teu pedido <strong>WW-A1F2G3</strong> está a ser processado.',time:'Há 10 min',unread:true},
  {icon:'🏍️',bg:'#E6FAF3',text:'O estafeta <strong>Miguel Santos</strong> está a caminho.',time:'Há 1h',unread:true},
  {icon:'⭐',bg:'#FEF3C7',text:'Avalia a tua última compra e ganhas desconto!',time:'Há 2h',unread:true},
  {icon:'✅',bg:'#E6FAF3',text:'Pedido <strong>WW-B4C5D6</strong> entregue com sucesso.',time:'8 Jun 2026',unread:false},
  {icon:'🎁',bg:'#EEF3FF',text:'Oferta especial: 10% de desconto em tecnologia este fim de semana!',time:'7 Jun 2026',unread:false},
];

const ESTADO_PILL = {
  'Entregue':'pill-green','A processar':'pill-blue','Pendente':'pill-amber','Cancelado':'pill-red'
};
const fmt = n => n.toLocaleString('pt-AO') + ' Kz';

function renderCompras(){
  document.getElementById('compras-list').innerHTML = COMPRAS.map(c=>`
    <div class="compra-item">
      <div class="compra-emoji">${c.emoji}</div>
      <div class="compra-info">
        <div class="compra-id">${c.id}</div>
        <div class="compra-desc">${c.desc}</div>
        <div class="compra-date">📅 ${c.data}</div>
      </div>
      <div class="compra-right">
        <div class="compra-total">${fmt(c.total)}</div>
        <span class="pill ${ESTADO_PILL[c.estado]||'pill-blue'}">${c.estado}</span><br>
        <button class="btn-sm" onclick="toast('A abrir detalhe de ${c.id}','📦')">Ver detalhes</button>
        ${c.estado==='Entregue'?`<button class="btn-sm" onclick="toast('Redireccionando para rastreio','🔍')" style="margin-left:4px">Rastrear</button>`:''}
      </div>
    </div>
  `).join('');
}

function renderWishlist(){
  document.getElementById('wish-grid').innerHTML = WISHLIST.map((p,i)=>`
    <div class="wish-card">
      <div class="wish-img">
        <button class="wish-remove" onclick="removeWish(${i})">✕</button>
        ${p.emoji}
      </div>
      <div class="wish-body">
        <div class="wish-name">${p.nome}</div>
        <div class="wish-price">${fmt(p.preco)}</div>
        <button class="btn-wish-add" onclick="toast('${p.nome} adicionado ao carrinho!','🛒')">+ Carrinho</button>
      </div>
    </div>
  `).join('');
}

function removeWish(i){
  WISHLIST.splice(i,1);
  renderWishlist();
  toast('Removido dos favoritos','💔');
}

function renderMoradas(){
  document.getElementById('moradas-list').innerHTML = MORADAS.map((m,i)=>`
    <div style="border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:14px">
      <div style="width:42px;height:42px;border-radius:10px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">${m.emoji}</div>
      <div style="flex:1">
        <div style="font-size:13px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:8px">
          ${m.label}
          ${m.principal?'<span style="background:var(--primary-light);color:var(--primary);font-size:10px;font-weight:600;padding:2px 8px;border-radius:99px">Principal</span>':''}
        </div>
        <div style="font-size:12px;color:var(--text3);margin-top:3px">${m.end}</div>
      </div>
      <div style="display:flex;gap:6px">
        <button class="btn-sm" onclick="toast('A editar morada…','📍')">✏️</button>
        ${!m.principal?`<button class="btn-sm" style="color:#DC2626;border-color:#FEE2E2;background:#FFF5F5" onclick="toast('Morada removida','🗑️')">✕</button>`:''}
      </div>
    </div>
  `).join('');
}

function renderNotificacoes(){
  document.getElementById('notif-list').innerHTML = NOTIFS.map(n=>`
    <div class="notif-item ${n.unread?'unread':''}">
      <div class="notif-dot-icon" style="background:${n.bg}">${n.icon}</div>
      <div style="flex:1">
        <div class="notif-text">${n.text}</div>
        <div class="notif-time">${n.time}</div>
      </div>
      ${n.unread?'<div class="unread-dot"></div>':''}
    </div>
  `).join('');
}

function showSection(id, el){
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.pnav-item').forEach(i=>i.classList.remove('active'));
  document.getElementById('section-'+id).classList.add('active');
  el.classList.add('active');
}

function toast(msg, icon='✅'){
  const el=document.createElement('div');
  el.className='toast';el.innerHTML=`<span>${icon}</span>${msg}`;
  document.getElementById('toast-container').appendChild(el);
  requestAnimationFrame(()=>requestAnimationFrame(()=>el.classList.add('show')));
  setTimeout(()=>{el.classList.remove('show');setTimeout(()=>el.remove(),300)},2800);
}

renderCompras();
renderWishlist();
renderMoradas();
renderNotificacoes();
</script>
</body>
</html>

