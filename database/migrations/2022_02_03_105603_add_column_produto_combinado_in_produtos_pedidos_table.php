<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnProdutoCombinadoInProdutosPedidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('produtos_pedidos', function (Blueprint $table) {
            $table->unsignedBigInteger('produto_combinado_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('produtos_pedidos', function (Blueprint $table) {
            $table->dropColumn('produto_combinado_id');
        });
    }
}
