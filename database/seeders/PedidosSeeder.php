<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PedidosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('pedidos')->delete();
        DB::table('pedidos')->insert([
            [
                'id' => 1,
                'id_cliente' => 2,
                'preco_produtos' => 100,
                'opcao_frete' => 'pac',
                'preco_frete' => 69.66,
                'descontos' => 0,
                'preco_total' => 169.66,
                'previsao_entrega' => 7,
                'id_endereco_entrega' => 2,
                'endereco_cobranca_id' => 2,
                'status' => 1,
                'enviado_em' => null,
                'pago_em' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_cliente' => 2,
                'preco_produtos' => 20,
                'opcao_frete' => 'sedex',
                'preco_frete' => 33,
                'descontos' => 0,
                'preco_total' => 53,
                'previsao_entrega' => 7,
                'id_endereco_entrega' => 1,
                'endereco_cobranca_id' => 1,
                'status' => 4,
                'enviado_em' => null,
                'pago_em' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'id_cliente' => 2,
                'preco_produtos' => 60,
                'opcao_frete' => 'sedex',
                'preco_frete' => 17,
                'descontos' => 0,
                'preco_total' => 77,
                'previsao_entrega' => 7,
                'id_endereco_entrega' => 1,
                'endereco_cobranca_id' => 1,
                'status' => 3,
                'enviado_em' => now(),
                'pago_em' => now(),
                'created_at' => Carbon::now()->subMonths(2),
                'updated_at' => Carbon::now()->subMonths(2),
            ],
            [
                'id' => 4,
                'id_cliente' => 2,
                'preco_produtos' => 60,
                'opcao_frete' => 'pac',
                'preco_frete' => 5,
                'descontos' => 0,
                'preco_total' => 65,
                'previsao_entrega' => 7,
                'id_endereco_entrega' => 1,
                'endereco_cobranca_id' => 1,
                'status' => 3,
                'enviado_em' => Carbon::now()->subMonths(1),
                'pago_em' => Carbon::now()->subMonths(1),
                'created_at' => Carbon::now()->subMonths(2),
                'updated_at' => Carbon::now()->subMonths(2),
            ],
            [
                'id' => 5,
                'id_cliente' => 2,
                'preco_produtos' => 60,
                'opcao_frete' => 'pac',
                'preco_frete' => 5,
                'descontos' => 0,
                'preco_total' => 65,
                'previsao_entrega' => 7,
                'id_endereco_entrega' => 1,
                'endereco_cobranca_id' => 1,
                'status' => 2,
                'enviado_em' => null,
                'pago_em' => Carbon::now()->subMonths(1),
                'created_at' => Carbon::now()->subMonths(2),
                'updated_at' => Carbon::now()->subMonths(2),
            ],
        ]);
    }
}
