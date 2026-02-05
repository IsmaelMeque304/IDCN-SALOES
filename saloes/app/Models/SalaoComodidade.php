<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaoComodidade extends Model
{
    protected $table = 'salao_comodidade';
    public $timestamps = false;

    protected $fillable = ['salao_id', 'comodidade_id'];
}
