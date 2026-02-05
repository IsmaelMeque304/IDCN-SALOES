<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    use HasFactory;

    protected $table = 'agendamentos';

    protected $fillable = [
        'cliente_nome',
        'cliente_email',
        'cliente_telefone',
        'data',
        'horario',
        'salao_id',
        'observacoes',
        'status'
    ];

    protected $casts = [
        'data' => 'date'
    ];

    public function salao()
    {
        return $this->belongsTo(Salao::class);
    }

    public function servicos()
    {
        return $this->belongsToMany(Servico::class, 'agendamento_servico')
            ->withTimestamps();
    }
} 