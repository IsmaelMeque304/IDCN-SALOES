<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('users');
            // Evita erro de ordem das migrations: as tabelas `saloes` e `servicos`
            // só são criadas depois, então aqui usamos apenas IDs simples.
            $table->unsignedBigInteger('salao_id');
            $table->unsignedBigInteger('servico_id');
            $table->dateTime('data');
            $table->time('horario');
            $table->enum('status', ['pendente', 'confirmada', 'cancelada'])->default('pendente');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservas');
    }
}; 