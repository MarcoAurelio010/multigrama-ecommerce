<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('banners')->delete();
        DB::table('banners')->insert([
            [
                'id' => 1,
                'modelo' => 1,
                'texto' => 'Variedade em <b>Cafés especiais</b>',
                'sub_texto' => 'Compre com conforto, segurança e comodidade',
                'botao' => 1,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => null,
                'imagem' => 'banner-principal.jpg',
                'ordem' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'modelo' => 2,
                'texto' => 'Variedade em <b>Cafés especiais</b>',
                'sub_texto' => 'Compre com conforto, segurança e comodidade',
                'botao' => 1,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => null,
                'imagem' => 'banner-principal.jpg',
                'ordem' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'modelo' => 3,
                'texto' => 'Variedade em <b>Cafés especiais</b>',
                'sub_texto' => 'Compre com conforto, segurança e comodidade',
                'botao' => 1,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => null,
                'imagem' => 'banner-principal.jpg',
                'ordem' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'modelo' => 4,
                'texto' => 'Variedade em <b>Cafés especiais</b>',
                'sub_texto' => 'Compre com conforto, segurança e comodidade',
                'botao' => 1,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => null,
                'imagem' => 'banner-principal.jpg',
                'ordem' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
