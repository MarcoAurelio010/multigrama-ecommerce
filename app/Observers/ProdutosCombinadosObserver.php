<?php

namespace App\Observers;

use App\Models\ProdutosCombinados;
use App\Services\GoogleShoppingService;

class ProdutosCombinadosObserver
{
    protected GoogleShoppingService $googleShoppingService;

    public function __construct(GoogleShoppingService $googleShoppingService)
    {
        if (config('google_shopping.is_enabled')) {
            $this->googleShoppingService = $googleShoppingService;
        }
    }

    public function created(ProdutosCombinados $product): void
    {
        if (!config('google_shopping.is_enabled')) {
            return;
        }

        $this->googleShoppingService->createProductAndSaveId($product);
    }

    public function updated(ProdutosCombinados $product): void
    {
        if (!config('google_shopping.is_enabled')) {
            return;
        }

        if ($this->onlyGoogleProductIdChanged($product) || $this->onlyAmountChanged($product)) {
            return;
        }

        if (!is_null($product->google_product_id)) {
            $this->googleShoppingService->updateProduct($product);
            return;
        }

        $this->googleShoppingService->createProductAndSaveId($product);
    }

    public function deleted(ProdutosCombinados $product): void
    {
        if (!config('google_shopping.is_enabled')) {
            return;
        }

        if (!empty($product->google_product_id)) {
            $this->googleShoppingService->deleteProduct($product->google_product_id);
        }
    }


    private function onlyGoogleProductIdChanged(ProdutosCombinados $product): bool
    {
        $changes = $product->getChanges();
        return count($changes) === 1 && array_key_exists('google_product_id', $changes);
    }

    private function onlyAmountChanged(ProdutosCombinados $product): bool
    {
        $changes = $product->getChanges();
        return count($changes) === 1 && array_key_exists('qtd_estoque', $changes);
    }
}
