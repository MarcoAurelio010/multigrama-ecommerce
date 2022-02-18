<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBanners extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('modelo')->nullable();
            $table->string('texto')->nullable();
            $table->string('sub_texto')->nullable();
            $table->integer('botao')->nullable();
            $table->string('texto_botao')->nullable();
            $table->string('link_botao')->nullable();
            $table->string('imagem')->nullable();
            $table->unsignedBigInteger('ordem')->nullable();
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
        Schema::dropIfExists('banners');
    }
}
