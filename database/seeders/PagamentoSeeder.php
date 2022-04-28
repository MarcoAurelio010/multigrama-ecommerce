<?php

namespace Database\Seeders;

use App\Models\Pagamentos;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('pagamentos')->delete();
        DB::table('pagamentos')->insert([
            [
                'id' => 1,
                'id_pedido' => 1,
                'valor' => 169.66,
                'metodo_pagamento' => Pagamentos::METHOD_CREDIT_CARD,
                'id_transacao' => uniqid(),
                'status' => Pagamentos::STATUS_PENDING[0],
                'ultimos_digitos' => '5133',
                'parcelas' => 10,
                'bandeira' => 'Mastercard',
                'link_pagamento' => null,
                'valor_por_parcela' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'id_pedido' => 2,
                'valor' => 53,
                'metodo_pagamento' => Pagamentos::METHOD_CREDIT_CARD,
                'id_transacao' => uniqid(),
                'status' => Pagamentos::STATUS_CANCELED[0],
                'ultimos_digitos' => '5133',
                'parcelas' => 6,
                'bandeira' => 'Mastercard',
                'link_pagamento' => null,
                'valor_por_parcela' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'id_pedido' => 3,
                'valor' => 77,
                'metodo_pagamento' => Pagamentos::METHOD_CREDIT_CARD,
                'id_transacao' => uniqid(),
                'status' => Pagamentos::STATUS_PAID[0],
                'ultimos_digitos' => '5133',
                'parcelas' => 9,
                'bandeira' => 'Mastercard',
                'link_pagamento' => null,
                'valor_por_parcela' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'id_pedido' => 4,
                'valor' => 65,
                'metodo_pagamento' => Pagamentos::METHOD_BANK_SLIP,
                'id_transacao' => uniqid(),
                'status' => Pagamentos::STATUS_PAID[0],
                'ultimos_digitos' => null,
                'parcelas' => 1,
                'bandeira' => null,
                'link_pagamento' => null,
                'valor_por_parcela' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'id_pedido' => 5,
                'valor' => 65,
                'metodo_pagamento' => Pagamentos::METHOD_BANK_SLIP,
                'id_transacao' => uniqid(),
                'status' => Pagamentos::STATUS_PAID[0],
                'ultimos_digitos' => null,
                'parcelas' => 1,
                'bandeira' => null,
                'link_pagamento' => null,
                'valor_por_parcela' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
