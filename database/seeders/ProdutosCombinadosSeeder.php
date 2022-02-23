<?php

namespace Database\Seeders;

use App\Models\ProdutosCombinados;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutosCombinadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos_combinados')->delete();
        DB::table('produtos_combinados')->insert([
            [
                'id' => 1,
                'id_produto' => 1,
                'nome' => 'Café Em Grão Torrado 1KG',
                'combinacao_atributos' => null,
                'preco' => 10,
                'detalhes' => 'Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'sku' => 'cafe1234',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_produto' => 2,
                'nome' => 'Café Em Grão Torrado 1KG 2',
                'combinacao_atributos' => null,
                'preco' => 10,
                'detalhes' => 'Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'sku' => 'cafe5678',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'id_produto' => 3,
                'nome' => 'Café Em Grão Torrado 1KG 3',
                'combinacao_atributos' => null,
                'preco' => 10,
                'detalhes' => 'Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'sku' => 'cafe9000',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
