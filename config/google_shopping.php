<?php

return [
    'merchant_id' => env('GOOGLE_SHOPPING_MERCHANT_ID'),
    'default_category_id' => env('GOOGLE_SHOPPING_DEFAULT_CATEGORY_ID', ''),
    'is_enabled' => env('GOOGLE_SHOPPING_IS_ENABLED', false),
];
