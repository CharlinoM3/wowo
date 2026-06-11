<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wowow — Loja & Compras</title>
<link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --primary:#0057FF;
  --primary-light:#EEF3FF;
  --primary-dark:#003DBF;
  --accent:#FF6B00;
  --text:#0A0E1A;
  --text2:#4A5068;
  --text3:#9298AE;
  --bg:#FFFFFF;
  --bg2:#F7F8FC;
  --bg3:#F0F2FA;
  --border:#E4E7F0;
  --r:12px;
  --r2:20px;
  --font-head:'Clash Display',sans-serif;
  --font-body:'Plus Jakarta Sans',sans-serif;
  --shadow:0 4px 24px rgba(0,87,255,0.10);
  --shadow2:0 2px 12px rgba(10,14,26,0.08);
  --green:#0DBF7A;
  --green-light:#E6FAF3;
}
html{scroll-behavior:smooth}
body{font-family:var(--font-body);color:var(--text);background:var(--bg);overflow-x:hidden}

/* ── NAV ── */
nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  background:rgba(255,255,255,0.92);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);
  height:70px;display:flex;align-items:center;
}
.nav-inner{max-width:1280px;margin:0 auto;padding:0 24px;width:100%;display:flex;align-items:center;gap:32px}
.logo{font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--primary);text-decoration:none;letter-spacing:-0.5px}
.logo span{color:var(--accent)}
.nav-links{display:flex;align-items:center;gap:4px;margin-left:auto}
.nav-links a{padding:8px 16px;border-radius:8px;color:var(--text2);font-size:14px;font-weight:500;text-decoration:none;transition:all 0.15s}
.nav-links a:hover{background:var(--bg2);color:var(--text)}
.nav-links a.active{color:var(--primary);background:var(--primary-light)}
.nav-cta{background:var(--primary);color:#fff!important;padding:9px 20px!important;border-radius:8px!important;font-weight:600!important;transition:all 0.2s!important}
.nav-cta:hover{background:var(--primary-dark)!important;transform:translateY(-1px)!important}
.cart-btn{position:relative;background:var(--bg2);border:1px solid var(--border);border-radius:10px;padding:8px 14px;display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;font-weight:500;color:var(--text);transition:all 0.15s;text-decoration:none}
.cart-btn:hover{border-color:var(--primary);color:var(--primary)}
.cart-badge{position:absolute;top:-6px;right:-6px;background:var(--accent);color:#fff;font-size:10px;font-weight:700;width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #fff;transition:transform 0.2s}
.cart-badge.bump{transform:scale(1.4)}
.hamburger{display:none;background:none;border:none;cursor:pointer;padding:4px;color:var(--text)}

/* ── SHOP HERO ── */
.shop-hero{
  margin-top:70px;
  padding:56px 24px 40px;
  background:linear-gradient(135deg,#EEF3FF 0%,#F7F8FC 60%,#FFF4EE 100%);
  border-bottom:1px solid var(--border);
}
.shop-hero-inner{max-width:1280px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap}
.shop-hero h1{font-family:var(--font-head);font-size:clamp(26px,3vw,40px);font-weight:700;letter-spacing:-1px;color:var(--text)}
.shop-hero h1 span{color:var(--primary)}
.shop-hero p{font-size:15px;color:var(--text2);margin-top:6px}
.shop-hero-badges{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
.badge{display:inline-flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--border);border-radius:99px;padding:5px 12px;font-size:12px;font-weight:500;color:var(--text2);box-shadow:var(--shadow2)}

/* ── LAYOUT ── */
.shop-container{max-width:1280px;margin:0 auto;padding:32px 24px;display:grid;grid-template-columns:260px 1fr;gap:28px;align-items:start}

/* ── SIDEBAR ── */
.sidebar{background:var(--bg);border:1px solid var(--border);border-radius:var(--r2);padding:20px;box-shadow:var(--shadow2);position:sticky;top:86px}
.sidebar-section{margin-bottom:24px}
.sidebar-section:last-child{margin-bottom:0}
.sidebar-title{font-size:11px;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--text3);margin-bottom:12px}
.filter-search{width:100%;height:38px;border:1px solid var(--border);border-radius:8px;padding:0 12px 0 36px;font-size:13px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;transition:border-color 0.15s}
.filter-search:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(0,87,255,0.08)}
.search-wrap{position:relative}
.search-icon{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text3);font-size:14px;pointer-events:none}
.cat-list{list-style:none;display:flex;flex-direction:column;gap:4px}
.cat-item{display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-radius:8px;cursor:pointer;transition:all 0.15s;font-size:13px;font-weight:500;color:var(--text2)}
.cat-item:hover,.cat-item.active{background:var(--primary-light);color:var(--primary)}
.cat-item .cat-count{background:var(--bg2);border-radius:99px;padding:2px 8px;font-size:11px;font-weight:600;color:var(--text3)}
.cat-item.active .cat-count{background:rgba(0,87,255,0.12);color:var(--primary)}
.price-range{display:flex;flex-direction:column;gap:10px}
.range-inputs{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.range-input{height:36px;border:1px solid var(--border);border-radius:8px;padding:0 10px;font-size:12px;font-family:var(--font-body);width:100%;outline:none;color:var(--text);background:var(--bg2);transition:border-color 0.15s}
.range-input:focus{border-color:var(--primary);background:#fff}
.range-slider{width:100%;accent-color:var(--primary);cursor:pointer}
.sort-select{width:100%;height:36px;border:1px solid var(--border);border-radius:8px;padding:0 10px;font-size:13px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;cursor:pointer}
.rating-filter{display:flex;flex-direction:column;gap:6px}
.rating-option{display:flex;align-items:center;gap:8px;cursor:pointer;padding:6px 8px;border-radius:8px;transition:background 0.15s;font-size:13px;color:var(--text2)}
.rating-option:hover{background:var(--bg2)}
.rating-option input{accent-color:var(--primary);cursor:pointer}
.stars{color:#FBBF24;letter-spacing:1px;font-size:13px}
.btn-clear{width:100%;height:36px;border:1px solid var(--border);border-radius:8px;background:none;font-family:var(--font-body);font-size:13px;color:var(--text2);cursor:pointer;transition:all 0.15s}
.btn-clear:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-light)}

/* ── MAIN ── */
.shop-main{}
.shop-toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap}
.results-info{font-size:13px;color:var(--text3)}
.results-info strong{color:var(--text);font-weight:600}
.view-toggle{display:flex;gap:4px;background:var(--bg2);border:1px solid var(--border);border-radius:8px;padding:3px}
.view-btn{padding:5px 10px;border-radius:6px;border:none;background:none;cursor:pointer;color:var(--text3);transition:all 0.15s;font-size:14px;display:flex;align-items:center}
.view-btn.active{background:#fff;color:var(--primary);box-shadow:0 1px 4px rgba(0,0,0,0.08)}

/* ── PRODUCTS GRID ── */
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px}
.products-grid.list-view{grid-template-columns:1fr;gap:12px}

