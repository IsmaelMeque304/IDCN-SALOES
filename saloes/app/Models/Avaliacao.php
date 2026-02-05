<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'reserva_id',
        'nota',
        'comentario',
        'status'
    ];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }

    public function salao()
    {
        return $this->belongsTo(Salao::class);
    }
} 