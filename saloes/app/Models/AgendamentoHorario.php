<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendamentoHorario extends Model
{
    protected $table = 'agendamentos_horarios';

    protected $fillable = [
        'reservas_id',
        'data_agendamento',
        'hora_inicio',
        'hora_fim',
    ];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class, 'reservas_id');
    }
}
