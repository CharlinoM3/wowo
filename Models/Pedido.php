<?php
// ✅ LOCALIZAÇÃO: app/Models/Pedido.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    const CREATED_AT = 'data_pedido';
    const UPDATED_AT = 'actualizado_em';

    protected $fillable = [
        'codigo', 'compra_id', 'cliente_id', 'estafeta_id', 'tipo',
        'origem_morada', 'destino_morada', 'destino_zona', 'peso_kg',
        'instrucoes', 'taxa', 'latitude_dest', 'longitude_dest',
        'estado', 'data_entregue',
    ];

    protected $casts = [
        'data_pedido'  => 'datetime',
        'data_entregue'=> 'datetime',
    ];

    public function compra()   { return $this->belongsTo(Compra::class, 'compra_id'); }
    public function cliente()  { return $this->belongsTo(Utilizador::class, 'cliente_id'); }
    public function estafeta() { return $this->belongsTo(Estafeta::class, 'estafeta_id'); }
}
