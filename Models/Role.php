<?php
// ✅ LOCALIZAÇÃO: app/Models/Role.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    public $timestamps = false;

    protected $fillable = ['nome', 'slug', 'descricao'];

    public function utilizadores()
    {
        return $this->hasMany(Utilizador::class, 'role_id');
    }
}
