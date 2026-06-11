# 🚀 Wowow — Sistema de Entregas Angola
## Parte de Compras + Super Admin

---

## 📁 Ficheiros Entregues

```
wowow/
├── frontend/
│   ├── compras.html        ← Loja / página de compras (pronto a usar)
│   └── super-admin.html    ← Painel Super Admin (pronto a usar)
│
└── laravel/
    ├── routes/
    │   └── web.php         ← Todas as rotas (shop + admin + superadmin)
    ├── database/
    │   └── migrations/
    │       └── schema.sql  ← Base de dados MySQL completa
    ├── app/
    │   ├── Http/Controllers/
    │   │   └── Controllers.php  ← OrderController + CompraController + DashboardController
    │   └── Models/
    │       └── Models.php  ← Compra, Produto, Pedido, Utilizador, Estafeta + Middleware
```

---

## ⚙️ Instalação no XAMPP

### 1. Base de Dados
```sql
-- No phpMyAdmin:
-- 1. Cria base de dados chamada "wowow"
-- 2. Importa o ficheiro: laravel/database/migrations/schema.sql
```

### 2. Laravel (novo projecto)
```bash
# Na pasta htdocs do XAMPP:
composer create-project laravel/laravel wowow
cd wowow

# Instalar dependências
composer require laravel/ui

# Copiar os ficheiros deste projecto para as pastas correctas
```

### 3. Configurar .env
```env
APP_NAME=Wowow
APP_URL=http://localhost/wowow/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wowow
DB_USERNAME=root
DB_PASSWORD=          # vazio no XAMPP padrão
```

### 4. Registar o Middleware de roles
```php
// app/Http/Kernel.php → routeMiddleware:
'role' => \App\Http\Middleware\CheckRole::class,
```

### 5. Frontend (já prontos)
```
Coloca compras.html e super-admin.html em:
htdocs/wowow/public/ (ou resources/views/)

Acesso directo (teste):
http://localhost/wowow/compras.html
http://localhost/wowow/super-admin.html
```

---

## 🔑 Credenciais de Teste

| Papel       | Email              | Senha     |
|-------------|--------------------|-----------|
| Super Admin | carlos@wowow.ao    | Admin@123 |
| Admin       | rosa@wowow.ao      | Admin@123 |

---

## 🏗️ Arquitectura do Sistema

```
Cliente (Browser)
    │
    ├─ /loja                → Shop frontend (HTML+JS+Tailwind)
    │   ├─ Listagem produtos
    │   ├─ Carrinho (localStorage / sessão)
    │   └─ Checkout (3 passos: Entrega → Pagamento → Confirmação)
    │
    ├─ /admin               → Painel Admin (role: admin)
    │   ├─ Dashboard
    │   ├─ Compras
    │   ├─ Pedidos de Entrega
    │   └─ Relatórios
    │
    └─ /super-admin         → Painel Super Admin (role: superadmin)
        ├─ Dashboard + Gráficos
        ├─ Compras (CRUD completo)
        ├─ Pedidos de Entrega
        ├─ Produtos (CRUD)
        ├─ Utilizadores
        ├─ Estafetas
        ├─ Admins
        ├─ Relatórios & Analytics
        ├─ Permissões por papel
        └─ Definições do sistema
```

---

## 📦 Funcionalidades da Loja (compras.html)

- ✅ Catálogo com 24 produtos em 5 categorias
- ✅ Filtros: categoria, preço, avaliação, pesquisa, ordenação
- ✅ Vista em grelha / lista
- ✅ Carrinho lateral (drawer) com animação
- ✅ Wishlist (favoritos) persistente
- ✅ Checkout em 3 passos:
  - Passo 1: Dados de entrega (nome, telefone, zona, endereço, data, hora)
  - Passo 2: Pagamento (Multicaixa, Transferência, Dinheiro, Express)
  - Passo 3: Confirmação com código de rastreamento
- ✅ Integração com rastrear.html via código do pedido
- ✅ Toasts de feedback em tempo real
- ✅ Design 100% consistente com o projecto Wowow existente

---

## 🛡️ Funcionalidades do Super Admin (super-admin.html)

- ✅ Dashboard com KPIs animados (receita, pedidos, users, estafetas)
- ✅ Gráfico de barras — compras mensais
- ✅ Donut chart — categorias
- ✅ Feed de actividade em tempo real
- ✅ Gestão de Compras (tabela filtros, estados, exportar CSV)
- ✅ Gestão de Pedidos de Entrega
- ✅ Gestão de Produtos (CRUD)
- ✅ Gestão de Utilizadores (bloquear, editar)
- ✅ Gestão de Estafetas
- ✅ Gestão de Admins (criar, permissões)
- ✅ Relatórios (gráficos, zonas, métodos de pagamento)
- ✅ Permissões por papel (SuperAdmin / Admin / Estafeta / Cliente)
- ✅ Definições do sistema (toggles de segurança, configurações)
- ✅ Sidebar colapsável
- ✅ Modais de criação para todas as entidades
- ✅ Design dark mode profissional

---

## 🗄️ Tabelas MySQL

| Tabela              | Descrição                          |
|---------------------|------------------------------------|
| roles               | Papéis: superadmin, admin, estafeta, cliente |
| utilizadores        | Todos os utilizadores do sistema   |
| categorias          | Categorias de produtos             |
| produtos            | Catálogo completo                  |
| compras             | Ordens da loja                     |
| compra_itens        | Itens de cada compra               |
| estafetas           | Dados dos entregadores             |
| pedidos             | Pedidos de entrega                 |
| avaliacoes_produto  | Reviews dos produtos               |
| wishlist            | Favoritos dos clientes             |
| audit_log           | Registo de auditoria               |
| permissoes          | Permissões do sistema              |
| role_permissoes     | Mapeamento papel ↔ permissão       |
