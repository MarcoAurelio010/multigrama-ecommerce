<?php

require __DIR__ . '/vendor/autoload.php';

use App\Services\GoogleShoppingService;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Produtos;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$googleShoppingService = $app->make(GoogleShoppingService::class);

try {
    $produto = Produtos::firstOrCreate(
        ['sku' => 'test-sku-1233'],
        [
            'nome' => 'Café Em Grão 1KG 4',
            'preco' => 99.99,
            'detalhes' => 'Descrição do produto de teste.',
            'sku' => 'test-sku-123',
            'qtd_estoque' => 100,
            'altura' => 20,
            'largura' => 15,
            'comprimento' => 10,
            'peso' => 0.5,
            'status' => Produtos::STATUS_ACTIVE,
        ]
    );

    $productData = $googleShoppingService->prepareProductData($produto);
    $response = $googleShoppingService->createProduct($productData);

    echo "Produto enviado com sucesso: " . $response->getId() . "\n";
} catch (Exception $e) {
    echo "Erro ao enviar produto: " . $e->getMessage() . "\n";
}