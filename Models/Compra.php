<?php
// ✅ LOCALIZAÇÃO: app/Models/Compra.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table      = 'compras';
    protected $primaryKey = 'id';

    const CREATED_AT = 'criado_em';
    const UPDATED_AT = 'actualizado_em';
    public $timestamps   = true;

    protected $fillable = [
        'codigo', 'utilizador_id', 'subtotal', 'taxa_entrega', 'total',
        'metodo_pagamento', 'referencia_pag', 'zona_entrega', 'morada_entrega',
        'data_entrega', 'hora_entrega', 'observacoes', 'estado', 'cancelado_motivo',
    ];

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
        return match ($this->estado) {
            'pendente'    => '<span class="pill pill-amber">Pendente</span>',
            'a_processar' => '<span class="pill pill-blue">A processar</span>',
            'a_entregar'  => '<span class="pill pill-blue">A entregar</span>',
            'entregue'    => '<span class="pill pill-green">Entregue</span>',
            'cancelado'   => '<span class="pill pill-red">Cancelado</span>',
            default       => $this->estado,
        };
    }
}
