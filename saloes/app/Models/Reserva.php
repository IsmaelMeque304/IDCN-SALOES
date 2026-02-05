<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'reservas_grupo_id',
        'reserva_grupo_participantes_id',
        'servico_id',
        'saloes_id',
        'data_hora',
        'status',
        'codigo_reserva'
    ];

    public function grupo()
    {
        return $this->belongsTo(ReservaGrupo::class, 'reservas_grupo_id');
    }

    public function participante()
    {
        return $this->belongsTo(ReservaGrupoParticipante::class, 'reserva_grupo_participantes_id');
    }

    public function agendamento()
    {
        return $this->hasOne(AgendamentoHorario::class, 'reservas_id');
    }

    public function servico()
    {
        return $this->belongsTo(Servico::class, 'servico_id');
    }

    public function salao()
    {
        return $this->belongsTo(Salao::class, 'saloes_id');
    }
    public function cliente()
    {
        return $this->belongsTo(Usuarios::class, 'usuarios_id'); // ou User::class, conforme o nome correto do seu modelo de usuários
    }
    public function imagemReferencia()
    {
        return $this->hasOne(ReservaImagem::class, 'reservas_id');
    }


    protected $casts = [
        'data_hora' => 'datetime',
    ];
}
