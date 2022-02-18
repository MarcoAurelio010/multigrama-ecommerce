<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categoria')->delete();
        DB::table('categoria')->insert([
            [
                'id' => 1,
                'nome' => 'Camisetas',
                'parent_id' => null,
                'imagem' => 'categoria_tenis_img.jpg',
                'imagem_thumb' => 'categoria_tenis_1@2x.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nome' => 'Calçados',
                'parent_id' => null,
                'imagem' => 'categoria_tenis_img.jpg',
                'imagem_thumb' => 'categoria_tenis_1@2x.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nome' => 'Regata',
                'parent_id' => 1,
                'imagem' => null,
                'imagem_thumb' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'nome' => 'Polo',
                'parent_id' => 1,
                'imagem' => null,
                'imagem_thumb' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'nome' => 'Tênis',
                'parent_id' => 2,
                'imagem' => null,
                'imagem_thumb' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
