<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservaGrupoParticipante extends Model
{
    protected $table = 'reserva_grupo_participantes';

    protected $fillable = [
        'reservas_grupo_id',
        'nome_participante',
        'apelido_participante',
        'email_participante',
        'telefone_participante',
        'status',
        'observacoes',
    ];

    public function grupo()
    {
        return $this->belongsTo(ReservaGrupo::class, 'reservas_grupo_id');
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'reserva_grupo_participantes_id');
    }
}
