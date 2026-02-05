<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservaGrupo extends Model
{
    protected $table = 'reservas_grupo';

    protected $fillable = [
        'usuarios_id',
        'nome',
        'apelido',
        'email',
        'telefone',
        'data_hora',
        'codigo_reserva',
        'status',
        'observacao',
        'tipo_reserva',
    ];

    public function participantes()
    {
        return $this->hasMany(ReservaGrupoParticipante::class, 'reservas_grupo_id');
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'reservas_grupo_id');
    }

    public function imagemReferencia()
    {
        return $this->hasOne(ReservaImagem::class, 'reservas_grupo_id');
    }


    protected $casts = [
        'data_hora' => 'datetime',
    ];
}
