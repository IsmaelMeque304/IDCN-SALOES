<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Salao;

class Servico extends Model
{
    protected $table = 'servicos';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'salao_id',
        'nome',
        'descricao',
        'preco',
        'duracao',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'duracao' => 'integer',
    ];

    public function salao()
    {
        return $this->belongsTo(Salao::class, 'salao_id');
    }

    public function imagens()
    {
        return $this->hasMany(ServicoImagem::class, 'id_servicos');
    }
}
