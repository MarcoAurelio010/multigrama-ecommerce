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
                'nome' => 'Cafés Especiais',
                'parent_id' => null,
                'imagem' => 'acompanhamentos_img.jpg',
                'imagem_thumb' => 'thumb_categoria_um.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nome' => 'Bules e bandejas',
                'parent_id' => null,
                'imagem' => 'acompanhamentos_img.jpg',
                'imagem_thumb' => 'thumb_categoria_dois.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nome' => 'Xícaras e canecas',
                'parent_id' => null,
                'imagem' => 'acompanhamentos_img.jpg',
                'imagem_thumb' => 'thumb_categoria_tres.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'nome' => 'Acompanhamentos',
                'parent_id' => null,
                'imagem' => 'acompanhamentos_img.jpg',
                'imagem_thumb' => 'thumb_categoria_quatro.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'nome' => 'Macchiato',
                'parent_id' => 1,
                'imagem' => null,
                'imagem_thumb' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'nome' => 'Cappuccino',
                'parent_id' => 1,
                'imagem' => null,
                'imagem_thumb' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'nome' => 'Caramel Macchiatto',
                'parent_id' => 1,
                'imagem' => null,
                'imagem_thumb' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
