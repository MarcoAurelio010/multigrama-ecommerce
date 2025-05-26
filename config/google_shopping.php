<?php

return [
    // Environment
    'credentials_path' => env('GOOGLE_SHOPPING_CREDENTIALS_PATH'),
    'merchant_id' => env('GOOGLE_SHOPPING_MERCHANT_ID'),
    
    // Base URLs
    'product_base_url' => env('GOOGLE_SHOPPING_PRODUCT_BASE_URL', env('APP_URL') . '/produto/'),
    'uploads_base_url' => env('GOOGLE_SHOPPING_UPLOADS_BASE_URL', env('APP_URL') . '/uploads/'),
];