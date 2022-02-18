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
                'texto' => 'Variedade em <b>Tênis e sapatos</b>',
                'sub_texto' => null,
                'botao' => 1,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => 'https://www.google.com/',
                'imagem' => 'banner_nike_calcado.jpg',
                'ordem' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'modelo' => 2,
                'texto' => 'Variedade em <b>Sandalhas</b>',
                'sub_texto' => null,
                'botao' => null,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => null,
                'imagem' => 'banner_nike_calcado.jpg',
                'ordem' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'modelo' => 3,
                'texto' => 'Variedade em <b>Botas</b>',
                'sub_texto' => null,
                'botao' => null,
                'texto_botao' => 'Conheça nossos produtos',
                'link_botao' => null,
                'imagem' => 'banner_nike_calcado.jpg',
                'ordem' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
