<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutoCombinadoValorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos_combinados_valores')->delete();
        DB::table('produtos_combinados_valores')->insert([
            [
                'id' => 1,
                'produto_id' => 1,
                'produto_combinado_id' => 1,
                'atributo_valor_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'produto_id' => 1,
                'produto_combinado_id' => 1,
                'atributo_valor_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'produto_id' => 2,
                'produto_combinado_id' => 2,
                'atributo_valor_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'produto_id' => 2,
                'produto_combinado_id' => 2,
                'atributo_valor_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'produto_id' => 3,
                'produto_combinado_id' => 3,
                'atributo_valor_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'produto_id' => 3,
                'produto_combinado_id' => 3,
                'atributo_valor_id' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'produto_id' => 1,
                'produto_combinado_id' => 4,
                'atributo_valor_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'produto_id' => 1,
                'produto_combinado_id' => 4,
                'atributo_valor_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'produto_id' => 1,
                'produto_combinado_id' => 5,
                'atributo_valor_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'produto_id' => 1,
                'produto_combinado_id' => 5,
                'atributo_valor_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
