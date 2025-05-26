<?php

namespace App\Observers;

use App\Models\ProdutosCombinados;
use App\Services\GoogleShoppingService;

class ProdutosCombinadosObserver
{
    protected GoogleShoppingService $googleShoppingService;

    public function __construct(GoogleShoppingService $googleShoppingService)
    {
        $this->googleShoppingService = $googleShoppingService;
    }

    public function created(ProdutosCombinados $combinado): void
    {
        $productData = $this->mapToGoogleProduct($combinado);
        $this->googleShoppingService->createProductAndSaveId($combinado, $productData);
    }

    public function updated(ProdutosCombinados $combinado): void
    {
        if ($this->onlyGoogleProductIdChanged($combinado)) {
            return;
        }

        if (!empty($combinado->google_product_id)) {
            $productData = $this->mapToGoogleProduct($combinado);
            $this->googleShoppingService->updateProduct($combinado->google_product_id, $productData);
        }
    }

    public function deleted(ProdutosCombinados $combinado): void
    {
        if (!empty($combinado->google_product_id)) {
            $this->googleShoppingService->deleteProduct($combinado->google_product_id);
        }
    }


    private function onlyGoogleProductIdChanged(ProdutosCombinados $combinado): bool
    {
        $changes = $combinado->getChanges();
        return count($changes) === 1 && array_key_exists('google_product_id', $changes);
    }


    private function mapToGoogleProduct(ProdutosCombinados $combinado): array
    {
        return [
            'sku' => $combinado->sku,
            'title' => $combinado->nome,
            'description' => $combinado->descricao,
            'link' => $combinado->url,
            'image_link' => $combinado->imagem_url,
            'availability' => $combinado->estoque > 0 ? 'in stock' : 'out of stock',
            'category' => $combinado->categoria_google,
            'price' => $combinado->preco,
            'shipping_price' => $combinado->frete,
            'weight' => $combinado->peso,
        ];
    }
}