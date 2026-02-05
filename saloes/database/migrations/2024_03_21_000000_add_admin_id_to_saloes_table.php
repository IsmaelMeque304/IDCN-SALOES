<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Esta migration é mantida apenas por compatibilidade.
        // Em ambientes novos, a coluna já é criada diretamente em
        // 2025_04_29_024229_create_saloes_table.php.
        if (Schema::hasTable('saloes') && !Schema::hasColumn('saloes', 'admin_id')) {
            Schema::table('saloes', function (Blueprint $table) {
                $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::table('saloes', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });
    }
}; 