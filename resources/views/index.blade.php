<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wowow — Entregas Rápidas em Angola</title>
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
}
html{scroll-behavior:smooth}
body{font-family:var(--font-body);color:var(--text);background:var(--bg);overflow-x:hidden}

/* NAV */
nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  background:rgba(255,255,255,0.92);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);
  height:70px;display:flex;align-items:center;
}
.nav-inner{max-width:1200px;margin:0 auto;padding:0 24px;width:100%;display:flex;align-items:center;gap:32px}
.logo{font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--primary);text-decoration:none;letter-spacing:-0.5px}
.logo span{color:var(--accent)}
.nav-links{display:flex;align-items:center;gap:4px;margin-left:auto}
.nav-links a{
  padding:8px 16px;border-radius:8px;
  color:var(--text2);font-size:14px;font-weight:500;
  text-decoration:none;transition:all 0.15s;
}
.nav-links a:hover{background:var(--bg2);color:var(--text)}
.nav-links a.active{color:var(--primary)}
.nav-cta{
  background:var(--primary);color:#fff!important;
  padding:9px 20px!important;border-radius:8px!important;
  font-weight:600!important;transition:all 0.2s!important;
}
.nav-cta:hover{background:var(--primary-dark)!important;transform:translateY(-1px)!important}
.hamburger{display:none;background:none;border:none;cursor:pointer;padding:4px;color:var(--text)}

