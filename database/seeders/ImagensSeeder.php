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
                'source' => 'produto_img.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'source' => 'produto_img.jpg',
                'id_produto' => 1,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'source' => 'produto_img.jpg',
                'id_produto' => 2,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'source' => 'produto_img.jpg',
                'id_produto' => 2,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'source' => 'produto_img.jpg',
                'id_produto' => 3,
                'id_produto_combinado' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
