<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnderecosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('enderecos')->delete();
        DB::table('enderecos')->insert([
            [
                'id' => 1,
                'id_cliente' => 2,
                // 'identificacao' => 'Casa',
                // 'default' => 1,
                'tipo' => 'cobranca',
                'cep' => '12910000',
                'endereco' => 'Rua José Antônio',
                'numero' => '100',
                'complemento' => 'Casa dos fundos',
                'bairro' => 'Bairro São Tadeu',
                'cidade' => 'Bragança Paulista',
                'estado' => 'SP',
                // 'referencia' => 'Ao lado da igreja azul',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_cliente' => 2,
                // 'identificacao' => 'Comercial',
                // 'default' => 0,
                'tipo' => 'entrega',
                'cep' => '12930010',
                'endereco' => 'Rua Antônio José',
                'numero' => '2040',
                'complemento' => 'Prédio 2 - Sala 102',
                'bairro' => 'Bairro Europa',
                'cidade' => 'Bragança Paulista',
                'estado' => 'SP',
                // 'referencia' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
