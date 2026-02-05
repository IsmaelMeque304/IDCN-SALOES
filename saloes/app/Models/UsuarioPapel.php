<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioPapel extends Model
{
    protected $table = 'usuario_papel';
    protected $primaryKey = 'id_usuario_papel';
    public $timestamps = true;

    protected $fillable = ['usuarios_id', 'papel_id_papel'];
}
