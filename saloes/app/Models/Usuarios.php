<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ Importa corretamente
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\Papel;

class Usuarios extends Authenticatable implements JWTSubject
{
    protected $table = 'usuarios';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'email',
        'password',
        'telefone',
        'status',
        'data_cadastro',
        'create_at',
        'updated_at',
        'tipo_usuario',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'nome',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'create_at' => 'datetime',
    ];


    // JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // Adicionar método para verificar senha
    public function getAuthPassword()
    {
        return $this->password;
    }

    public function papeis()
    {
        return $this->belongsToMany(Papel::class, 'usuario_papel', 'usuarios_id', 'papel_id_papel');
    }

    public function temPapel($papel)
    {
        return $this->papeis()->where('nome', $papel)->exists();
    }

    public function isSuperAdmin()
    {
        return $this->tipo_usuario === 'superadmin' || $this->temPapel('superadmin');
    }

    public function isAdmin()
    {
        return $this->tipo_usuario === 'admin' || $this->temPapel('admin');
    }

    public function saloes()
    {
        return $this->hasMany(Salao::class, 'admin_id');
    }
}
