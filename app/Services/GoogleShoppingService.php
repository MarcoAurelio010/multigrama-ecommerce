<?php

namespace App\Services;

use App\Models\Produtos;
use Exception;

use Google\Client as Google_Client;
use Google\Service\ShoppingContent as Google_Service_ShoppingContent;
use Google\Service\ShoppingContent\Price as Google_Price;
use Google\Service\ShoppingContent\Product as Google_Product;
use App\Models\ProdutosCombinados;

class GoogleShoppingService
{
    protected $client;
    protected $service;
    protected $merchantId;

    public function __construct()
    {
        $keysFilePath = storage_path('keys/google-shopping-credentials.json');
        if (!file_exists($keysFilePath)) {
            throw new Exception("Arquivo de credenciais do Google Shopping não encontrado: $keysFilePath");
        }
        $isAssociativeFile = true;
        $credentials = json_decode(file_get_contents($keysFilePath), $isAssociativeFile);

        $this->merchantId = config('google_shopping.merchant_id');
        if (empty($this->merchantId)) {
            throw new Exception("Merchant ID não configurado no arquivo de configuração.");
        }

        $this->client = new Google_Client();
        $this->client->setApplicationName('Google Shopping API Integration');

        $this->client->setAuthConfig($credentials);
        $this->client->addScope(Google_Service_ShoppingContent::CONTENT);

        $ensureSSL = true;
        $this->client->setHttpClient(new \GuzzleHttp\Client([
            'verify' => $ensureSSL,
        ]));

        $this->service = new Google_Service_ShoppingContent($this->client);
        $this->merchantId = config('google_shopping.merchant_id');
    }

    public function createProductAndSaveId(ProdutosCombinados $produto)
    {
        $response = $this->createProduct($produto);
        $produto->google_product_id = $response->getId();

        $produto->save();
        // dd($response., $response->getId();)
    }

    public function createProduct(ProdutosCombinados $productData)
    {
        try {
            $googleProduct = $this->mapToGoogleProduct($productData);

            $response = $this->service->products->insert($this->merchantId, $googleProduct);
            return $response;
        } catch (Exception $e) {
            throw new Exception("Erro ao criar produto no Google Shopping: " . $e->getMessage());
        }
    }

    public function updateProduct(ProdutosCombinados $productData)
    {
        try {
            $is_updating = true;
            $googleProduct = $this->mapToGoogleProduct($productData, $is_updating);

            $response = $this->service->products->update(
                $this->merchantId,
                $productData->google_product_id,
                $googleProduct
            );
            return $response;
        } catch (Exception $e) {
            throw new Exception("Erro ao atualizar produto no Google Shopping: " . $e->getMessage());
        }
    }

    public function deleteProduct(string $productId)
    {
        try {
            $this->service->products->delete($this->merchantId, $productId);
        } catch (Exception $e) {
            throw new Exception("Erro ao deletar produto no Google Shopping: " . $e->getMessage());
        }
    }

    private function mapToGoogleProduct(ProdutosCombinados $product, $is_updating = false): Google_Product
    {
        $googleProduct = new Google_Product();
        if (!$is_updating) {
            $googleProduct->setOfferId((string)($product->sku ?? $product->id));
            $googleProduct->setTargetCountry('BR');
            $googleProduct->setContentLanguage('pt');
            $googleProduct->setChannel('online');
            $googleProduct->setCondition('new');
        }

        $googleProduct->setTitle((string)($product->nome ?? ''));
        $googleProduct->setDescription((string)($product->detalhes ?? 'Descrição não disponível'));

        // Product link
        $productUrl = url('/products/' . $product->id);
        $googleProduct->setLink($productUrl);


        $baseProduct = Produtos::with(['imagens', 'categorias'])->find($product->id_produto);


        // Category (Google Product Category)
        $categoryId = $this->getGoogleCategoryId($baseProduct);
        $googleProduct->setGoogleProductCategory($categoryId);

        $imageUrl = $this->getProductImageUrl($baseProduct);
        $googleProduct->setImageLink($imageUrl);


        $googleProduct->setAvailability(($product->qtd_estoque ?? 0) > 0 ? 'Em estoque' : 'Esgotado');

        $price = new Google_Price();
        $price->setValue(number_format((float)($product->preco ?? 0), 2, '.', ''));
        $price->setCurrency('BRL');
        $googleProduct->setPrice($price);

        return $googleProduct;
    }

    /**
     * Get the Google Product Category ID for a product.
     */
    private function getGoogleCategoryId(Produtos $product)
    {
        $categoryId = null;
        if ($product->categorias && count($product->categorias) > 0) {
            $lastCategoria = $product->categorias->last();
            $categoryId = $lastCategoria->google_category_id;
        }
        return $categoryId ?? config('google_shopping.default_category_id');
    }

    private function getProductImageUrl($product)
    {
        $defaultImage = 'img/uploads/products/produto_placeholder.jpg';
        $imageUrl = asset($defaultImage);

        if (!empty($product->imagens) && count($product->imagens) > 0) {
            $image = $product->imagens[0];
            $source = $image->source ?? null;
            if (!blank($source)) {
                $imageUrl = asset('img/uploads/products/' . $source);
            }
        }
        return $imageUrl;
    }


    public function syncProductsToGoogle()
    {
        $products = ProdutosCombinados::where('status', ProdutosCombinados::STATUS_ACTIVE)->get();

        foreach ($products as $product) {
            try {
                $this->createProduct($product);
                echo "Produto enviado: {$product->title}\n";
            } catch (Exception $e) {
                echo "Erro ao enviar produto {$product->title}: {$e->getMessage()}\n";
            }
        }
    }
}
