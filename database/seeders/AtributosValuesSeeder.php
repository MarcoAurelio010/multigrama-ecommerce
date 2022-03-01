<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtributosValuesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('atributos_values')->delete();
        DB::table('atributos_values')->insert([
            [
                'id' => 1,
                'id_atributo' => 1,
                'nome' => 'Preto',
                'imagem' => null,
                'cor_hexa' => '000000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_atributo' => 2,
                'nome' => 'P',
                'imagem' => null,
                'cor_hexa' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