/* HERO */
.hero{
  min-height:100vh;
  display:flex;align-items:center;
  padding:120px 24px 80px;
  position:relative;
  overflow:hidden;
}
.hero-bg{
  position:absolute;inset:0;
  background:linear-gradient(135deg, #EEF3FF 0%, #F7F8FC 50%, #FFF4EE 100%);
  z-index:0;
}
.hero-circle{
  position:absolute;
  border-radius:50%;
  opacity:0.12;
}
.hero-circle-1{
  width:600px;height:600px;
  background:var(--primary);
  top:-200px;right:-100px;
}
.hero-circle-2{
  width:400px;height:400px;
  background:var(--accent);
  bottom:-150px;left:-80px;
}
.hero-inner{
  max-width:1200px;margin:0 auto;width:100%;
  display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;
  position:relative;z-index:1;
}
.hero-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:#fff;border:1px solid var(--border);
  border-radius:99px;padding:6px 14px 6px 8px;
  font-size:13px;font-weight:500;color:var(--text2);
  margin-bottom:24px;box-shadow:var(--shadow2);
}
.hero-badge-dot{
  width:24px;height:24px;background:var(--primary-light);
  border-radius:50%;display:flex;align-items:center;justify-content:center;
  font-size:13px;
}
h1{
  font-family:var(--font-head);font-size:clamp(40px,5vw,68px);
  font-weight:700;line-height:1.1;letter-spacing:-1.5px;
  color:var(--text);margin-bottom:20px;
}
h1 .highlight{color:var(--primary)}
h1 .accent{color:var(--accent)}
.hero-sub{
  font-size:18px;color:var(--text2);line-height:1.7;
  max-width:480px;margin-bottom:36px;
}
.hero-actions{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.btn{
  display:inline-flex;align-items:center;gap:8px;
  padding:14px 28px;border-radius:var(--r);
  font-family:var(--font-body);font-size:15px;font-weight:600;
  cursor:pointer;border:none;text-decoration:none;transition:all 0.2s;
}
.btn-primary{background:var(--primary);color:#fff}
.btn-primary:hover{background:var(--primary-dark);transform:translateY(-2px);box-shadow:var(--shadow)}
.btn-outline{background:#fff;color:var(--text);border:1.5px solid var(--border)}
.btn-outline:hover{border-color:var(--primary);color:var(--primary)}
.hero-stats{
  display:flex;gap:32px;margin-top:44px;
  padding-top:32px;border-top:1px solid var(--border);
}
.stat-num{font-family:var(--font-head);font-size:28px;font-weight:700;color:var(--text)}
.stat-label{font-size:13px;color:var(--text3);margin-top:2px}

/* HERO VISUAL */
.hero-visual{position:relative;display:flex;justify-content:center;align-items:center}
.hero-phone{
  width:280px;height:480px;
  background:#fff;border-radius:36px;
  border:8px solid var(--text);
  box-shadow:24px 24px 0 var(--primary),var(--shadow);
  overflow:hidden;position:relative;
  display:flex;flex-direction:column;
}
.phone-top{background:var(--primary);padding:20px 16px 16px;color:#fff}
.phone-top-label{font-size:11px;opacity:0.7;margin-bottom:4px}
.phone-code{font-family:var(--font-head);font-size:22px;font-weight:700}
.phone-status{
  display:inline-flex;align-items:center;gap:5px;
  background:rgba(255,255,255,0.2);border-radius:99px;
  padding:3px 10px;font-size:11px;margin-top:8px;
}
.phone-status::before{content:'';width:6px;height:6px;background:#4ade80;border-radius:50%}
.phone-body{padding:16px;flex:1}
.track-item{
  display:flex;align-items:flex-start;gap:10px;
  padding:10px 0;border-bottom:1px solid var(--border);
}
.track-item:last-child{border:none}
.t-dot{
  width:28px;height:28px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:13px;flex-shrink:0;margin-top:2px;
}
.t-dot.done{background:var(--primary-light);color:var(--primary)}
.t-dot.active{background:var(--primary);color:#fff}
.t-dot.wait{background:var(--bg2);color:var(--text3)}
.t-title{font-size:13px;font-weight:600;color:var(--text)}
.t-sub{font-size:11px;color:var(--text3);margin-top:2px}

.float-card{
  position:absolute;
  background:#fff;border-radius:var(--r);
  padding:12px 16px;box-shadow:0 8px 32px rgba(0,0,0,0.12);
  border:1px solid var(--border);
}
.float-card-1{top:30px;left:-60px;animation:float 3s ease-in-out infinite}
.float-card-2{bottom:60px;right:-50px;animation:float 3s ease-in-out infinite 1.5s}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
.fc-icon{font-size:20px;margin-bottom:4px}
.fc-val{font-family:var(--font-head);font-size:18px;font-weight:700;color:var(--text)}
.fc-label{font-size:11px;color:var(--text3)}

/* SECTION */
section{padding:90px 24px}
.section-inner{max-width:1200px;margin:0 auto}
.section-tag{
  display:inline-flex;align-items:center;gap:6px;
  background:var(--primary-light);color:var(--primary);
  font-size:12px;font-weight:600;letter-spacing:0.8px;
  text-transform:uppercase;padding:6px 14px;border-radius:99px;
  margin-bottom:16px;
}
.section-title{
  font-family:var(--font-head);font-size:clamp(28px,4vw,48px);
  font-weight:700;letter-spacing:-1px;line-height:1.15;
  color:var(--text);margin-bottom:14px;
}
.section-sub{font-size:17px;color:var(--text2);line-height:1.7;max-width:560px}

/* SERVICES PREVIEW */
.services-grid{
  display:grid;grid-template-columns:repeat(3,1fr);gap:20px;
  margin-top:52px;
}
.svc-card{
  background:var(--bg);border:1.5px solid var(--border);
  border-radius:var(--r2);padding:28px;
  transition:all 0.25s;cursor:default;
}
.svc-card:hover{border-color:var(--primary);box-shadow:var(--shadow);transform:translateY(-4px)}
.svc-icon{
  width:52px;height:52px;border-radius:14px;
  background:var(--primary-light);
  display:flex;align-items:center;justify-content:center;
  font-size:24px;margin-bottom:20px;
}
.svc-card:hover .svc-icon{background:var(--primary);filter:brightness(1.2)}
.svc-title{font-family:var(--font-head);font-size:18px;font-weight:600;color:var(--text);margin-bottom:10px}
.svc-desc{font-size:14px;color:var(--text2);line-height:1.7}
.svc-link{
  display:inline-flex;align-items:center;gap:6px;
  color:var(--primary);font-size:13px;font-weight:600;
  margin-top:16px;text-decoration:none;
}
.svc-link:hover{gap:10px}

/* HOW IT WORKS */
.how-bg{background:var(--bg2)}
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:0;margin-top:52px;position:relative}
.steps::before{
  content:'';position:absolute;
  top:32px;left:calc(12.5%);right:calc(12.5%);
  height:2px;background:var(--border);z-index:0;
}
.step{display:flex;flex-direction:column;align-items:center;text-align:center;padding:0 16px;position:relative;z-index:1}
.step-num{
  width:64px;height:64px;border-radius:50%;
  background:#fff;border:2px solid var(--border);
  display:flex;align-items:center;justify-content:center;
  font-size:28px;margin-bottom:20px;
  box-shadow:var(--shadow2);
}
.step.active .step-num{background:var(--primary);border-color:var(--primary)}
.step-title{font-family:var(--font-head);font-size:16px;font-weight:600;margin-bottom:8px}
.step-desc{font-size:13px;color:var(--text3);line-height:1.6}

/* TESTIMONIALS */
.testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:52px}
.testi-card{
  background:var(--bg);border:1.5px solid var(--border);
  border-radius:var(--r2);padding:28px;
}
.stars{color:#F59E0B;font-size:14px;margin-bottom:14px}
.testi-text{font-size:14px;color:var(--text2);line-height:1.7;margin-bottom:20px}
.testi-author{display:flex;align-items:center;gap:10px}
.testi-avatar{
  width:38px;height:38px;border-radius:50%;
  background:var(--primary-light);color:var(--primary);
  font-size:14px;font-weight:700;
  display:flex;align-items:center;justify-content:center;
}
.testi-name{font-size:14px;font-weight:600;color:var(--text)}
.testi-role{font-size:12px;color:var(--text3)}

/* CTA BAND */
.cta-band{
  background:var(--primary);
  padding:80px 24px;text-align:center;color:#fff;
}
.cta-band h2{
  font-family:var(--font-head);font-size:clamp(28px,4vw,52px);
  font-weight:700;letter-spacing:-1px;margin-bottom:16px;
}
.cta-band p{font-size:17px;opacity:0.8;margin-bottom:36px}
.btn-white{background:#fff;color:var(--primary);font-weight:700}
.btn-white:hover{background:var(--bg2)}
.btn-white-outline{background:transparent;color:#fff;border:2px solid rgba(255,255,255,0.4)}
.btn-white-outline:hover{background:rgba(255,255,255,0.1)}

/* FOOTER */
footer{background:var(--text);color:#fff;padding:60px 24px 30px}
.footer-inner{max-width:1200px;margin:0 auto}
.footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px}
.footer-logo{font-family:var(--font-head);font-size:26px;font-weight:700;color:#fff;margin-bottom:12px}
.footer-logo span{color:var(--accent)}
.footer-desc{font-size:14px;color:rgba(255,255,255,0.5);line-height:1.7;margin-bottom:20px}
.social-links{display:flex;gap:10px}
.social-btn{
  width:36px;height:36px;border-radius:8px;
  background:rgba(255,255,255,0.08);
  display:flex;align-items:center;justify-content:center;
  font-size:16px;cursor:pointer;transition:all 0.15s;
  text-decoration:none;
}
.social-btn:hover{background:var(--primary)}
.footer-col h4{font-family:var(--font-head);font-size:14px;font-weight:600;margin-bottom:16px;color:rgba(255,255,255,0.9)}
.footer-col a{
  display:block;font-size:14px;color:rgba(255,255,255,0.5);
  text-decoration:none;margin-bottom:10px;transition:color 0.15s;
}
.footer-col a:hover{color:#fff}
.footer-bottom{
  border-top:1px solid rgba(255,255,255,0.1);
  padding-top:24px;display:flex;justify-content:space-between;
  align-items:center;font-size:13px;color:rgba(255,255,255,0.4);
  flex-wrap:wrap;gap:12px;
}

/* MOBILE */
@media(max-width:900px){
  .hamburger{display:block}
  .nav-links{
    display:none;position:fixed;top:70px;left:0;right:0;
    background:#fff;border-bottom:1px solid var(--border);
    flex-direction:column;align-items:stretch;padding:16px;
    gap:4px;
  }
  .nav-links.open{display:flex}
  .nav-links a{padding:12px 16px}
  .hero-inner{grid-template-columns:1fr;text-align:center}
  .hero-sub{margin:0 auto 36px}
  .hero-actions{justify-content:center}
  .hero-stats{justify-content:center}
  .hero-visual{display:none}
  .services-grid{grid-template-columns:1fr}
  .steps{grid-template-columns:1fr 1fr;gap:32px}
  .steps::before{display:none}
  .testi-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr 1fr}
}
@media(max-width:500px){
  .footer-top{grid-template-columns:1fr}
  .steps{grid-template-columns:1fr}
}

/* ANIMATIONS */
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.hero-content>*{animation:fadeUp 0.6s ease both}
.hero-badge{animation-delay:0s}
h1{animation-delay:0.1s}
.hero-sub{animation-delay:0.2s}
.hero-actions{animation-delay:0.3s}
.hero-stats{animation-delay:0.4s}
</style>
</head>
<body>

<nav>
  <div class="nav-inner">
    <a href="/" class="logo">wow<span>ow</span></a>
    <div class="nav-links" id="nav-links">
      <a href="/" class="active">Início</a>
      <a href="/">Serviços</a>
      <a href="/">Rastrear</a>
      <a href="/">Contacto</a>
      <a href="/loja">Loja</a>
      <a href="/" class="nav-cta">Rastrear Pedido</a>
    </div>
    <button class="hamburger" onclick="document.getElementById('nav-links').classList.toggle('open')">☰</button>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-circle hero-circle-1"></div>
  <div class="hero-circle hero-circle-2"></div>
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-badge">
        <div class="hero-badge-dot">🚀</div>
        Entregas em todo Angola
      </div>
      <h1>Entregamos o que<br>precisas, <span class="accent">rápido</span><br>e com <span class="highlight">confiança</span></h1>
      <p class="hero-sub">A Wowow é a plataforma de entregas mais ágil de Angola. Produtos, encomendas e documentos — entregamos em tempo recorde.</p>
      <div class="hero-actions">
        <a href="/" class="btn btn-primary">🔍 Rastrear Pedido</a>
        <a href="/" class="btn btn-outline">Ver Serviços →</a>
      </div>
      <div class="hero-stats">
        <div>
          <div class="stat-num">+12K</div>
          <div class="stat-label">Clientes satisfeitos</div>
        </div>
        <div>
          <div class="stat-num">98%</div>
          <div class="stat-label">Taxa de entrega</div>
        </div>
        <div>
          <div class="stat-num">24h</div>
          <div class="stat-label">Entrega expressa</div>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="float-card float-card-1">
        <div class="fc-icon">📦</div>
        <div class="fc-val">+340</div>
        <div class="fc-label">Entregas hoje</div>
      </div>
      <div class="hero-phone">
        <div class="phone-top">
          <div class="phone-top-label">Código do pedido</div>
          <div class="phone-code">WOW-2025-0847</div>
          <div class="phone-status">Em Trânsito</div>
        </div>
        <div class="phone-body">
          <div style="font-size:12px;font-weight:600;color:var(--text3);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px">Rastreamento</div>
          <div class="track-item"><div class="t-dot done">✓</div><div><div class="t-title">Pedido criado</div><div class="t-sub">09:00 — Luanda Central</div></div></div>
          <div class="track-item"><div class="t-dot done">✓</div><div><div class="t-title">Em preparação</div><div class="t-sub">10:30 — Armazém</div></div></div>
          <div class="track-item"><div class="t-dot active">→</div><div><div class="t-title">Em trânsito</div><div class="t-sub">12:15 — A caminho</div></div></div>
          <div class="track-item"><div class="t-dot wait">○</div><div><div class="t-title">Entregue</div><div class="t-sub">Previsto às 15:00</div></div></div>
        </div>
      </div>
      <div class="float-card float-card-2">
        <div class="fc-icon">⭐</div>
        <div class="fc-val">4.9/5</div>
        <div class="fc-label">Avaliação média</div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES PREVIEW -->
<section style="padding:90px 24px;background:var(--bg)">
  <div class="section-inner">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:52px">
      <div>
        <div class="section-tag">🚚 O que fazemos</div>
        <div class="section-title">Serviços feitos para<br>o teu ritmo</div>
      </div>
      <a href="/" class="btn btn-outline">Ver todos os serviços →</a>
    </div>
    <div class="services-grid">
      <div class="svc-card">
        <div class="svc-icon">⚡</div>
        <div class="svc-title">Entrega Expressa</div>
        <div class="svc-desc">O teu pedido chega no mesmo dia. Perfeito para urgências em Luanda e arredores.</div>
        <a href="/" class="svc-link">Saber mais →</a>
      </div>
      <div class="svc-card">
        <div class="svc-icon">🏢</div>
        <div class="svc-title">Entregas Empresariais</div>
        <div class="svc-desc">Soluções B2B para empresas que precisam de entregas regulares com controlo total.</div>
        <a href="/" class="svc-link">Saber mais →</a>
      </div>
      <div class="svc-card">
        <div class="svc-icon">🗺️</div>
        <div class="svc-title">Entregas Nacional</div>
        <div class="svc-desc">Cobrimos todas as províncias de Angola. Das Pedras Negras ao Lobito.</div>
        <a href="/" class="svc-link">Saber mais →</a>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-bg" style="padding:90px 24px">
  <div class="section-inner" style="text-align:center">
    <div class="section-tag">📋 Como funciona</div>
    <div class="section-title">Simples como 1, 2, 3, 4</div>
    <div class="steps">
      <div class="step">
        <div class="step-num">📱</div>
        <div class="step-title">Faz o pedido</div>
        <div class="step-desc">Liga ou envia mensagem para criar a tua encomenda</div>
      </div>
      <div class="step active">
        <div class="step-num">✅</div>
        <div class="step-title">Confirmamos</div>
        <div class="step-desc">Receberes um código único de rastreamento</div>
      </div>
      <div class="step">
        <div class="step-num">🚚</div>
        <div class="step-title">Recolhemos</div>
        <div class="step-desc">O nosso motorista recolhe no local indicado</div>
      </div>
      <div class="step">
        <div class="step-num">🎉</div>
        <div class="step-title">Entregamos</div>
        <div class="step-desc">Entrega confirmada com assinatura digital</div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section style="padding:90px 24px">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:0">
      <div class="section-tag">💬 Opiniões</div>
      <div class="section-title">O que dizem os nossos clientes</div>
    </div>
    <div class="testi-grid">
      <div class="testi-card">
        <div class="stars">★★★★★</div>
        <div class="testi-text">"Incrível! Fiz o pedido de manhã e o produto chegou antes do almoço. Nunca vi nada assim em Luanda. Recomendo a toda a gente!"</div>
        <div class="testi-author">
          <div class="testi-avatar">MB</div>
          <div><div class="testi-name">Maria Beatriz</div><div class="testi-role">Empresária, Luanda</div></div>
        </div>
      </div>
      <div class="testi-card">
        <div class="stars">★★★★★</div>
        <div class="testi-text">"Uso a Wowow para todas as entregas da minha empresa. Pontualidade impecável e o sistema de rastreamento é excelente. Muito profissionais."</div>
        <div class="testi-author">
          <div class="testi-avatar">CF</div>
          <div><div class="testi-name">Carlos Ferreira</div><div class="testi-role">Director Comercial</div></div>
        </div>
      </div>
      <div class="testi-card">
        <div class="stars">★★★★☆</div>
        <div class="testi-text">"Fui surpreendida com a qualidade do serviço. Rastreei o pedido em tempo real e recebi uma notificação quando chegou. Moderno e eficiente!"</div>
        <div class="testi-author">
          <div class="testi-avatar">AS</div>
          <div><div class="testi-name">Ana Sofia</div><div class="testi-role">Médica, Viana</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<div class="cta-band">
  <div style="max-width:700px;margin:0 auto">
    <h2>Pronto para enviar a tua primeira encomenda?</h2>
    <p>Junte-se a mais de 12.000 clientes satisfeitos em Angola</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="/" class="btn btn-white">📞 Falar connosco</a>
      <a href="/" class="btn btn-white-outline">🔍 Rastrear pedido</a>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div>
        <div class="footer-logo">wow<span>ow</span></div>
        <div class="footer-desc">A plataforma de entregas mais ágil de Angola. Rápidos, confiáveis e sempre ao teu lado.</div>
        <div class="social-links">
          <a href="#" class="social-btn">f</a>
          <a href="#" class="social-btn">in</a>
          <a href="#" class="social-btn">ig</a>
          <a href="https://wa.me/244923000000" class="social-btn">wa</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Páginas</h4>
        <a href="/">Início</a>
        <a href="/">Serviços</a>
        <a href="/">Rastrear</a>
        <a href="/">Contacto</a>
      </div>
      <div class="footer-col">
        <h4>Serviços</h4>
        <a href="/">Entrega Expressa</a>
        <a href="/">Entrega Nacional</a>
        <a href="/">Empresarial</a>
        <a href="/">Documentos</a>
      </div>
      <div class="footer-col">
        <h4>Contacto</h4>
        <a href="tel:+244923000000">+244 923 000 000</a>
        <a href="mailto:geral@wowow.ao">geral@wowow.ao</a>
        <a href="#">Luanda, Angola</a>
        <a href="https://wa.me/244923000000">WhatsApp</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 Wowow. Todos os direitos reservados.</span>
      <span>Feito com ❤️ em Angola</span>
    </div>
  </div>
</footer>

</body>
</html>

