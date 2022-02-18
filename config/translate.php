<?php

return [
    'order' => [
        'status' => [
            '1' => 'Novo',
            '2' => 'Aprovado',
            '3' => 'Enviado',
            '4' => 'cancelado'
        ],
        'status-client' => [
            '1' => 'Aguardando pagamento',
            '2' => 'Seu pedido está sendo separado',
            '3' => 'Oba, seu pedido foi enviado! :)',
            '4' => 'Pedido cancelado'
        ],
        'shipping' => [
            'pac' => 'PAC',
            'sedex' => 'SEDEX'
        ]
    ],
    'payment' => [
        'method' => [
            'credit-card' => 'Cartão de crédito',
            'bank-slip' => 'Boleto bancário'
        ],
        'status' => [
            '1' => 'Pendente',
            '2' => 'Pago',
            '3' => 'Cancelado',
        ]
    ],
];
