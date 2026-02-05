<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservaImagem extends Model
{
    protected $table = 'reserva_imagens';

    protected $fillable = [
        'reservas_id',
        'reservas_grupo_id',
        'imagem_url',
        'tipo',
    ];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class, 'reservas_id');
    }

    public function grupo()
    {
        return $this->belongsTo(ReservaGrupo::class, 'reservas_grupo_id');
    }
}
