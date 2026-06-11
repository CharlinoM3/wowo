<?php
// ✅ LOCALIZAÇÃO: app/Models/Utilizador.php
// ⚠️  SUBSTITUI o User.php padrão do Laravel — NÃO apagues o User.php, apenas adiciona este ficheiro ao lado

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
        'nome', 'apelido', 'email', 'telefone', 'senha_hash',
        'role_id', 'zona', 'morada', 'foto', 'estado',
    ];

    protected $hidden = ['senha_hash', 'lembrar_token'];

    protected $casts = ['email_verificado_em' => 'datetime'];

    // O Laravel usa este método para autenticação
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
