# ✅ Script para corrigir o login do Wowow
# Executa no terminal do VS Code dentro de C:\xampp\htdocs\wowow

$loginFile = "resources\views\login.blade.php"
$content = Get-Content $loginFile -Raw

# 1 — Substituir função doLogin() pela versão Laravel
$oldLogin = @'
function doLogin(){
  const email=document.getElementById('login-email').value.trim();
  const senha=document.getElementById('login-senha').value;
  if(!email||!senha){toast('Preenche todos os campos','⚠️');return}
  // Demo users (em Laravel seria POST /login com CSRF)
  const USERS=[
    {id:1,name:'Carlos Silva',email:'carlos@wowow.ao',senha:'Admin@123',role:'superadmin'},
    {id:2,name:'Rosa Alves',email:'rosa@wowow.ao',senha:'Admin@123',role:'admin'},
    {id:3,name:'Ana Fernandes',email:'ana@example.com',senha:'Ana@123',role:'cliente'},
  ];
  const users = JSON.parse(localStorage.getItem('wowow_registered_users') || JSON.stringify(USERS));
  const user = users.find(u=>u.email.toLowerCase()===email.toLowerCase() && u.senha===senha);
  if(user){
    localStorage.setItem('wowow_user', JSON.stringify({id:user.id,name:user.name,email:user.email,role:user.role}));
    if(user.role==='superadmin'||user.role==='admin'){
      toast('Bem-vindo, '+user.name+'!','👑');
      setTimeout(()=>window.location.href='/super-admin',900);
    } else {
      toast('Bem-vindo de volta, '+user.name+'!','✅');
      setTimeout(()=>window.location.href='/loja',900);
    }
  } else {
    toast('Email ou senha incorrectos','❌');
  }
}
'@

$newLogin = @'
function doLogin(){
  const email = document.getElementById('login-email').value.trim();
  const senha = document.getElementById('login-senha').value;
  if(!email||!senha){toast('Preenche todos os campos','⚠️');return}

  fetch('/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({email: email, senha: senha})
  })
  .then(r => r.json())
  .then(data => {
    if(data.success){
      toast('Bem-vindo, '+data.name+'!','✅');
      setTimeout(()=>window.location.href=data.redirect, 900);
    } else {
      toast(data.message || 'Email ou senha incorrectos','❌');
    }
  })
  .catch(()=>toast('Erro de ligação','❌'));
}
'@

# 2 — Substituir função doRegisto() pela versão Laravel
$oldRegisto = @'
function doRegisto(){
  const nome=document.getElementById('r-nome').value.trim();
  const apelido=document.getElementById('r-apelido').value.trim();
  const email=document.getElementById('r-email').value.trim();
  const tel=document.getElementById('r-tel').value.trim();
  const zona=document.getElementById('r-zona').value;
  const senha=document.getElementById('r-senha').value;
  const conf=document.getElementById('r-confirmar').value;
  if(!nome||!apelido||!email||!tel||!zona||!senha){toast('Preenche todos os campos','⚠️');return}
  if(senha!==conf){toast('As senhas não coincidem','⚠️');return}
  if(senha.length<8){toast('Senha demasiado curta (mín. 8)','⚠️');return}
  const USERS=[
    {id:1,name:'Carlos Silva',email:'carlos@wowow.ao',senha:'Admin@123',role:'superadmin'},
    {id:2,name:'Rosa Alves',email:'rosa@wowow.ao',senha:'Admin@123',role:'admin'},
  ];
  const users = JSON.parse(localStorage.getItem('wowow_registered_users') || JSON.stringify(USERS));
  if(users.find(u=>u.email.toLowerCase()===email.toLowerCase())){toast('Este email já está registado','⚠️');return}
  const newUser={id:Date.now(),name:nome+' '+apelido,email,senha,role:'cliente',tel,zona};
  users.push(newUser);
  localStorage.setItem('wowow_registered_users', JSON.stringify(users));
  localStorage.setItem('wowow_user', JSON.stringify({id:newUser.id,name:newUser.name,email:newUser.email,role:'cliente'}));
  document.getElementById('registo-form-body').style.display='none';
  document.getElementById('success-registo').style.display='block';
}
'@

$newRegisto = @'
function doRegisto(){
  const nome    = document.getElementById('r-nome').value.trim();
  const apelido = document.getElementById('r-apelido').value.trim();
  const email   = document.getElementById('r-email').value.trim();
  const tel     = document.getElementById('r-tel').value.trim();
  const zona    = document.getElementById('r-zona').value;
  const senha   = document.getElementById('r-senha').value;
  const conf    = document.getElementById('r-confirmar').value;

  if(!nome||!apelido||!email||!tel||!zona||!senha){toast('Preenche todos os campos','⚠️');return}
  if(senha!==conf){toast('As senhas não coincidem','⚠️');return}
  if(senha.length<6){toast('Senha demasiado curta (mín. 6)','⚠️');return}

  fetch('/registar', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({nome,apelido,email,telefone:tel,zona,senha,senha_confirmation:conf})
  })
  .then(r => r.json())
  .then(data => {
    if(data.success){
      document.getElementById('registo-form-body').style.display='none';
      document.getElementById('success-registo').style.display='block';
    } else {
      const erros = data.errors ? Object.values(data.errors).flat().join(', ') : (data.message||'Erro ao criar conta');
      toast(erros,'❌');
    }
  })
  .catch(()=>toast('Erro de ligação','❌'));
}
'@

# Aplicar substituições
$content = $content.Replace($oldLogin, $newLogin)
$content = $content.Replace($oldRegisto, $newRegisto)

Set-Content $loginFile $content -Encoding UTF8
Write-Host "✅ login.blade.php corrigido com sucesso!"
