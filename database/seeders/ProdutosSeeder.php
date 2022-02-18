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
                'nome' => 'Regata Básica',
                'preco' => 10,
                'relevancia' => 5,
                'detalhes' => 'Regata básica de marca desconhecida, popularmente conhecida como roupa da feira, mas na internet. Qualidade duvidosa, compra arriscada, porém barato.',
                'sku' => 'reg12345xyz',
                // 'qtd_estoque' => 20,
                // 'altura' => '5',
                // 'largura' => '20',
                // 'comprimento' => '20',
                // 'peso' => '200',
                'tem_atributos' => 1,
                'especificacao' => 'Eiiitaaa Mainhaaa!! Esse Lorem ipsum é só na sacanageeem!! E que abundância meu irmão viuu!! Assim você vai matar o papai. Só digo uma coisa, Domingo ela não vai! Danadaa!! Vem minha odalisca, agora faz essa cobra coral subir!!! Pau que nasce torto, Nunca se endireita. Tchannn!! Tchannn!! Tu du du pááá! Eu gostchu muitchu, heinn! danadinha! Mainhaa! Agora use meu lorem ipsum ordinária!!! Olha o quibeee! rema, rema, ordinária!.',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nome' => 'Polo Básica',
                'preco' => 20,
                'relevancia' => 5,
                'detalhes' => 'Polo básica de marca desconhecida, popularmente conhecida como roupa da feira, mas na internet. Qualidade duvidosa, compra arriscada, porém barato.',
                'sku' => 'polo12345xyz',
                // 'qtd_estoque' => 10,
                // 'altura' => '5',
                // 'largura' => '20',
                // 'comprimento' => '20',
                // 'peso' => '200',
                'tem_atributos' => 1,
                'especificacao' => 'Eiiitaaa Mainhaaa!! Esse Lorem ipsum é só na sacanageeem!! E que abundância meu irmão viuu!! Assim você vai matar o papai. Só digo uma coisa, Domingo ela não vai! Danadaa!! Vem minha odalisca, agora faz essa cobra coral subir!!! Pau que nasce torto, Nunca se endireita. Tchannn!! Tchannn!! Tu du du pááá! Eu gostchu muitchu, heinn! danadinha! Mainhaa! Agora use meu lorem ipsum ordinária!!! Olha o quibeee! rema, rema, ordinária!.',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nome' => 'Tênis básico',
                'preco' => 30,
                'relevancia' => 5,
                'detalhes' => 'Tênis básico, popularmente conhecido como imitação barata de marca famosa. Qualidade duvidosa, mas é barato.',
                'sku' => 'tenis12345xyz',
                // 'qtd_estoque' => 5,
                // 'altura' => '5',
                // 'largura' => '20',
                // 'comprimento' => '20',
                // 'peso' => '300',
                'tem_atributos' => 1,
                'especificacao' => 'Eiiitaaa Mainhaaa!! Esse Lorem ipsum é só na sacanageeem!! E que abundância meu irmão viuu!! Assim você vai matar o papai. Só digo uma coisa, Domingo ela não vai! Danadaa!! Vem minha odalisca, agora faz essa cobra coral subir!!! Pau que nasce torto, Nunca se endireita. Tchannn!! Tchannn!! Tu du du pááá! Eu gostchu muitchu, heinn! danadinha! Mainhaa! Agora use meu lorem ipsum ordinária!!! Olha o quibeee! rema, rema, ordinária!.',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
