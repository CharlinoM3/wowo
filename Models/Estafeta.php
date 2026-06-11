<?php
// ✅ LOCALIZAÇÃO: app/Models/Estafeta.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estafeta extends Model
{
    protected $table = 'estafetas';
    const CREATED_AT = 'criado_em';
    public $timestamps = false;

    protected $fillable = [
        'utilizador_id', 'tipo_veiculo', 'matricula', 'bi_numero',
        'zona_principal', 'disponivel', 'estado', 'avaliacao',
        'total_entregas', 'ganhos_mes',
    ];

    protected $casts = [
        'disponivel' => 'boolean',
        'avaliacao'  => 'float',
    ];

    public function utilizador() { return $this->belongsTo(Utilizador::class, 'utilizador_id'); }
    public function pedidos()    { return $this->hasMany(Pedido::class, 'estafeta_id'); }
}