/* ── PRODUCT CARD ── */
.product-card{
  background:var(--bg);
  border:1px solid var(--border);
  border-radius:var(--r2);
  overflow:hidden;
  cursor:pointer;
  transition:all 0.2s;
  box-shadow:var(--shadow2);
  position:relative;
}
.product-card:hover{transform:translateY(-4px);box-shadow:0 12px 40px rgba(0,87,255,0.12);border-color:rgba(0,87,255,0.2)}
.product-img{width:100%;height:180px;background:var(--bg3);display:flex;align-items:center;justify-content:center;font-size:56px;position:relative;overflow:hidden}
.product-badge-tag{position:absolute;top:10px;left:10px;background:var(--accent);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:99px;text-transform:uppercase;letter-spacing:0.5px}
.product-badge-tag.new{background:var(--green)}
.product-badge-tag.sale{background:#EF4444}
.wishlist-btn{position:absolute;top:10px;right:10px;width:30px;height:30px;border-radius:50%;background:#fff;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;transition:all 0.15s;box-shadow:var(--shadow2)}
.wishlist-btn:hover,.wishlist-btn.active{background:#FFF0F0;border-color:#EF4444}
.product-body{padding:14px}
.product-cat{font-size:11px;font-weight:600;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px}
.product-name{font-size:14px;font-weight:600;color:var(--text);margin-bottom:6px;line-height:1.4}
.product-rating{display:flex;align-items:center;gap:5px;margin-bottom:8px}
.product-rating .stars{font-size:11px;color:#FBBF24}
.product-rating span{font-size:11px;color:var(--text3)}
.product-price-row{display:flex;align-items:center;justify-content:space-between;gap:8px}
.product-price{font-family:var(--font-head);font-size:17px;font-weight:700;color:var(--text)}
.product-price-old{font-size:12px;color:var(--text3);text-decoration:line-through}
.btn-add{height:34px;padding:0 14px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;font-family:var(--font-body);transition:all 0.2s;white-space:nowrap}
.btn-add:hover{background:var(--primary-dark);transform:scale(1.03)}
.btn-add:active{transform:scale(0.98)}

/* List view card */
.products-grid.list-view .product-card{display:flex;flex-direction:row}
.products-grid.list-view .product-img{width:140px;height:auto;min-height:120px;flex-shrink:0;font-size:42px}
.products-grid.list-view .product-body{flex:1;display:flex;flex-direction:column;justify-content:space-between}

/* ── CART DRAWER ── */
.cart-overlay{position:fixed;inset:0;background:rgba(10,14,26,0.35);backdrop-filter:blur(4px);z-index:1100;opacity:0;pointer-events:none;transition:opacity 0.25s}
.cart-overlay.open{opacity:1;pointer-events:all}
.cart-drawer{position:fixed;top:0;right:0;bottom:0;width:400px;max-width:95vw;background:#fff;z-index:1101;transform:translateX(100%);transition:transform 0.3s cubic-bezier(0.32,0.72,0,1);display:flex;flex-direction:column;box-shadow:-8px 0 40px rgba(0,0,0,0.12)}
.cart-drawer.open{transform:translateX(0)}
.cart-header{padding:20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.cart-header h2{font-family:var(--font-head);font-size:20px;font-weight:700;color:var(--text)}
.cart-close{width:36px;height:36px;border-radius:8px;background:var(--bg2);border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--text2);transition:all 0.15s}
.cart-close:hover{background:var(--bg3);color:var(--text)}
.cart-items{flex:1;overflow-y:auto;padding:16px}
.cart-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;text-align:center;gap:12px}
.cart-empty-icon{font-size:56px;opacity:0.4}
.cart-empty h3{font-size:16px;font-weight:600;color:var(--text)}
.cart-empty p{font-size:13px;color:var(--text3)}
.cart-item{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--border)}
.cart-item:last-child{border-bottom:none}
.cart-item-img{width:60px;height:60px;background:var(--bg3);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:28px;flex-shrink:0}
.cart-item-info{flex:1;min-width:0}
.cart-item-name{font-size:13px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cart-item-cat{font-size:11px;color:var(--text3);margin-top:2px}
.cart-item-price{font-size:14px;font-weight:700;color:var(--primary);margin-top:6px}
.qty-control{display:flex;align-items:center;gap:8px;margin-top:8px}
.qty-btn{width:26px;height:26px;border-radius:6px;background:var(--bg2);border:1px solid var(--border);cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center;font-weight:600;color:var(--text);transition:all 0.15s}
.qty-btn:hover{background:var(--primary-light);border-color:var(--primary);color:var(--primary)}
.qty-val{font-size:13px;font-weight:600;color:var(--text);min-width:20px;text-align:center}
.cart-item-remove{color:var(--text3);font-size:18px;cursor:pointer;padding:4px;border-radius:6px;transition:all 0.15s;background:none;border:none;line-height:1}
.cart-item-remove:hover{color:#EF4444;background:#FFF0F0}
.cart-footer{padding:16px 20px;border-top:1px solid var(--border)}
.cart-summary{margin-bottom:16px}
.summary-row{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:var(--text2);margin-bottom:8px}
.summary-row.total{font-size:16px;font-weight:700;color:var(--text);border-top:1px solid var(--border);padding-top:10px;margin-top:10px}
.summary-row.total span:last-child{color:var(--primary)}
.btn-checkout{width:100%;height:50px;background:var(--primary);color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;font-family:var(--font-head);transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:8px;letter-spacing:-0.2px}
.btn-checkout:hover{background:var(--primary-dark);transform:translateY(-1px)}
.btn-continue{width:100%;height:38px;background:none;border:1px solid var(--border);border-radius:10px;font-size:13px;font-weight:500;color:var(--text2);cursor:pointer;font-family:var(--font-body);margin-top:8px;transition:all 0.15s}
.btn-continue:hover{border-color:var(--primary);color:var(--primary)}

/* ── CHECKOUT MODAL ── */
.modal-overlay{position:fixed;inset:0;background:rgba(10,14,26,0.45);backdrop-filter:blur(6px);z-index:1200;opacity:0;pointer-events:none;transition:opacity 0.25s;display:flex;align-items:center;justify-content:center;padding:20px}
.modal-overlay.open{opacity:1;pointer-events:all}
.modal{background:#fff;border-radius:24px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,0.18);transform:scale(0.95);transition:transform 0.25s}
.modal-overlay.open .modal{transform:scale(1)}
.modal-head{padding:24px 28px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.modal-head h2{font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--text)}
.modal-close{width:36px;height:36px;border-radius:8px;background:var(--bg2);border:1px solid var(--border);cursor:pointer;font-size:18px;color:var(--text2);transition:all 0.15s;display:flex;align-items:center;justify-content:center}
.modal-close:hover{background:var(--bg3)}
.modal-body{padding:24px 28px}
.steps{display:flex;gap:4px;margin-bottom:28px}
.step{flex:1;height:4px;border-radius:2px;background:var(--bg3);transition:background 0.3s}
.step.done{background:var(--primary)}
.step.active{background:var(--primary-light);position:relative}
.step-labels{display:flex;justify-content:space-between;margin-top:8px;margin-bottom:20px}
.step-label{font-size:11px;font-weight:600;color:var(--text3);text-transform:uppercase;letter-spacing:0.5px}
.step-label.active{color:var(--primary)}
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:12px;font-weight:600;color:var(--text2);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.4px}
.form-input{width:100%;height:44px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;transition:all 0.15s}
.form-input:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(0,87,255,0.08)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.form-select{width:100%;height:44px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;cursor:pointer;transition:all 0.15s}
.form-select:focus{border-color:var(--primary);background:#fff}
.payment-methods{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px}
.payment-option{border:1.5px solid var(--border);border-radius:12px;padding:14px;cursor:pointer;transition:all 0.15s;text-align:center}
.payment-option:hover{border-color:var(--primary);background:var(--primary-light)}
.payment-option.selected{border-color:var(--primary);background:var(--primary-light)}
.payment-icon{font-size:28px;margin-bottom:6px}
.payment-name{font-size:12px;font-weight:600;color:var(--text)}
.modal-actions{display:flex;gap:10px;margin-top:24px}
.btn-back{flex:0 0 auto;height:46px;padding:0 20px;background:none;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;font-family:var(--font-body);color:var(--text2);transition:all 0.15s}
.btn-back:hover{border-color:var(--text);color:var(--text)}
.btn-next{flex:1;height:46px;background:var(--primary);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;font-family:var(--font-body);transition:all 0.2s}
.btn-next:hover{background:var(--primary-dark)}
.order-confirm{text-align:center;padding:20px 0}
.order-confirm-icon{font-size:64px;margin-bottom:16px}
.order-confirm h3{font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--text);margin-bottom:8px}
.order-confirm p{font-size:14px;color:var(--text2);line-height:1.6}
.order-code{display:inline-block;background:var(--primary-light);color:var(--primary);font-family:monospace;font-size:18px;font-weight:700;padding:10px 20px;border-radius:10px;margin:16px 0;letter-spacing:2px}
.btn-track{display:inline-flex;align-items:center;gap:6px;height:44px;padding:0 24px;background:var(--primary);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;font-family:var(--font-body);transition:all 0.2s;text-decoration:none;margin-top:8px}

/* ── TOAST ── */
.toast-container{position:fixed;bottom:24px;right:24px;z-index:2000;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast{background:#1a1a2e;color:#fff;padding:12px 18px;border-radius:12px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:10px;box-shadow:0 8px 32px rgba(0,0,0,0.2);transform:translateX(110%);transition:transform 0.3s cubic-bezier(0.32,0.72,0,1);pointer-events:all;max-width:280px}
.toast.show{transform:translateX(0)}
.toast-icon{font-size:16px;flex-shrink:0}

/* ── PAGINATION ── */
.pagination{display:flex;justify-content:center;align-items:center;gap:6px;margin-top:32px}
.pg-btn{width:36px;height:36px;border-radius:8px;border:1px solid var(--border);background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:500;color:var(--text2);cursor:pointer;transition:all 0.15s;text-decoration:none}
.pg-btn:hover,.pg-btn.active{background:var(--primary);border-color:var(--primary);color:#fff}
.pg-btn.disabled{opacity:0.4;pointer-events:none}

/* ── EMPTY STATE ── */
.empty-state{text-align:center;padding:60px 20px;color:var(--text2)}
.empty-state-icon{font-size:56px;margin-bottom:16px;opacity:0.4}
.empty-state h3{font-size:18px;font-weight:600;color:var(--text);margin-bottom:8px}
.empty-state p{font-size:14px}

/* ── RESPONSIVE ── */
@media(max-width:900px){
  .shop-container{grid-template-columns:1fr}
  .sidebar{position:static;display:none}
  .sidebar.mobile-open{display:block}
  .hamburger{display:block}
}
@media(max-width:640px){
  .products-grid{grid-template-columns:repeat(auto-fill,minmax(160px,1fr))}
  .product-img{height:140px;font-size:44px}
  .cart-drawer{width:100%;max-width:100%}
  .modal{border-radius:16px}
  .form-row{grid-template-columns:1fr}
  .payment-methods{grid-template-columns:1fr 1fr}
}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-inner">
    <a href="/" class="logo">Wow<span>ow</span></a>
    <div class="nav-links" id="nav-links">
      <a href="/">Início</a>
      <a href="/loja" class="active">Loja</a>
      <a href="#" id="nav-rastrear" onclick="openTracking();return false;">Rastrear Pedido</a>
    </div>
    <div style="margin-left:auto;display:flex;align-items:center;gap:10px">
      <span id="nav-user-info" style="font-size:13px;font-weight:500;color:var(--text2);display:none"></span>
      <a class="cart-btn" id="open-cart" href="#">
        🛒 Carrinho
        <span class="cart-badge" id="cart-badge">0</span>
      </a>
      <a id="nav-login-btn" href="/login" style="display:none;padding:8px 16px;background:var(--primary);color:#fff;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none">Entrar</a>
      <button id="nav-logout-btn" onclick="logoutUser()" style="display:none;padding:8px 16px;background:var(--bg2);border:1px solid var(--border);color:var(--text2);border-radius:8px;font-size:13px;font-weight:500;cursor:pointer">Sair</button>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Menu">
      <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="19" y2="6"/><line x1="3" y1="12" x2="19" y2="12"/><line x1="3" y1="18" x2="19" y2="18"/></svg>
    </button>
  </div>
</nav>

<!-- SHOP HERO -->
<div class="shop-hero">
  <div class="shop-hero-inner">
    <div>
      <h1>Loja <span>Wowow</span></h1>
      <p>Compra produtos e agenda a entrega em qualquer ponto de Luanda e arredores.</p>
      <div class="shop-hero-badges">
        <span class="badge">🚀 Entrega em 24h</span>
        <span class="badge">🔒 Pagamento seguro</span>
        <span class="badge">↩️ Devolução fácil</span>
        <span class="badge">📦 Rastreamento em tempo real</span>
      </div>
    </div>
    <div class="search-wrap" style="min-width:280px;max-width:360px;width:100%">
      <span class="search-icon">🔍</span>
      <input type="text" class="filter-search" id="search-global" placeholder="Buscar produtos…" style="height:46px;font-size:15px">
    </div>
  </div>
</div>

<!-- MAIN LAYOUT -->
<div class="shop-container">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-title">Buscar</div>
      <div class="search-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" class="filter-search" id="search-side" placeholder="Nome do produto…">
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-title">Categorias</div>
      <ul class="cat-list" id="cat-list">
        <li class="cat-item active" data-cat="all">Todos <span class="cat-count" id="cnt-all">24</span></li>
        <li class="cat-item" data-cat="alimentos">🍎 Alimentos <span class="cat-count" id="cnt-alimentos">6</span></li>
        <li class="cat-item" data-cat="tecnologia">💻 Tecnologia <span class="cat-count" id="cnt-tecnologia">5</span></li>
        <li class="cat-item" data-cat="vestuario">👕 Vestuário <span class="cat-count" id="cnt-vestuario">5</span></li>
        <li class="cat-item" data-cat="casa">🏠 Casa & Deco <span class="cat-count" id="cnt-casa">4</span></li>
        <li class="cat-item" data-cat="beleza">💄 Beleza <span class="cat-count" id="cnt-beleza">4</span></li>
      </ul>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-title">Preço (Kz)</div>
      <div class="price-range">
        <input type="range" class="range-slider" id="price-max" min="0" max="100000" value="100000" step="1000">
        <div class="range-inputs">
          <input type="number" class="range-input" id="min-price" placeholder="Mín" value="0">
          <input type="number" class="range-input" id="max-price" placeholder="Máx" value="100000">
        </div>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-title">Ordenar por</div>
      <select class="sort-select" id="sort-select">
        <option value="default">Relevância</option>
        <option value="price-asc">Preço: Menor → Maior</option>
        <option value="price-desc">Preço: Maior → Menor</option>
        <option value="rating">Mais avaliados</option>
        <option value="new">Mais recentes</option>
      </select>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-title">Avaliação mínima</div>
      <div class="rating-filter">
        <label class="rating-option"><input type="radio" name="rating" value="0" checked> <span class="stars">★★★★★</span> Todas</label>
        <label class="rating-option"><input type="radio" name="rating" value="4"> <span class="stars">★★★★</span>+ (4+)</label>
        <label class="rating-option"><input type="radio" name="rating" value="3"> <span class="stars">★★★</span>+ (3+)</label>
      </div>
    </div>

    <button class="btn-clear" id="btn-clear">✕ Limpar filtros</button>
  </aside>

  <!-- PRODUCTS -->
  <div class="shop-main">
    <div class="shop-toolbar">
      <div class="results-info">A mostrar <strong id="results-count">0</strong> produtos</div>
      <div class="view-toggle">
        <button class="view-btn active" id="view-grid" title="Grelha">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>
        </button>
        <button class="view-btn" id="view-list" title="Lista">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><rect x="1" y="2" width="14" height="3" rx="1"/><rect x="1" y="7" width="14" height="3" rx="1"/><rect x="1" y="12" width="14" height="3" rx="1"/></svg>
        </button>
      </div>
    </div>

    <div class="products-grid" id="products-grid"></div>

    <div class="pagination" id="pagination"></div>
  </div>
</div>

<!-- CART DRAWER -->
<div class="cart-overlay" id="cart-overlay"></div>
<div class="cart-drawer" id="cart-drawer">
  <div class="cart-header">
    <h2>🛒 Carrinho</h2>
    <button class="cart-close" id="close-cart">✕</button>
  </div>
  <div class="cart-items" id="cart-items">
    <div class="cart-empty" id="cart-empty">
      <div class="cart-empty-icon">🛍️</div>
      <h3>Carrinho vazio</h3>
      <p>Adiciona produtos para começar a comprar.</p>
    </div>
  </div>
  <div class="cart-footer" id="cart-footer" style="display:none">
    <div class="cart-summary">
      <div class="summary-row"><span>Subtotal</span><span id="subtotal">0 Kz</span></div>
      <div class="summary-row"><span>Entrega</span><span id="delivery-fee">1.500 Kz</span></div>
      <div class="summary-row total"><span>Total</span><span id="total">0 Kz</span></div>
    </div>
    <button class="btn-checkout" id="btn-checkout">
      💳 Finalizar Compra →
    </button>
    <button class="btn-continue" id="btn-continue">← Continuar a comprar</button>
  </div>
</div>

<!-- CHECKOUT MODAL -->
<div class="modal-overlay" id="checkout-modal">
  <div class="modal" id="modal-box">
    <div class="modal-head">
      <h2 id="modal-title">Finalizar Compra</h2>
      <button class="modal-close" id="close-modal">✕</button>
    </div>
    <div class="modal-body" id="modal-body"></div>
  </div>
</div>

<!-- TOAST -->
<div class="toast-container" id="toast-container"></div>

<script>
// ── PRODUCTS DATA ──────────────────────────────────────────
const PRODUCTS = JSON.parse('<?php echo addslashes($produtosJs->toJson()); ?>');

// ── STATE ──────────────────────────────────────────────────
let cart = JSON.parse(localStorage.getItem('wowow_cart') || '[]');
let wishlist = new Set(JSON.parse(localStorage.getItem('wowow_wishlist') || '[]'));
let currentCat = 'all';
let currentSort = 'default';
let searchQ = '';
let minPrice = 0;
let maxPrice = 100000;
let minRating = 0;
let isListView = false;
let checkoutStep = 1;
let orderData = {};

// ── UTILS ──────────────────────────────────────────────────
const fmt = n => n.toLocaleString('pt-AO') + ' Kz';
const saveCart = () => localStorage.setItem('wowow_cart', JSON.stringify(cart));
const saveWish = () => localStorage.setItem('wowow_wishlist', JSON.stringify([...wishlist]));

function showToast(msg, icon='✅'){
  const el = document.createElement('div');
  el.className = 'toast';
  el.innerHTML = `<span class="toast-icon">${icon}</span>${msg}`;
  document.getElementById('toast-container').appendChild(el);
  requestAnimationFrame(()=>{ requestAnimationFrame(()=>{ el.classList.add('show'); }); });
  setTimeout(()=>{
    el.classList.remove('show');
    setTimeout(()=>el.remove(), 300);
  }, 2800);
}

// ── CART ───────────────────────────────────────────────────
function updateBadge(){
  const total = cart.reduce((a,c)=>a+c.qty, 0);
  const badge = document.getElementById('cart-badge');
  badge.textContent = total;
  badge.classList.add('bump');
  setTimeout(()=>badge.classList.remove('bump'), 200);
}

function calcTotals(){
  const sub = cart.reduce((a,c)=>a+c.price*c.qty, 0);
  const delivery = sub > 0 ? 1500 : 0;
  return { sub, delivery, total: sub+delivery };
}

function renderCart(){
  const container = document.getElementById('cart-items');
  const empty = document.getElementById('cart-empty');
  const footer = document.getElementById('cart-footer');
  if(cart.length===0){
    empty.style.display='flex';
    footer.style.display='none';
    container.innerHTML='';
    container.appendChild(empty);
    return;
  }
  empty.style.display='none';
  footer.style.display='block';
  container.innerHTML = cart.map(item=>`
    <div class="cart-item" id="ci-${item.id}">
      <div class="cart-item-img">${item.emoji}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-cat">${item.cat}</div>
        <div class="cart-item-price">${fmt(item.price)}</div>
        <div class="qty-control">
          <button class="qty-btn" onclick="changeQty(${item.id},-1)">−</button>
          <span class="qty-val">${item.qty}</span>
          <button class="qty-btn" onclick="changeQty(${item.id},1)">+</button>
        </div>
      </div>
      <button class="cart-item-remove" onclick="removeFromCart(${item.id})">✕</button>
    </div>
  `).join('');
  const {sub,delivery,total} = calcTotals();
  document.getElementById('subtotal').textContent = fmt(sub);
  document.getElementById('delivery-fee').textContent = fmt(delivery);
  document.getElementById('total').textContent = fmt(total);
}

function addToCart(id){
  const p = PRODUCTS.find(x=>x.id===id);
  const existing = cart.find(x=>x.id===id);
  if(existing){ existing.qty++; }
  else { cart.push({id,name:p.name,price:p.price,emoji:p.emoji,cat:p.cat,qty:1}); }
  saveCart();
  updateBadge();
  renderCart();
  showToast(`${p.name} adicionado!`);
}

function removeFromCart(id){
  cart = cart.filter(x=>x.id!==id);
  saveCart();
  updateBadge();
  renderCart();
}

function changeQty(id,delta){
  const item = cart.find(x=>x.id===id);
  if(!item) return;
  item.qty = Math.max(1, item.qty+delta);
  saveCart();
  updateBadge();
  renderCart();
}

function openCart(){
  document.getElementById('cart-overlay').classList.add('open');
  document.getElementById('cart-drawer').classList.add('open');
  renderCart();
}

function closeCart(){
  document.getElementById('cart-overlay').classList.remove('open');
  document.getElementById('cart-drawer').classList.remove('open');
}

// ── WISHLIST ───────────────────────────────────────────────
function toggleWish(id){
  if(wishlist.has(id)){ wishlist.delete(id); showToast('Removido dos favoritos','💔'); }
  else { wishlist.add(id); showToast('Adicionado aos favoritos','❤️'); }
  saveWish();
  document.querySelectorAll(`.wish-${id}`).forEach(b=>{
    b.classList.toggle('active', wishlist.has(id));
    b.textContent = wishlist.has(id) ? '❤️' : '🤍';
  });
}

// ── PRODUCTS RENDER ────────────────────────────────────────
function getFiltered(){
  return PRODUCTS.filter(p=>{
    if(currentCat!=='all' && p.cat!==currentCat) return false;
    if(p.price<minPrice || p.price>maxPrice) return false;
    if(p.rating<minRating) return false;
    if(searchQ && !p.name.toLowerCase().includes(searchQ.toLowerCase())) return false;
    return true;
  }).sort((a,b)=>{
    if(currentSort==='price-asc') return a.price-b.price;
    if(currentSort==='price-desc') return b.price-a.price;
    if(currentSort==='rating') return b.rating-a.rating;
    if(currentSort==='new') return b.id-a.id;
    return 0;
  });
}

function renderProducts(){
  const list = getFiltered();
  const grid = document.getElementById('products-grid');
  document.getElementById('results-count').textContent = list.length;
  if(list.length===0){
    grid.innerHTML=`<div class="empty-state" style="grid-column:1/-1">
      <div class="empty-state-icon">🔍</div>
      <h3>Nenhum produto encontrado</h3>
      <p>Tenta outros filtros ou termos de pesquisa.</p>
    </div>`;
    return;
  }
  grid.innerHTML = list.map(p=>`
    <div class="product-card" onclick="">
      <div class="product-img">
        ${p.badge?`<span class="product-badge-tag ${p.badge==='Novo'?'new':p.badge==='Sale'?'sale':''}">${p.badge}</span>`:''}
        <span class="wishlist-btn wish-${p.id} ${wishlist.has(p.id)?'active':''}" onclick="event.stopPropagation();toggleWish(${p.id})">${wishlist.has(p.id)?'❤️':'🤍'}</span>
        ${p.emoji}
      </div>
      <div class="product-body">
        <div class="product-cat">${p.cat}</div>
        <div class="product-name">${p.name}</div>
        <div class="product-rating">
          <span class="stars">${'★'.repeat(Math.floor(p.rating))}${'☆'.repeat(5-Math.floor(p.rating))}</span>
          <span>${p.rating} (${p.reviews})</span>
        </div>
        <div class="product-price-row">
          <div>
            <div class="product-price">${fmt(p.price)}</div>
            ${p.oldPrice?`<div class="product-price-old">${fmt(p.oldPrice)}</div>`:''}
          </div>
          <button class="btn-add" onclick="event.stopPropagation();addToCart(${p.id})">+ Carrinho</button>
        </div>
      </div>
    </div>
  `).join('');
  // category counts
  document.getElementById('cnt-all').textContent = PRODUCTS.length;
  ['alimentos','tecnologia','vestuario','casa','beleza'].forEach(cat=>{
    const el = document.getElementById('cnt-'+cat);
    if(el) el.textContent = PRODUCTS.filter(p=>p.cat===cat).length;
  });
}

// ── CHECKOUT ───────────────────────────────────────────────
const DELIVERY_ZONES = ['Luanda Centro','Viana','Cacuaco','Cazenga','Kilamba Kiaxi','Belas','Talatona','Samba'];

function renderCheckoutStep(){
  const modal = document.getElementById('checkout-modal');
  const title = document.getElementById('modal-title');
  const body = document.getElementById('modal-body');
  const {total} = calcTotals();

  if(checkoutStep===1){
    title.textContent = '📦 Dados de Entrega';
    body.innerHTML = `
      <div class="steps">
        <div class="step done"></div><div class="step active"></div><div class="step"></div><div class="step"></div>
      </div>
      <div class="step-labels">
        <span class="step-label active">Entrega</span>
        <span class="step-label">Pagamento</span>
        <span class="step-label">Confirmação</span>
      </div>
      <div class="form-group">
        <label class="form-label">Nome completo</label>
        <input class="form-input" id="f-nome" placeholder="Ex: João Manuel" value="${orderData.nome||''}">
      </div>
      <div class="form-group">
        <label class="form-label">Telefone</label>
        <input class="form-input" id="f-tel" placeholder="+244 9XX XXX XXX" value="${orderData.tel||''}">
      </div>
      <div class="form-group">
        <label class="form-label">Zona de Entrega</label>
        <select class="form-select" id="f-zona">
          ${DELIVERY_ZONES.map(z=>`<option ${orderData.zona===z?'selected':''}>${z}</option>`).join('')}
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Endereço detalhado</label>
        <input class="form-input" id="f-end" placeholder="Rua, Bairro, Nr…" value="${orderData.end||''}">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Data preferida</label>
          <input class="form-input" id="f-data" type="date" value="${orderData.data||''}">
        </div>
        <div class="form-group">
          <label class="form-label">Hora preferida</label>
          <select class="form-select" id="f-hora">
            <option ${orderData.hora==='08h-12h'?'selected':''}>08h-12h</option>
            <option ${orderData.hora==='12h-17h'?'selected':''}>12h-17h</option>
            <option ${orderData.hora==='17h-20h'?'selected':''}>17h-20h</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Observações (opcional)</label>
        <input class="form-input" id="f-obs" placeholder="Ex: Ligar antes de chegar" value="${orderData.obs||''}">
      </div>
      <div class="modal-actions">
        <button class="btn-back" onclick="closeCheckout()">Cancelar</button>
        <button class="btn-next" onclick="goStep2()">Continuar → Pagamento</button>
      </div>
    `;
  } else if(checkoutStep===2){
    title.textContent = '💳 Método de Pagamento';
    body.innerHTML = `
      <div class="steps">
        <div class="step done"></div><div class="step done"></div><div class="step active"></div><div class="step"></div>
      </div>
      <div class="step-labels">
        <span class="step-label">Entrega</span>
        <span class="step-label active">Pagamento</span>
        <span class="step-label">Confirmação</span>
      </div>
      <div class="payment-methods" id="pay-methods">
        <div class="payment-option ${orderData.pay==='multicaixa'?'selected':''}" onclick="selectPay('multicaixa',this)">
          <div class="payment-icon">🏦</div>
          <div class="payment-name">Multicaixa</div>
        </div>
        <div class="payment-option ${orderData.pay==='transferencia'?'selected':''}" onclick="selectPay('transferencia',this)">
          <div class="payment-icon">🔄</div>
          <div class="payment-name">Transferência</div>
        </div>
        <div class="payment-option ${orderData.pay==='dinheiro'?'selected':''}" onclick="selectPay('dinheiro',this)">
          <div class="payment-icon">💵</div>
          <div class="payment-name">Dinheiro</div>
        </div>
        <div class="payment-option ${orderData.pay==='express'?'selected':''}" onclick="selectPay('express',this)">
          <div class="payment-icon">📱</div>
          <div class="payment-name">Express</div>
        </div>
      </div>
      <div id="pay-details"></div>
      <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:14px;margin-top:16px">
        <div style="font-size:12px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:10px">Resumo do Pedido</div>
        ${cart.map(i=>`<div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text2);margin-bottom:6px"><span>${i.emoji} ${i.name} ×${i.qty}</span><span>${fmt(i.price*i.qty)}</span></div>`).join('')}
        <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text2);margin-top:8px;padding-top:8px;border-top:1px solid var(--border)"><span>Entrega</span><span>${fmt(1500)}</span></div>
        <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:700;color:var(--text);margin-top:8px;padding-top:8px;border-top:1px solid var(--border)"><span>Total</span><span style="color:var(--primary)">${fmt(total)}</span></div>
      </div>
      <div class="modal-actions">
        <button class="btn-back" onclick="checkoutStep=1;renderCheckoutStep()">← Voltar</button>
        <button class="btn-next" onclick="goStep3()">Confirmar Pedido →</button>
      </div>
    `;
    if(orderData.pay) renderPayDetails(orderData.pay);
  } else if(checkoutStep===3){
    title.textContent = '✅ Pedido Confirmado!';
    const code = 'WW-' + Math.random().toString(36).substr(2,6).toUpperCase();
    orderData.code = code;
    body.innerHTML = `
      <div class="steps">
        <div class="step done"></div><div class="step done"></div><div class="step done"></div><div class="step done"></div>
      </div>
      <div class="order-confirm">
        <div class="order-confirm-icon">🎉</div>
        <h3>Pedido efectuado com sucesso!</h3>
        <p>O teu pedido foi registado. Receberás uma confirmação por SMS.</p>
        <div class="order-code">${code}</div>
        <p style="font-size:13px;color:var(--text3)">Guarda este código para rastrear o teu pedido</p>
        <br>
        <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:14px;text-align:left;margin:12px 0">
          <div style="font-size:12px;color:var(--text3);margin-bottom:6px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px">Detalhes da Entrega</div>
          <div style="font-size:13px;color:var(--text2)">📍 ${orderData.zona} — ${orderData.end}</div>
          <div style="font-size:13px;color:var(--text2);margin-top:4px">📅 ${orderData.data} | ⏰ ${orderData.hora}</div>
          <div style="font-size:13px;color:var(--text2);margin-top:4px">💳 ${orderData.pay}</div>
        </div>
        <a href="/" class="btn-track">🔍 Rastrear Pedido</a>
      </div>
    `;
    // Clear cart
    cart = [];
    saveCart();
    updateBadge();
    renderCart();
  }
  modal.classList.add('open');
}

function selectPay(method, el){
  orderData.pay = method;
  document.querySelectorAll('.payment-option').forEach(o=>o.classList.remove('selected'));
  el.classList.add('selected');
  renderPayDetails(method);
}

function renderPayDetails(method){
  const el = document.getElementById('pay-details');
  if(!el) return;
  if(method==='multicaixa'){
    el.innerHTML=`<div class="form-group"><label class="form-label">Referência Multicaixa</label><input class="form-input" placeholder="Ex: 123456789" id="f-mc"></div>`;
  } else if(method==='transferencia'){
    el.innerHTML=`<div style="background:var(--primary-light);border:1px solid rgba(0,87,255,0.2);border-radius:10px;padding:12px;font-size:13px;color:var(--primary)">
      <strong>Dados para transferência:</strong><br>BFA — IBAN: AO06.0006.0000.0000.0000.1012.3 · Wowow Entregas Lda
    </div>`;
  } else if(method==='dinheiro'){
    el.innerHTML=`<div style="background:var(--green-light);border:1px solid rgba(13,191,122,0.25);border-radius:10px;padding:12px;font-size:13px;color:#0F6E56">
      💵 O estafeta aceitará o pagamento em dinheiro no momento da entrega.
    </div>`;
  } else if(method==='express'){
    el.innerHTML=`<div class="form-group"><label class="form-label">Número Express</label><input class="form-input" placeholder="+244 9XX XXX XXX" id="f-exp"></div>`;
  }
}

function goStep2(){
  const nome = document.getElementById('f-nome').value.trim();
  const tel = document.getElementById('f-tel').value.trim();
  const end = document.getElementById('f-end').value.trim();
  const data = document.getElementById('f-data').value;
  if(!nome||!tel||!end||!data){ showToast('Preenche todos os campos obrigatórios','⚠️'); return; }
  orderData.nome=nome; orderData.tel=tel;
  orderData.zona=document.getElementById('f-zona').value;
  orderData.end=end; orderData.data=data;
  orderData.hora=document.getElementById('f-hora').value;
  orderData.obs=document.getElementById('f-obs')?.value||'';
  checkoutStep=2;
  renderCheckoutStep();
}

function goStep3(){
  if(!orderData.pay){ showToast('Escolhe um método de pagamento','⚠️'); return; }
  checkoutStep=3;
  renderCheckoutStep();
}

function openCheckout(){
  if(cart.length===0){ showToast('O carrinho está vazio','⚠️'); return; }
  checkoutStep=1;
  renderCheckoutStep();
}

function closeCheckout(){
  document.getElementById('checkout-modal').classList.remove('open');
}

// ── EVENTS ─────────────────────────────────────────────────
document.getElementById('open-cart').addEventListener('click', e=>{ e.preventDefault(); openCart(); });
document.getElementById('close-cart').addEventListener('click', closeCart);
document.getElementById('cart-overlay').addEventListener('click', closeCart);
document.getElementById('btn-checkout').addEventListener('click', ()=>{ closeCart(); openCheckout(); });
document.getElementById('btn-continue').addEventListener('click', closeCart);
document.getElementById('close-modal').addEventListener('click', closeCheckout);
document.getElementById('modal-box').addEventListener('click', e=>e.stopPropagation());
document.getElementById('checkout-modal').addEventListener('click', closeCheckout);

document.getElementById('hamburger').addEventListener('click', ()=>{
  document.getElementById('nav-links').classList.toggle('open');
});

document.querySelectorAll('.cat-item').forEach(item=>{
  item.addEventListener('click', ()=>{
    document.querySelectorAll('.cat-item').forEach(i=>i.classList.remove('active'));
    item.classList.add('active');
    currentCat = item.dataset.cat;
    renderProducts();
  });
});

document.getElementById('sort-select').addEventListener('change', e=>{ currentSort=e.target.value; renderProducts(); });
document.getElementById('price-max').addEventListener('input', e=>{ maxPrice=+e.target.value; document.getElementById('max-price').value=maxPrice; renderProducts(); });
document.getElementById('max-price').addEventListener('input', e=>{ maxPrice=+e.target.value||100000; document.getElementById('price-max').value=maxPrice; renderProducts(); });
document.getElementById('min-price').addEventListener('input', e=>{ minPrice=+e.target.value||0; renderProducts(); });
document.querySelectorAll('[name="rating"]').forEach(r=>r.addEventListener('change', e=>{ minRating=+e.target.value; renderProducts(); }));

function syncSearch(val){
  searchQ=val;
  document.getElementById('search-global').value=val;
  document.getElementById('search-side').value=val;
  renderProducts();
}
document.getElementById('search-global').addEventListener('input', e=>syncSearch(e.target.value));
document.getElementById('search-side').addEventListener('input', e=>syncSearch(e.target.value));

document.getElementById('btn-clear').addEventListener('click', ()=>{
  currentCat='all'; currentSort='default'; searchQ=''; minPrice=0; maxPrice=100000; minRating=0;
  document.querySelectorAll('.cat-item').forEach(i=>i.classList.remove('active'));
  document.querySelector('.cat-item[data-cat="all"]').classList.add('active');
  document.getElementById('sort-select').value='default';
  document.getElementById('price-max').value=100000;
  document.getElementById('max-price').value=100000;
  document.getElementById('min-price').value=0;
  document.querySelector('[name="rating"][value="0"]').checked=true;
  syncSearch('');
});

document.getElementById('view-grid').addEventListener('click', ()=>{
  isListView=false;
  document.getElementById('products-grid').classList.remove('list-view');
  document.getElementById('view-grid').classList.add('active');
  document.getElementById('view-list').classList.remove('active');
});
document.getElementById('view-list').addEventListener('click', ()=>{
  isListView=true;
  document.getElementById('products-grid').classList.add('list-view');
  document.getElementById('view-list').classList.add('active');
  document.getElementById('view-grid').classList.remove('active');
});
</script>

<!-- ── AUTH GATE MODAL ── -->
<div class="modal-overlay" id="auth-modal" style="z-index:2000">
  <div class="modal-box" id="auth-modal-box" style="background:#fff;border-radius:24px;width:100%;max-width:420px;padding:40px 36px;box-shadow:0 24px 80px rgba(0,87,255,0.15);text-align:center">
    <div style="width:64px;height:64px;background:var(--primary-light);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 20px">🔒</div>
    <h2 style="font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--text);margin-bottom:8px">Acesso Necessário</h2>
    <p style="font-size:14px;color:var(--text2);line-height:1.6;margin-bottom:28px">Precisas de ter uma conta para fazer compras e acompanhar as tuas encomendas.</p>
    <div style="display:flex;gap:12px;justify-content:center">
      <a href="/login" style="flex:1;height:46px;background:var(--primary);color:#fff;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;display:flex;align-items:center;justify-content:center">Entrar / Registar</a>
      <button onclick="document.getElementById('auth-modal').classList.remove('open')" style="flex:1;height:46px;background:var(--bg2);border:1px solid var(--border);border-radius:10px;font-size:14px;font-weight:600;color:var(--text2);cursor:pointer">Só a ver</button>
    </div>
  </div>
</div>

<!-- ── TRACKING MODAL ── -->
<div class="modal-overlay" id="tracking-modal" style="z-index:1500">
  <div style="background:#fff;border-radius:24px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,87,255,0.15);padding:32px" onclick="event.stopPropagation()">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
      <div>
        <h2 style="font-family:var(--font-head);font-size:20px;font-weight:700;color:var(--text)">🔍 Rastrear Pedido</h2>
        <p style="font-size:13px;color:var(--text3);margin-top:3px">Acompanha a trajectória da tua encomenda</p>
      </div>
      <button onclick="document.getElementById('tracking-modal').classList.remove('open')" style="width:36px;height:36px;background:var(--bg2);border:1px solid var(--border);border-radius:9px;font-size:18px;cursor:pointer;color:var(--text2);display:flex;align-items:center;justify-content:center">✕</button>
    </div>
    <div style="display:flex;gap:10px;margin-bottom:20px">
      <input id="track-input" placeholder="Ex: WOW-20260610-1234" style="flex:1;height:44px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);outline:none;transition:border-color 0.15s" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'">
      <button onclick="trackOrder()" style="height:44px;padding:0 20px;background:var(--primary);color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer">Rastrear</button>
    </div>
    <div id="tracking-result" style="display:none"></div>
    <div id="my-orders-section">
      <div style="font-size:12px;font-weight:600;color:var(--text3);letter-spacing:0.5px;text-transform:uppercase;margin-bottom:12px">As Minhas Encomendas</div>
      <div id="my-orders-list"></div>
    </div>
  </div>
</div>

<script>
// ── AUTH SYSTEM ──────────────────────────────────────────────────────────────
const DEMO_USERS = [
  {id:1, name:'Carlos Silva', email:'carlos@wowow.ao', senha:'Admin@123', role:'superadmin'},
  {id:2, name:'Rosa Alves', email:'rosa@wowow.ao', senha:'Admin@123', role:'admin'},
  {id:3, name:'Ana Fernandes', email:'ana@example.com', senha:'Ana@123', role:'cliente'},
];

function getCurrentUser(){
  try { return JSON.parse(localStorage.getItem('wowow_user') || 'null'); } catch(e){ return null; }
}
function logoutUser(){
  localStorage.removeItem('wowow_user');
  updateAuthUI();
  showToast('Sessão terminada', '👋');
}
function updateAuthUI(){
  const user = getCurrentUser();
  const info = document.getElementById('nav-user-info');
  const loginBtn = document.getElementById('nav-login-btn');
  const logoutBtn = document.getElementById('nav-logout-btn');
  if(user){
    info.textContent = '👤 ' + user.name.split(' ')[0];
    info.style.display = 'inline';
    loginBtn.style.display = 'none';
    logoutBtn.style.display = 'inline';
  } else {
    info.style.display = 'none';
    loginBtn.style.display = 'inline';
    logoutBtn.style.display = 'none';
  }
}

// ── GUARD: intercept checkout ─────────────────────────────────────────────────
const _origOpenCheckout = window.openCheckout;
document.addEventListener('DOMContentLoaded', ()=>{
  updateAuthUI();
  // render my orders if modal is opened
});

// Patch checkout button
setTimeout(()=>{
  const btn = document.getElementById('btn-checkout');
  if(btn){
    btn.addEventListener('click', e=>{
      if(!getCurrentUser()){
        e.stopImmediatePropagation();
        closeCart();
        document.getElementById('auth-modal').classList.add('open');
      }
    }, true); // capture phase — fires before other listeners
  }
}, 100);

// ── TRACKING ──────────────────────────────────────────────────────────────────
function openTracking(){
  const user = getCurrentUser();
  if(!user){
    document.getElementById('auth-modal').classList.add('open');
    return;
  }
  renderMyOrders();
  document.getElementById('tracking-modal').classList.add('open');
}

function getMyOrders(){
  const user = getCurrentUser();
  if(!user) return [];
  const all = JSON.parse(localStorage.getItem('wowow_orders') || '[]');
  return all.filter(o => o.userId === user.id);
}

const TRACKING_STAGES = [
  {icon:'✅', label:'Pedido Confirmado', desc:'O teu pedido foi recebido e confirmado'},
  {icon:'📦', label:'A preparar', desc:'A equipa está a preparar o teu pedido'},
  {icon:'🚚', label:'Em trânsito', desc:'O estafeta está a caminho'},
  {icon:'📍', label:'Perto de ti', desc:'O estafeta está próximo da tua localização'},
  {icon:'🎉', label:'Entregue', desc:'Pedido entregue com sucesso'},
];

function getTrackingStage(status){
  const map = {'confirmado':0,'preparando':1,'transito':2,'proximo':3,'entregue':4};
  return map[status] ?? 0;
}

function renderTrackingWidget(order){
  const stage = getTrackingStage(order.status || 'confirmado');
  const stagesHtml = TRACKING_STAGES.map((s,i)=>`
    <div style="display:flex;align-items:flex-start;gap:12px;padding:10px 0;${i<TRACKING_STAGES.length-1?'border-bottom:1px dashed var(--border)':''}">
      <div style="width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;background:${i<=stage?'var(--primary-light)':'var(--bg2)'};">${s.icon}</div>
      <div style="flex:1">
        <div style="font-size:13px;font-weight:600;color:${i<=stage?'var(--text)':'var(--text3)'}">${s.label}</div>
        <div style="font-size:12px;color:var(--text3);margin-top:2px">${s.desc}</div>
      </div>
      <div style="flex-shrink:0;width:20px;height:20px;border-radius:50%;border:2px solid ${i<=stage?'var(--primary)':'var(--border)'};background:${i===stage?'var(--primary)':i<stage?'var(--green-light)':'transparent'};display:flex;align-items:center;justify-content:center;font-size:10px;color:${i<=stage?'var(--primary)':'var(--text3)'}">
        ${i<stage?'✓':i===stage?'●':''}
      </div>
    </div>
  `).join('');
  return `
    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:16px;padding:20px;margin-bottom:16px">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
        <div>
          <div style="font-size:14px;font-weight:700;color:var(--text)">${order.code}</div>
          <div style="font-size:12px;color:var(--text3);margin-top:3px">📅 ${order.date} · ${order.items} produto(s)</div>
        </div>
        <div style="font-size:13px;font-weight:700;color:var(--primary)">${order.total}</div>
      </div>
      <div>${stagesHtml}</div>
      ${order.estafeta?`<div style="margin-top:14px;padding:10px 14px;background:#fff;border:1px solid var(--border);border-radius:10px;font-size:12px;color:var(--text2)">🛵 Estafeta: <strong>${order.estafeta}</strong></div>`:''}
    </div>
  `;
}

function renderMyOrders(){
  const orders = getMyOrders();
  const container = document.getElementById('my-orders-list');
  if(orders.length===0){
    container.innerHTML = `<div style="text-align:center;padding:32px;background:var(--bg2);border-radius:12px;color:var(--text3);font-size:13px">Ainda não tens encomendas.<br>Faz a tua primeira compra! 🛒</div>`;
    return;
  }
  container.innerHTML = orders.map(renderTrackingWidget).join('');
}

function trackOrder(){
  const code = document.getElementById('track-input').value.trim();
  const result = document.getElementById('tracking-result');
  if(!code){ result.innerHTML=''; result.style.display='none'; return; }
  const all = JSON.parse(localStorage.getItem('wowow_orders') || '[]');
  const order = all.find(o => o.code.toLowerCase() === code.toLowerCase());
  if(!order){
    result.style.display='block';
    result.innerHTML=`<div style="background:#FFF0F0;border:1px solid rgba(220,38,38,0.15);border-radius:12px;padding:16px;text-align:center;color:var(--text2);font-size:13px;margin-bottom:16px">❌ Código não encontrado. Verifica o código do teu pedido.</div>`;
    return;
  }
  result.style.display='block';
  result.innerHTML = renderTrackingWidget(order);
}

document.getElementById('tracking-modal').addEventListener('click', ()=>{
  document.getElementById('tracking-modal').classList.remove('open');
});
document.getElementById('auth-modal').addEventListener('click', ()=>{
  document.getElementById('auth-modal').classList.remove('open');
});
document.getElementById('auth-modal').querySelector('.modal-box').addEventListener('click', e=>e.stopPropagation());

// ── SAVE ORDER on checkout complete ──────────────────────────────────────────
// Patch: intercept the checkout confirmation to persist order
const _origRenderStep = window.renderCheckoutStep;
// We'll hook into the existing checkout confirm by observing modal content changes
const _checkoutObserver = new MutationObserver(mutations=>{
  mutations.forEach(m=>{
    m.addedNodes.forEach(n=>{
      if(n.nodeType===1 && n.querySelector && n.querySelector('.btn-track')){
        // Step 3 rendered — save order
        const codeEl = n.querySelector('[style*="font-size:28px"]') || n.querySelector('div[style*="font-weight:700"][style*="color:var(--primary)"]');
        setTimeout(()=>{ saveCurrentOrder(); }, 100);
      }
    });
  });
});

function saveCurrentOrder(){
  const user = getCurrentUser();
  if(!user) return;
  const codeEl = document.querySelector('#modal-body [style*="font-size:28px"], #modal-body .order-code');
  const code = codeEl ? codeEl.textContent.trim() : 'WOW-' + Date.now();
  const totals = calcTotals();
  const orders = JSON.parse(localStorage.getItem('wowow_orders') || '[]');
  // avoid duplicates
  if(orders.find(o=>o.code===code)) return;
  orders.push({
    id: Date.now(),
    userId: user.id,
    code,
    date: new Date().toLocaleDateString('pt-AO'),
    items: cart.length,
    total: fmt(totals.total),
    status: 'confirmado',
    estafeta: null,
  });
  localStorage.setItem('wowow_orders', JSON.stringify(orders));
}

const modalBody = document.getElementById('modal-body');
if(modalBody) _checkoutObserver.observe(modalBody, {childList:true, subtree:true});
</script>
</body>
</html>

