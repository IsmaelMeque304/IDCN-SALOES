<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salao extends Model
{
    protected $table = 'saloes'; 
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'email',
        'endereco',
        'cidade',
        'telefone',
        'descricao',
        'latitude',
        'longitude',
        'empresa_id'
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function imagens()
    {
        return $this->hasMany(SalaoImagem::class, 'saloes_id');
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'saloes_id');
    }

    public function comodidades()
    {
        return $this->belongsToMany(Comodidade::class, 'salao_comodidade', 'saloes_id', 'comodidades_id');
    }

    public function servicos()
    {
        return $this->hasMany(Servico::class, 'salao_id');
    }
    
}
