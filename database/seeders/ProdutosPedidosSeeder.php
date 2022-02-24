<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutosPedidosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos_pedidos')->delete();
        DB::table('produtos_pedidos')->insert([
            [
                'id' => 1,
                'id_pedido' => 1,
                'id_produto' => 1,
                'produto_combinado_id' => 1,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_pedido' => 1,
                'id_produto' => 2,
                'produto_combinado_id' => 2,
                'quantidade' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'id_pedido' => 1,
                'id_produto' => 3,
                'produto_combinado_id' => 3,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'id_pedido' => 2,
                'id_produto' => 1,
                'produto_combinado_id' => 1,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'id_pedido' => 3,
                'id_produto' => 3,
                'produto_combinado_id' => 3,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'id_pedido' => 4,
                'id_produto' => 2,
                'produto_combinado_id' => 2,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'id_pedido' => 4,
                'id_produto' => 1,
                'produto_combinado_id' => 1,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'id_pedido' => 5,
                'id_produto' => 2,
                'produto_combinado_id' => 2,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'id_pedido' => 5,
                'id_produto' => 1,
                'produto_combinado_id' => 1,
                'quantidade' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
