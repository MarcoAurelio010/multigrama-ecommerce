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
                'nome' => 'Regata Básica Vermelha P',
                'combinacao_atributos' => json_encode([1 => 1, 2 => 3]),
                'preco' => 10,
                'detalhes' => 'Regata básica de marca desconhecida, popularmente conhecida como roupa da feira, mas na internet. Qualidade duvidosa, compra arriscada, porém barato.',
                'sku' => 'reg12345xyz-Verm-P',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'id_produto' => 1,
                'nome' => 'Regata Básica Azul M',
                'combinacao_atributos' => json_encode([1 => 2, 2 => 4]),
                'preco' => 10,
                'detalhes' => 'Regata básica de marca desconhecida, popularmente conhecida como roupa da feira, mas na internet. Qualidade duvidosa, compra arriscada, porém barato.',
                'sku' => 'reg12345xyz-Azul-M',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'id_produto' => 1,
                'nome' => 'Regata Básica Vermelha M',
                'combinacao_atributos' => json_encode([1 => 1, 2 => 4]),
                'preco' => 10,
                'detalhes' => 'Regata básica de marca desconhecida, popularmente conhecida como roupa da feira, mas na internet. Qualidade duvidosa, compra arriscada, porém barato.',
                'sku' => 'reg12345xyz-Verm-M',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_produto' => 2,
                'nome' => 'Polo Básica Azul M',
                'combinacao_atributos' => json_encode([1 => 2, 2 => 4]),
                'preco' => 20,
                'detalhes' => 'Polo básica de marca desconhecida, popularmente conhecida como roupa da feira, mas na internet. Qualidade duvidosa, compra arriscada, porém barato.',
                'sku' => 'polo12345xyz-Azul-M',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'id_produto' => 3,
                'nome' => 'Tênis Básico Azul 40',
                'combinacao_atributos' => json_encode([1 => 2, 3 => 6]),
                'preco' => 30,
                'detalhes' => 'Tênis básico, popularmente conhecido como imitação barata de marca famosa. Qualidade duvidosa, mas é barato.',
                'sku' => 'tenis12345xyz-Azul-40',
                'status' => ProdutosCombinados::STATUS_ACTIVE,
                'qtd_estoque' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
