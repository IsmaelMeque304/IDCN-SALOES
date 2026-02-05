<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Papel extends Model
{
    protected $table = 'papel';
    protected $primaryKey = 'id_papel';
    public $timestamps = true;

    protected $fillable = ['nome'];

   
}
