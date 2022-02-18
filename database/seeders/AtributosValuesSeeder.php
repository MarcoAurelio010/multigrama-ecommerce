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
                'nome' => 'Vermelho',
                'imagem' => null,
                'cor_hexa' => 'ff0000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_atributo' => 1,
                'nome' => 'Azul',
                'imagem' => null,
                'cor_hexa' => '0000ff',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'id_atributo' => 2,
                'nome' => 'P',
                'imagem' => null,
                'cor_hexa' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'id_atributo' => 2,
                'nome' => 'M',
                'imagem' => null,
                'cor_hexa' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'id_atributo' => 3,
                'nome' => '36',
                'imagem' => null,
                'cor_hexa' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'id_atributo' => 3,
                'nome' => '40',
                'imagem' => null,
                'cor_hexa' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'id_atributo' => 1,
                'nome' => 'Oncinha',
                'imagem' => 'oncinha.jpeg',
                'cor_hexa' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
