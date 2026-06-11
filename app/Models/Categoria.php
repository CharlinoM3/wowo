<?php
// ✅ LOCALIZAÇÃO: app/Models/Categoria.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    public $timestamps = false;

    protected $fillable = ['nome', 'slug', 'emoji', 'descricao', 'activo'];

    public function produtos()
    {
        return $this->hasMany(Produto::class, 'categoria_id');
    }
}
