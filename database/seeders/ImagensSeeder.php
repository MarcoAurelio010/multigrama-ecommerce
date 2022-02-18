<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImagensSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('imagens')->delete();
        DB::table('imagens')->insert([
            [
                'id' => 1,
                'source' => 'regata_vermelha.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'source' => 'regata_vermelha.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'source' => 'regata_vermelha.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            [
                'id' => 4,
                'source' => 'regata_azul.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            [
                'id' => 5,
                'source' => 'regata_azul.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            [
                'id' => 6,
                'source' => 'regata_vermelha.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'source' => 'regata_listagem.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'source' => 'regata_listagem.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 2,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 2,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 11,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 2,
                'id_produto_combinado' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 12,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 2,
                'id_produto_combinado' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 13,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 3,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 14,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 3,
                'id_produto_combinado' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15,
                'source' => 'Banner_Calcado_img.jpg',
                'id_produto' => 3,
                'id_produto_combinado' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
