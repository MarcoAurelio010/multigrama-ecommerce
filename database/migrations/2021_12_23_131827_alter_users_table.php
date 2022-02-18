<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('id_facebook')->nullable()->after('nascimento');
            $table->text('id_google')->nullable()->after('id_facebook');
            $table->text('id_apple')->nullable()->after('id_google');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('id_facebook');
            $table->dropColumn('id_google');
            $table->dropColumn('id_apple');
        });
    }
}
