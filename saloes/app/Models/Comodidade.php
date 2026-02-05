<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comodidade extends Model
{
    protected $table = 'comodidades';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['nome', 'icone'];

    public function saloes()
    {
        return $this->belongsToMany(Salao::class, 'salao_comodidade', 'comodidades_id', 'saloes_id');
    }
}
