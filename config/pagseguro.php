<?php

return [
    // Environment
    'sandbox' => env('PAGSEGURO_SANDBOX', true),

    // Auth
    'token' => env('PAGSEGURO_TOKEN'),
    'public_key' => env('PAGSEGURO_PUBLIC_KEY', ''),

    // Pagamentos
    'nome_estabelecimento' => env('PAGSEGURO_NOME_NA_FATURA_CARTAO', ''),
    'max_installments_allowed' => env('PAGSEGURO_MAX_INSTALLMENTS_ALLOWED', 10),
    'max_installments_without_tax' => env('PAGSEGURO_MAX_INSTALLMENTS_WITHOUT_TAX', 3),
    'boleto_days_to_expire' => env('PAGSEGURO_BOLETO_DAYS_TO_EXPIRE', 1),
];
