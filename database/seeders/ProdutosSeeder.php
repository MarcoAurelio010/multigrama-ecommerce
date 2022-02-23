<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('produtos')->delete();
        DB::table('produtos')->insert([
            [
                'id' => 1,
                'nome' => 'Café Em Grão Torrado 1KG',
                'preco' => 10,
                'relevancia' => 5,
                'detalhes' => 'Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'sku' => 'reg12345xyz',
                // 'qtd_estoque' => 20,
                // 'altura' => '5',
                // 'largura' => '20',
                // 'comprimento' => '20',
                // 'peso' => '200',
                'tem_atributos' => 0,
                'especificacao' => '<b>Conteúdo:</b> <br><br> - 1 Pack de Café Kopenhagen Torrado em Grãos Intenso de 1Kg <br><br> <b>Medidas:</b> - 130x70x340mm (CxLxA) <br><br> Destacamos que este produto é vendido em grãos, ou seja, para uma ótima experiência, é necessário possuir um moedor, que pode ser manual ou automático. Você pode encontrar em nosso site, na página de acessórios. Sobre harmonização, sugerimos experimentar seu Orfeu Intenso com queijo parmesão e/ou com goiabada. Estes sabores se complementam com o café e trazem sensações únicas no paladar. Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nome' => 'Café Em Grão Torrado 1KG 2',
                'preco' => 20,
                'relevancia' => 5,
                'detalhes' => 'Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'sku' => 'polo12345xyz',
                // 'qtd_estoque' => 10,
                // 'altura' => '5',
                // 'largura' => '20',
                // 'comprimento' => '20',
                // 'peso' => '200',
                'tem_atributos' => 0,
                'especificacao' => '<b>Conteúdo:</b> <br><br> - 1 Pack de Café Kopenhagen Torrado em Grãos Intenso de 1Kg <br><br> <b>Medidas:</b> - 130x70x340mm (CxLxA) <br><br> Destacamos que este produto é vendido em grãos, ou seja, para uma ótima experiência, é necessário possuir um moedor, que pode ser manual ou automático. Você pode encontrar em nosso site, na página de acessórios. Sobre harmonização, sugerimos experimentar seu Orfeu Intenso com queijo parmesão e/ou com goiabada. Estes sabores se complementam com o café e trazem sensações únicas no paladar. Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nome' => 'Café Em Grão Torrado 1KG 3',
                'preco' => 30,
                'relevancia' => 5,
                'detalhes' => 'Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'sku' => 'tenis12345xyz',
                // 'qtd_estoque' => 5,
                // 'altura' => '5',
                // 'largura' => '20',
                // 'comprimento' => '20',
                // 'peso' => '300',
                'tem_atributos' => 0,
                'especificacao' => '<b>Conteúdo:</b> <br><br> - 1 Pack de Café Kopenhagen Torrado em Grãos Intenso de 1Kg <br><br> <b>Medidas:</b> - 130x70x340mm (CxLxA) <br><br> Destacamos que este produto é vendido em grãos, ou seja, para uma ótima experiência, é necessário possuir um moedor, que pode ser manual ou automático. Você pode encontrar em nosso site, na página de acessórios. Sobre harmonização, sugerimos experimentar seu Orfeu Intenso com queijo parmesão e/ou com goiabada. Estes sabores se complementam com o café e trazem sensações únicas no paladar. Quando falamos que um café é Especial, estamos contando toda a sua história, desde o plantio até a sua xícara, todo o cuidado, dedicação e respeito pelo cafezal e pelo tempo.',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
