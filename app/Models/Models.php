<?php
// ============================================================
//  app/Models/Compra.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table      = 'compras';
    protected $primaryKey = 'id';
    public $timestamps    = false;

    protected $fillable = [
        'codigo','utilizador_id','subtotal','taxa_entrega','total',
        'metodo_pagamento','referencia_pag','zona_entrega','morada_entrega',
        'data_entrega','hora_entrega','observacoes','estado','cancelado_motivo',
    ];

    const CREATED_AT = 'criado_em';
    const UPDATED_AT = 'actualizado_em';
    public $timestamps   = true;

    // ── Relacionamentos ──
    public function utilizador()
    {
        return $this->belongsTo(Utilizador::class, 'utilizador_id');
    }

    public function itens()
    {
        return $this->hasMany(CompraItem::class, 'compra_id');
    }

    public function pedido()
    {
        return $this->hasOne(Pedido::class, 'compra_id');
    }

    // ── Accessors ──
    public function getTotalFormatadoAttribute(): string
    {
        return number_format($this->total, 0, ',', '.') . ' Kz';
    }

    public function getEstadoPillAttribute(): string
    {
        return match($this->estado) {
            'pendente'      => '<span class="pill pill-amber">Pendente</span>',
            'a_processar'   => '<span class="pill pill-blue">A processar</span>',
            'a_entregar'    => '<span class="pill pill-blue">A entregar</span>',
            'entregue'      => '<span class="pill pill-green">Entregue</span>',
            'cancelado'     => '<span class="pill pill-red">Cancelado</span>',
            default         => $this->estado,
        };
    }
}

// ============================================================
//  app/Models/CompraItem.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraItem extends Model
{
    protected $table   = 'compra_itens';
    public $timestamps = false;

    protected $fillable = ['compra_id','produto_id','quantidade','preco_unit','subtotal'];

    public function compra()   { return $this->belongsTo(Compra::class, 'compra_id'); }
    public function produto()  { return $this->belongsTo(Produto::class, 'produto_id'); }
}

// ============================================================
//  app/Models/Produto.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';
    const CREATED_AT = 'criado_em';
    const UPDATED_AT = 'actualizado_em';

    protected $fillable = [
        'nome','descricao','categoria_id','emoji','preco','preco_antigo',
        'stock','badge','avaliacao_med','total_reviews','total_vendas',
        'activo','criado_por',
    ];

    protected $casts = ['activo' => 'boolean', 'preco' => 'float', 'preco_antigo' => 'float'];

    public function categoria()  { return $this->belongsTo(Categoria::class, 'categoria_id'); }
    public function itens()      { return $this->hasMany(CompraItem::class, 'produto_id'); }
    public function avaliacoes() { return $this->hasMany(AvaliacaoProduto::class, 'produto_id'); }

    public function getPrecoBadgeAttribute(): string
    {
        if ($this->preco_antigo && $this->preco_antigo > $this->preco) {
            $desconto = round((1 - $this->preco / $this->preco_antigo) * 100);
            return "-{$desconto}%";
        }
        return '';
    }

    public function scopeActivo($query)  { return $query->where('activo', true); }
    public function scopeComStock($query){ return $query->where('stock', '>', 0); }
}

// ============================================================
//  app/Models/Utilizador.php  (User)
// ============================================================
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilizador extends Authenticatable
{
    use Notifiable;

    protected $table = 'utilizadores';
    const CREATED_AT = 'criado_em';
    const UPDATED_AT = 'actualizado_em';

    protected $fillable = [
        'nome','apelido','email','telefone','senha_hash',
        'role_id','zona','morada','foto','estado',
    ];

    protected $hidden  = ['senha_hash','lembrar_token'];
    protected $casts   = ['email_verificado_em' => 'datetime'];

    public function getAuthPassword() { return $this->senha_hash; }

    public function role()    { return $this->belongsTo(Role::class, 'role_id'); }
    public function compras() { return $this->hasMany(Compra::class, 'utilizador_id'); }
    public function estafeta(){ return $this->hasOne(Estafeta::class, 'utilizador_id'); }
    public function wishlist(){ return $this->belongsToMany(Produto::class, 'wishlist', 'utilizador_id', 'produto_id'); }

    public function getNomeCompletoAttribute(): string
    {
        return "{$this->nome} {$this->apelido}";
    }

    public function isSuperAdmin(): bool { return $this->role_id === 1; }
    public function isAdmin(): bool      { return in_array($this->role_id, [1, 2]); }
    public function isEstafeta(): bool   { return $this->role_id === 3; }
}

// ============================================================
//  app/Models/Estafeta.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estafeta extends Model
{
    protected $table   = 'estafetas';
    public $timestamps = false;
    const CREATED_AT   = 'criado_em';

    protected $fillable = [
        'utilizador_id','tipo_veiculo','matricula','bi_numero',
        'zona_principal','disponivel','estado','avaliacao',
        'total_entregas','ganhos_mes',
    ];

    protected $casts = ['disponivel' => 'boolean', 'avaliacao' => 'float'];

    public function utilizador() { return $this->belongsTo(Utilizador::class, 'utilizador_id'); }
    public function pedidos()    { return $this->hasMany(Pedido::class, 'estafeta_id'); }
}

// ============================================================
//  app/Models/Pedido.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    const CREATED_AT = 'data_pedido';
    const UPDATED_AT = 'actualizado_em';

    protected $fillable = [
        'codigo','compra_id','cliente_id','estafeta_id','tipo',
        'origem_morada','destino_morada','destino_zona','peso_kg',
        'instrucoes','taxa','latitude_dest','longitude_dest',
        'estado','data_entregue',
    ];

    protected $casts = ['data_pedido' => 'datetime', 'data_entregue' => 'datetime'];

    public function compra()   { return $this->belongsTo(Compra::class, 'compra_id'); }
    public function cliente()  { return $this->belongsTo(Utilizador::class, 'cliente_id'); }
    public function estafeta() { return $this->belongsTo(Estafeta::class, 'estafeta_id'); }
}

// ============================================================
//  app/Http/Middleware/CheckRole.php
// ============================================================
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Uso nas rotas: middleware('role:admin') ou middleware('role:superadmin')
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) return redirect()->route('login');

        $user = Auth::user();
        $allowed = match($role) {
            'superadmin' => $user->isSuperAdmin(),
            'admin'      => $user->isAdmin(),
            'estafeta'   => $user->isEstafeta(),
            default      => false,
        };

        if (!$allowed) abort(403, 'Acesso não autorizado.');

        return $next($request);
    }
}
