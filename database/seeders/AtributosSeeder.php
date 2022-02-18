<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtributosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('atributos')->delete();
        DB::table('atributos')->insert([
            [
                'id' => 1,
                'nome' => 'Cor',
                'tipo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nome' => 'Tamanho',
                'tipo' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nome' => 'Tamanho Calçado',
                'tipo' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
