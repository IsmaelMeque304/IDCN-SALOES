<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('agendamento_servico', function (Blueprint $table) {
            $table->id();
            // Usamos chaves simples aqui para evitar erro de ordem das migrations,
            // pois as tabelas `agendamentos` e `servicos` ainda não existem
            // quando esta migration é executada.
            $table->unsignedBigInteger('agendamento_id');
            $table->unsignedBigInteger('servico_id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agendamento_servico');
    }
}; 