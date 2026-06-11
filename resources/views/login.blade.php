<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Wowow — Entrar / Registar</title>
<link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --primary:#0057FF;--primary-light:#EEF3FF;--primary-dark:#003DBF;
  --accent:#FF6B00;--text:#0A0E1A;--text2:#4A5068;--text3:#9298AE;
  --bg:#FFFFFF;--bg2:#F7F8FC;--bg3:#F0F2FA;--border:#E4E7F0;
  --font-head:'Clash Display',sans-serif;--font-body:'Plus Jakarta Sans',sans-serif;
}
html{scroll-behavior:smooth}
body{font-family:var(--font-body);color:var(--text);background:var(--bg2);min-height:100vh;display:flex;flex-direction:column}
nav{position:fixed;top:0;left:0;right:0;z-index:100;background:rgba(255,255,255,0.95);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);height:70px;display:flex;align-items:center}
.nav-inner{max-width:1200px;margin:0 auto;padding:0 24px;width:100%;display:flex;align-items:center}
.logo{font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--primary);text-decoration:none}
.logo span{color:var(--accent)}
.auth-wrap{flex:1;display:flex;align-items:center;justify-content:center;padding:100px 20px 40px;background:linear-gradient(135deg,#EEF3FF 0%,#F7F8FC 50%,#FFF4EE 100%)}
.auth-box{width:100%;max-width:460px;background:#fff;border:1px solid var(--border);border-radius:28px;box-shadow:0 12px 48px rgba(0,87,255,0.10);overflow:hidden}
.auth-tabs{display:flex;border-bottom:1px solid var(--border)}
.auth-tab{flex:1;height:52px;border:none;background:none;font-family:var(--font-body);font-size:14px;font-weight:600;color:var(--text3);cursor:pointer;transition:all 0.2s;position:relative}
.auth-tab.active{color:var(--primary)}
.auth-tab.active::after{content:'';position:absolute;bottom:0;left:20%;right:20%;height:2px;background:var(--primary);border-radius:2px}
.auth-body{padding:28px 32px 32px}
.auth-logo-wrap{text-align:center;margin-bottom:24px}
.auth-icon{width:56px;height:56px;background:var(--primary-light);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:26px;margin:0 auto 12px}
.auth-title{font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--text)}
.auth-sub{font-size:13px;color:var(--text3);margin-top:4px}
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:12px;font-weight:600;color:var(--text2);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.4px}
.form-input{width:100%;height:46px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;transition:all 0.15s}
.form-input:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(0,87,255,0.08)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.form-select{width:100%;height:46px;border:1.5px solid var(--border);border-radius:10px;padding:0 14px;font-size:14px;font-family:var(--font-body);color:var(--text);background:var(--bg2);outline:none;cursor:pointer}
.input-wrap{position:relative}
.input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text3);font-size:16px;pointer-events:none}
.input-wrap .form-input{padding-left:42px}
.btn-auth{width:100%;height:50px;background:var(--primary);color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;font-family:var(--font-head);transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:8px}
.btn-auth:hover{background:var(--primary-dark)}
.remember-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.checkbox-label{display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;color:var(--text2)}
.checkbox-label input{accent-color:var(--primary);width:15px;height:15px}
.forgot-link{font-size:13px;color:var(--primary);text-decoration:none;font-weight:500}
.divider{display:flex;align-items:center;gap:12px;margin:20px 0;font-size:12px;color:var(--text3)}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--border)}
.auth-footer{text-align:center;margin-top:20px;font-size:13px;color:var(--text3)}
.auth-footer a{color:var(--primary);text-decoration:none;font-weight:600}
.alert-error{background:#FEE2E2;border:1px solid #FECACA;color:#DC2626;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:16px}
.strength-bar{height:4px;background:var(--bg3);border-radius:2px;margin-top:6px;overflow:hidden}
.strength-fill{height:100%;border-radius:2px;transition:all 0.3s;width:0}
.strength-text{font-size:11px;margin-top:4px}
.terms-note{font-size:12px;color:var(--text3);text-align:center;margin-top:12px;line-height:1.5}
.terms-note a{color:var(--primary)}
</style>
</head>
<body>

<nav>
  <div class="nav-inner">
    <a href="/" class="logo">Wow<span>ow</span></a>
  </div>
</nav>

<div class="auth-wrap">
  <div class="auth-box">
    <div class="auth-tabs">
      <button class="auth-tab {{ request('tab') == 'registo' ? '' : 'active' }}" onclick="switchTab('login')">Entrar</button>
      <button class="auth-tab {{ request('tab') == 'registo' ? 'active' : '' }}" onclick="switchTab('registo')">Criar Conta</button>
    </div>

    <!-- LOGIN -->
    <div class="auth-body" id="form-login" style="{{ request('tab') == 'registo' ? 'display:none' : '' }}">
      <div class="auth-logo-wrap">
        <div class="auth-icon">🔑</div>
        <div class="auth-title">Bem-vindo de volta</div>
        <div class="auth-sub">Entra na tua conta Wowow</div>
      </div>

      @if($errors->has('email'))
        <div class="alert-error">{{ $errors->first('email') }}</div>
      @endif

      <form method="POST" action="/login">
        @csrf
        <div class="form-group">
          <label class="form-label">Email</label>
          <div class="input-wrap">
            <span class="input-icon">📧</span>
            <input type="email" name="email" class="form-input" placeholder="email@exemplo.ao" value="{{ old('email') }}" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Senha</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" name="senha" class="form-input" placeholder="A tua senha" required>
          </div>
        </div>
        <div class="remember-row">
          <label class="checkbox-label">
            <input type="checkbox" name="lembrar" value="1" checked> Lembrar-me
          </label>
          <a href="#" class="forgot-link">Esqueci a senha</a>
        </div>
        <button type="submit" class="btn-auth">🚀 Entrar</button>
      </form>

      <div class="auth-footer" style="margin-top:16px">Nao tens conta? <a href="#" onclick="switchTab('registo')">Regista-te gratis</a></div>
    </div>

    <!-- REGISTO -->
    <div class="auth-body" id="form-registo" style="{{ request('tab') == 'registo' ? '' : 'display:none' }}">
      <div class="auth-logo-wrap">
        <div class="auth-icon">✨</div>
        <div class="auth-title">Criar conta gratis</div>
        <div class="auth-sub">Junta-te a milhares de clientes Wowow</div>
      </div>

      @if($errors->has('email') && request('tab') == 'registo')
        <div class="alert-error">{{ $errors->first('email') }}</div>
      @endif

      <form method="POST" action="/registar">
        @csrf
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-input" placeholder="Nome" required>
          </div>
          <div class="form-group">
            <label class="form-label">Apelido</label>
            <input type="text" name="apelido" class="form-input" placeholder="Apelido" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <div class="input-wrap">
            <span class="input-icon">📧</span>
            <input type="email" name="email" class="form-input" placeholder="email@exemplo.ao" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Telefone</label>
          <div class="input-wrap">
            <span class="input-icon">📞</span>
            <input type="tel" name="telefone" class="form-input" placeholder="+244 9XX XXX XXX" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Zona de Entrega</label>
          <select name="zona" class="form-select" required>
            <option value="">Selecciona a tua zona</option>
            <option>Luanda Centro</option><option>Viana</option><option>Cacuaco</option>
            <option>Cazenga</option><option>Kilamba Kiaxi</option><option>Belas</option>
            <option>Talatona</option><option>Samba</option><option>Outra</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Senha</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" name="senha" class="form-input" placeholder="Minimo 6 caracteres" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Confirmar Senha</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" name="senha_confirmation" class="form-input" placeholder="Repete a senha" required>
          </div>
        </div>
        <button type="submit" class="btn-auth">✨ Criar Conta</button>
        <div class="terms-note">Ao criares conta concordas com os <a href="#">Termos de Uso</a> e <a href="#">Politica de Privacidade</a>.</div>
      </form>

      <div class="auth-footer" style="margin-top:16px">Ja tens conta? <a href="#" onclick="switchTab('login')">Entra aqui</a></div>
    </div>
  </div>
</div>

<script>
function switchTab(tab){
  document.querySelectorAll('.auth-tab').forEach(function(t){ t.classList.remove('active'); });
  if(tab==='login'){
    document.querySelectorAll('.auth-tab')[0].classList.add('active');
    document.getElementById('form-login').style.display='block';
    document.getElementById('form-registo').style.display='none';
  } else {
    document.querySelectorAll('.auth-tab')[1].classList.add('active');
    document.getElementById('form-login').style.display='none';
    document.getElementById('form-registo').style.display='block';
  }
}
</script>
</body>
</html>
