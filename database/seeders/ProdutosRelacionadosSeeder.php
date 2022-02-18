<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutosRelacionadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos_relacionados')->delete();
        DB::table('produtos_relacionados')->insert([
            [
                'id_produto' => 1,
                'id_produto_relacionado' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_produto' => 1,
                'id_produto_relacionado' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_produto' => 2,
                'id_produto_relacionado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_produto' => 2,
                'id_produto_relacionado' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                 'id_produto' => 3,
                 'id_produto_relacionado' => 1,
                 'created_at' => now(),
                 'updated_at' => now(),
            ],
            [
                'id_produto' => 3,
                'id_produto_relacionado' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
