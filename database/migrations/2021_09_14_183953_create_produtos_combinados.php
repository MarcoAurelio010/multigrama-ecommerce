<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdutosCombinados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produtos_combinados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_produto')->nullable();
            $table->string('nome')->nullable();
            $table->double('preco')->nullable();
            $table->text('detalhes')->nullable();
            $table->string('sku')->nullable();
            $table->integer('qtd_estoque')->nullable();
            $table->string('combinacao_atributos')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produtos_combinados');
    }
}
