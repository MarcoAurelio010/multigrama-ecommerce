<?php

namespace App\Services;

use Google_Client;
use Google_Service_ShoppingContent;
use Google_Service_ShoppingContent_Product;
use Google_Service_ShoppingContent_Price;
use Google_Service_ShoppingContent_ProductShipping;
use Google_Service_ShoppingContent_ProductShippingWeight;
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

        // TODO deixar só no .env
        $jsonPath = 'C:/apps/multigrama/storage/app/google-shopping-credentials.json';
        $this->client->setAuthConfig($jsonPath);
        $this->client->addScope(Google_Service_ShoppingContent::CONTENT);

        $this->client->setHttpClient(new \GuzzleHttp\Client([
            'verify' => false, 
        ]));

        $this->service = new Google_Service_ShoppingContent($this->client);
        // TODO deixar só no .env
        $this->merchantId = '5593817020'; 
    }

    public function createProduct(array $productData)
    {
        try {
            $googleProduct = $this->mapToGoogleProduct($productData);

            $response = $this->service->products->insert($this->merchantId, $googleProduct);
            error_log('Produto criado com sucesso: ' . json_encode($response));
            return $response;
        } catch (Exception $e) {
            error_log('Erro ao criar produto: ' . $e->getMessage());
            error_log('Detalhes do erro: ' . $e->getTraceAsString());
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
    
        $shippingPrice = new Google_Service_ShoppingContent_Price();
        $shippingPrice->setValue($product['shipping_price']);
        $shippingPrice->setCurrency('BRL');
    
        $shipping = new Google_Service_ShoppingContent_ProductShipping();
        $shipping->setPrice($shippingPrice);
        $shipping->setCountry('BR');
        $shipping->setService('Standard shipping');
        $googleProduct->setShipping([$shipping]);
    
        $shippingWeight = new Google_Service_ShoppingContent_ProductShippingWeight();
        $shippingWeight->setValue($product['weight']);
        $shippingWeight->setUnit('grams');
        $googleProduct->setShippingWeight($shippingWeight);
    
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

                echo "Produto enviado com sucesso: {$response->getId()}\n";
            } catch (Exception $e) {
                echo "Erro ao enviar produto {$produto->nome}: {$e->getMessage()}\n";
            }
        }
    }

    public function prepareProductData(Produtos $produto): array
    {
        return [
            'sku' => $produto->sku,
            'title' => $produto->nome,
            'description' => $produto->detalhes ?? 'Descrição não disponível',
            'link' => 'https://www.seusite.com/produto/' . $produto->id,
            'image_link' => 'https://www.seusite.com/' . Produtos::DIR_UPLOADS_IMAGES . '/' . ($produto->imagens->first()->source ?? 'default.jpg'),
            'availability' => $produto->qtd_estoque > 0 ? 'in stock' : 'out of stock',
            'category' => $produto->categorias->first()->nome ?? 'Outros',
            'price' => number_format($produto->preco, 2, '.', ''),
            'shipping_price' => number_format($produto->frete ?? 10.00, 2, '.', ''),
            'weight' => $produto->peso * 1000,
        ];
    }

    public function enviarProdutoParaGoogleShopping($produto)
    {
        $body = $this->prepareProductData($produto);

        $response = ExternalRequests::makeRequest([
            'url' => $this->getBaseUrl() . 'products',
            'body' => json_encode($body),
            'headers' => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->getToken(),
            ],
            'method' => 'POST',
        ]);

        $data = $response['data'];
        $http_code = $response['http_code'];

        if ($http_code >= 200 && $http_code < 300) {
            return $data;
        }

        if ($http_code >= 400 && $http_code < 500) {
            $errorMessage = $data['error_messages'][0]['error'] ?? 'Erro desconhecido';
            Log::error('Erro ao enviar produto para o Google Shopping: ' . $errorMessage);
            throw new Exception('Erro ao processar envio do produto: ' . $errorMessage);
        } else {
            Log::error('Erro ao enviar produto para o Google Shopping: ' . json_encode($data));
            throw new Exception('Erro ao processar envio do produto. Tente novamente mais tarde.');
        }
    }
}