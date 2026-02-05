<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // A tabela de pivot precisa bater com os models:
        // - App\Models\Usuarios::papeis() usa 'usuario_papel', colunas 'usuarios_id' e 'papel_id_papel'
        // - App\Models\UsuarioPapel define $table = 'usuario_papel'
        Schema::create('usuario_papel', function (Blueprint $table) {
            $table->id('id_usuario_papel');
            $table->unsignedBigInteger('usuarios_id');
            $table->unsignedBigInteger('papel_id_papel');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('papel_usuario');
    }
}; 