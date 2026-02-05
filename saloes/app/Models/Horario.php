<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horario'; 
    protected $primaryKey = 'id_horario';
    public $timestamps = false;

    protected $fillable = [
        'saloes_id',
        'dia_semana',
        'hora_abertura',
        'hora_fechamento',
    ];

    public function salao()
    {
        return $this->belongsTo(Salao::class, 'saloes_id');
    }
}
