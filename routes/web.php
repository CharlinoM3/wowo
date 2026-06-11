<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CompraController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EstafetaController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('index');
});
Route::get('/servicos', fn() => view('servicos'))->name('servicos');
Route::get('/rastrear', fn() => view('rastrear'))->name('rastrear');
Route::get('/contacto', fn() => view('contacto'))->name('contacto');

/*
|--------------------------------------------------------------------------
| LOJA (SHOP)
|--------------------------------------------------------------------------
*/
Route::prefix('loja')->name('shop.')->group(function () {
    Route::get('/',          [ProductController::class, 'index'])->name('index');
    Route::get('/produto/{id}', [ProductController::class, 'show'])->name('product');
    Route::get('/categoria/{slug}', [ProductController::class, 'byCategory'])->name('category');

    // Carrinho (AJAX)
    Route::post('/carrinho/adicionar',  [CartController::class, 'add'])->name('cart.add');
    Route::post('/carrinho/remover',    [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/carrinho/quantidade', [CartController::class, 'updateQty'])->name('cart.qty');
    Route::get('/carrinho',             [CartController::class, 'index'])->name('cart.index');

    // Checkout (requer login)
    Route::middleware('auth')->group(function () {
        Route::get('/checkout',   [OrderController::class, 'checkout'])->name('checkout');
        Route::post('/checkout',  [OrderController::class, 'store'])->name('checkout.store');
        Route::get('/confirmacao/{code}', [OrderController::class, 'confirmation'])->name('confirmation');
        Route::get('/meus-pedidos', [OrderController::class, 'myOrders'])->name('my_orders');
    });
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/registar', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/registar', [LoginController::class, 'register']);

/*
|--------------------------------------------------------------------------
| PAINEL ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('estafeta')->name('estafeta.')->middleware(['auth', 'role:estafeta'])->group(function () {
    Route::get('/', function () {
        return view('estafeta.dashboard');
    })->name('dashboard');
});
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Compras
    Route::resource('compras', CompraController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::post('compras/{id}/estado', [CompraController::class, 'updateEstado'])->name('compras.estado');
    Route::get('compras/exportar/csv', [CompraController::class, 'exportCSV'])->name('compras.export');

    // Pedidos de entrega
    Route::resource('pedidos', PedidoController::class);
    Route::post('pedidos/{id}/atribuir', [PedidoController::class, 'atribuirEstafeta'])->name('pedidos.atribuir');

    // Produtos
    Route::resource('produtos', ProductAdminController::class);

    // Utilizadores
    Route::resource('utilizadores', UserController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::post('utilizadores/{id}/bloquear', [UserController::class, 'bloquear'])->name('utilizadores.bloquear');

    // Estafetas
    Route::resource('estafetas', EstafetaController::class);

    // Relatórios
    Route::get('relatorios',            [ReportController::class, 'index'])->name('relatorios');
    Route::get('relatorios/vendas',     [ReportController::class, 'vendas'])->name('relatorios.vendas');
    Route::get('relatorios/exportar',   [ReportController::class, 'export'])->name('relatorios.export');
});

/*
|--------------------------------------------------------------------------
| PAINEL SUPER ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('super-admin')->name('superadmin.')->middleware(['auth', 'role:superadmin'])->group(function () {

    Route::get('/', [DashboardController::class, 'superIndex'])->name('dashboard');

    // Gestão de admins
    Route::resource('admins', AdminUserController::class);
    Route::post('admins/{id}/permissoes', [AdminUserController::class, 'updatePermissions'])->name('admins.permissoes');

    // Acesso completo a tudo do admin
    Route::resource('compras',      CompraController::class);
    Route::resource('pedidos',      PedidoController::class);
    Route::resource('produtos',     ProductAdminController::class);
    Route::resource('utilizadores', UserController::class);
    Route::resource('estafetas',    EstafetaController::class);

    // Relatórios globais
    Route::get('relatorios',          [ReportController::class, 'superIndex'])->name('relatorios');
    Route::get('relatorios/financeiro',[ReportController::class, 'financeiro'])->name('relatorios.financeiro');
    Route::get('relatorios/exportar', [ReportController::class, 'export'])->name('relatorios.export');

    // Definições do sistema
    Route::get('definicoes',    fn() => view('superadmin.definicoes'))->name('definicoes');
    Route::post('definicoes',   [DashboardController::class, 'saveSettings'])->name('definicoes.save');

    // Permissões
    Route::get('permissoes',    fn() => view('superadmin.permissoes'))->name('permissoes');
    Route::post('permissoes',   [AdminUserController::class, 'saveRolePermissions'])->name('permissoes.save');

    // API de estatísticas (AJAX)
    Route::get('api/stats',     [DashboardController::class, 'apiStats'])->name('api.stats');
    Route::get('api/grafico',   [DashboardController::class, 'apiChart'])->name('api.chart');
});
