<?php

return [
    'sandbox' => env('PAGSEGURO_SANDBOX', true),
    'email' => env('PAGSEGURO_EMAIL'),
    'token' => env('PAGSEGURO_TOKEN'),
    'min_installments_without_tax' => env('MIN_INSTALLMENTS_WITHOUT_TAX', 2),
];