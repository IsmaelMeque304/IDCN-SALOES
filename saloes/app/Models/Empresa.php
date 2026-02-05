<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuarios;

class Empresa extends Model
{
    protected $table = 'empresa';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nome',
        'descricao',
        'usuarios_id',
        'status',
        'motivo_rejeicao',
        'data_rejeicao'
    ];

    public function administrador()
    {
        return $this->belongsTo(Usuarios::class, 'usuarios_id');
    }

    public function saloes()
    {
        return $this->hasMany(Salao::class, 'empresa_id');
    }
}
