<?php

namespace App\Observers;

use App\Models\Produtos;
use App\Services\GoogleShoppingService;

class ProdutosObserver
{
    protected $googleShoppingService;

    public function __construct(GoogleShoppingService $googleShoppingService)
    {
        $this->googleShoppingService = $googleShoppingService;
    }

    public function created(Produtos $produto)
    {
        $productData = $this->mapToGoogleProduct($produto);
        $response = $this->googleShoppingService->createProduct($productData);

        $produto->google_product_id = $response->getId();
        $produto->save();
    }

    public function updated(Produtos $produto)
    {
        if ($produto->wasChanged()) {
            $productData = $this->mapToGoogleProduct($produto);
            $this->googleShoppingService->updateProduct($produto->google_product_id, $productData);
        }
    }

    public function deleted(Produtos $produto)
    {
        $this->googleShoppingService->deleteProduct($produto->google_product_id);
    }

    private function mapToGoogleProduct(Produtos $produto)
    {
        return [
            'sku' => $produto->sku,
            'title' => $produto->nome,
            'description' => $produto->descricao,
            'link' => $produto->url,
            'image_link' => $produto->imagem_url,
            'availability' => $produto->estoque > 0 ? 'in stock' : 'out of stock',
            'category' => $produto->categoria_google,
            'price' => $produto->preco,
            'shipping_price' => $produto->frete,
            'weight' => $produto->peso,
        ];
    }
}