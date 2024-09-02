<?php

return [
    'sandbox' => env('PAGSEGURO_SANDBOX', true),
    // 'email' => env('PAGSEGURO_EMAIL'),
    'token' => env('PAGSEGURO_TOKEN'),
    'min_installments_without_tax' => env('MIN_INSTALLMENTS_WITHOUT_TAX', 2),
    'nome_estabelecimento' => env('PAGSEGURO_NOME_ESTABELECIMENTO', ''),
    'public_key' => env('PAGSEGURO_PUBLIC_KEY', ''),
];
