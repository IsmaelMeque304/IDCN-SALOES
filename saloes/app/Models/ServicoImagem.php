<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Servico;

class ServicoImagem extends Model
{
    protected $table = 'servicos_imagens';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_servicos',
        'imagem_url',
        'destaque'
    ];

    protected $casts = [
        'destaque' => 'boolean'
    ];

    public function servico()
    {
        return $this->belongsTo(Servico::class, 'id_servicos');
    }
}
