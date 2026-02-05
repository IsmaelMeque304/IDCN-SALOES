<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Salao;

class SalaoImagem extends Model
{
    protected $table = 'saloes_imagens';
    public $timestamps = true;
    

    protected $fillable = [
        'saloes_id',
        'imagem_url',
        'destaque',
    ];

    public function salao()
    {
        return $this->belongsTo(Salao::class, 'saloes_id');
    }
}
