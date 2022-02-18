<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutosAtributosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos_atributos')->delete();
        DB::table('produtos_atributos')->insert([
            [
                'id' => 1,
                'id_produto' => 1,
                'id_atributo' => 1,
            ],
            [
                'id' => 2,
                'id_produto' => 1,
                'id_atributo' => 2,
            ],
            [
                'id' => 3,
                'id_produto' => 2,
                'id_atributo' => 1,
            ],
            [
                'id' => 4,
                'id_produto' => 2,
                'id_atributo' => 3,
            ],
        ]);
    }
}
