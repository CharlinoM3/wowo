<?php
// ✅ LOCALIZAÇÃO: app/Models/Produto.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';

    const CREATED_AT = 'criado_em';
    const UPDATED_AT = 'actualizado_em';

    protected $fillable = [
        'nome', 'descricao', 'categoria_id', 'emoji', 'preco', 'preco_antigo',
        'stock', 'badge', 'avaliacao_med', 'total_reviews', 'total_vendas',
        'activo', 'criado_por',
    ];

    protected $casts = [
        'activo'      => 'boolean',
        'preco'       => 'float',
        'preco_antigo'=> 'float',
    ];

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

    public function scopeActivo($query)   { return $query->where('activo', true); }
    public function scopeComStock($query) { return $query->where('stock', '>', 0); }
}
