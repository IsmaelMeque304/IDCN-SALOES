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
        Schema::create('empresa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuarios_id')->constrained('users');
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->enum('status', ['pendente', 'ativa', 'rejeitada'])->default('pendente');
            $table->text('motivo_rejeicao')->nullable();
            $table->timestamp('data_rejeicao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresa');
    }
};
