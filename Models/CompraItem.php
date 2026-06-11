<?php
// ✅ LOCALIZAÇÃO: app/Models/CompraItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraItem extends Model
{
    protected $table   = 'compra_itens';
    public $timestamps = false;

    protected $fillable = ['compra_id', 'produto_id', 'quantidade', 'preco_unit', 'subtotal'];

    public function compra()  { return $this->belongsTo(Compra::class, 'compra_id'); }
    public function produto() { return $this->belongsTo(Produto::class, 'produto_id'); }
}
