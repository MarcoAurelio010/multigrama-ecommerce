<?php

namespace App\Services;

use Google_Client;
use Google_Service_ShoppingContent;
use Google_Service_ShoppingContent_Product;
use Google_Service_ShoppingContent_Price;
use Exception;
use App\Models\Product;

class GoogleShoppingService
{
    protected $client;
    protected $service;
    protected $merchantId;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setApplicationName('Google Shopping API Integration');

        $jsonPath = env('GOOGLE_SHOPPING_CREDENTIALS_PATH');
        if (file_exists($jsonPath)) {
            $jsonContent = file_get_contents($jsonPath);
            $credentials = json_decode($jsonContent, true);
            $this->client->setAuthConfig($credentials);
        } else {
            throw new Exception("Arquivo de credenciais do Google Shopping não encontrado: $jsonPath");
        }

        $this->client->addScope(Google_Service_ShoppingContent::CONTENT);

        $this->client->setHttpClient(new \GuzzleHttp\Client([
            'verify' => false, 
        ]));

        $this->service = new Google_Service_ShoppingContent($this->client);
        $this->merchantId = env('GOOGLE_SHOPPING_MERCHANT_ID');
    }

    public function createProductAndSaveId($combinado, $productData)
    {
        $response = $this->createProduct($productData);
        $combinado->google_product_id = $response->getId();
        $combinado->save();
    }

    public function createProduct(array $productData)
    {
        try {
            $googleProduct = $this->mapToGoogleProduct($productData);

            $response = $this->service->products->insert($this->merchantId, $googleProduct);
            return $response;
        } catch (Exception $e) {
            throw new Exception("Erro ao criar produto no Google Shopping: " . $e->getMessage());
        }
    }

    public function updateProduct(string $productId, array $productData)
    {
        try {
            $product = $this->mapToGoogleProduct($productData);
            $response = $this->service->products->insert($this->merchantId, $product);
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

    public function getProduct(string $sku)
    {
        try {
            $productId = "online:pt-BR:BR:$sku";
            $response = $this->service->products->get($this->merchantId, $productId);
            return $response;
        } catch (Exception $e) {
            throw new Exception("Erro ao buscar produto no Google Shopping: " . $e->getMessage());
        }
    }

    private function mapToGoogleProduct(array $product)
    {
        $googleProduct = new Google_Service_ShoppingContent_Product();
        $googleProduct->setOfferId($product['sku']);
        $googleProduct->setTitle($product['title']);
        $googleProduct->setDescription($product['description']);
        $googleProduct->setLink($product['link']);
        $googleProduct->setImageLink($product['image_link']);
        $googleProduct->setContentLanguage('pt');
        $googleProduct->setTargetCountry('BR');
        $googleProduct->setChannel('online');
        $googleProduct->setAvailability($product['availability']);
        $googleProduct->setCondition('new');
        $googleProduct->setGoogleProductCategory($product['category']);

        $price = new Google_Service_ShoppingContent_Price();
        $price->setValue($product['price']);
        $price->setCurrency('BRL');
        $googleProduct->setPrice($price);

        return $googleProduct;
    }

    public function listProducts()
    {
        try {
            $parameters = ['maxResults' => 10];
            $products = $this->service->products->listProducts($this->merchantId, $parameters);

            if (!empty($products->getResources())) {
                foreach ($products->getResources() as $product) {
                    echo "Produto encontrado: {$product->getId()} - {$product->getTitle()}\n";
                }
            } else {
                echo "Nenhum produto encontrado no Google Shopping.\n";
            }
        } catch (Exception $e) {
            echo "Erro ao listar produtos: {$e->getMessage()}\n";
        }
    }

    public function syncProductsToGoogle()
    {
        $products = Product::all();

        foreach ($products as $product) {
            try {
                $productData = $this->prepareProductData($product);

                $this->createProduct($productData);
                echo "Produto enviado: {$product->title}\n";
            } catch (Exception $e) {
                echo "Erro ao enviar produto {$product->title}: {$e->getMessage()}\n";
            }
        }
    }

    public function syncExistingProducts()
    {
        $produtos = Produtos::where('status', Produtos::STATUS_ACTIVE)->get();

        foreach ($produtos as $produto) {
            try {
                $productData = $this->prepareProductData($produto);

                $response = $this->createProduct($productData);

            } catch (Exception $e) {
                echo "Erro ao enviar produto {$produto->nome}: {$e->getMessage()}\n";
            }
        }
    }

    public function prepareProductData($produto): array
    {
        $categorias = $produto['categorias'] ?? [];
        $googleCategoryId = isset($categorias[0]['google_category_id']) ? $categorias[0]['google_category_id'] : '2271';

        $imagens = $produto['imagens'] ?? [];
        $image = isset($imagens[0]['source']) ? $imagens[0]['source'] : 'default.jpg';

        $productBaseUrl = rtrim(config('google_shopping.product_base_url'), '/');
        $uploadsBaseUrl = rtrim(config('google_shopping.uploads_base_url'), '/');

        $imageLink = $uploadsBaseUrl . '/' . $image;
        $productLink = $productBaseUrl . '/' . $produto['id'];

        return [
            'sku'        => (string)($produto['sku'] ?? $produto['id']),
            'title'      => (string)($produto['nome'] ?? ''),
            'description'=> (string)($produto['detalhes'] ?? 'Descrição não disponível'),
            'link'       => $productLink,
            'image_link' => $imageLink,
            'availability' => ($produto['qtd_estoque'] ?? 0) > 0 ? 'in stock' : 'out of stock',
            'category'   => (string)$googleCategoryId,
            'price'      => number_format((float)($produto['preco'] ?? 0), 2, '.', ''),
            'shipping_price' => number_format((float)($produto['frete'] ?? 10.00), 2, '.', ''),
            'weight'     => (string)round((float)($produto['peso'] ?? 0) * 1000, 2),
        ];
    }
}