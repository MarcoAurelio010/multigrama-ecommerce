<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutosCategoriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos_categorias')->delete();
        DB::table('produtos_categorias')->insert([
            [
                'id' => 1,
                'id_produto' => 1,
                'id_categoria' => 1,
            ],
            [
                'id' => 2,
                'id_produto' => 1,
                'id_categoria' => 3,
            ],
            [
                'id' => 3,
                'id_produto' => 2,
                'id_categoria' => 1,
            ],
            [
                'id' => 4,
                'id_produto' => 2,
                'id_categoria' => 4,
            ],
            [
                'id' => 5,
                'id_produto' => 3,
                'id_categoria' => 2,
            ],
            [
                'id' => 6,
                'id_produto' => 3,
                'id_categoria' => 5,
            ],
        ]);
    }
}
