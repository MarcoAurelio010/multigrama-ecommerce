<?php

namespace App\Services;

use Exception;
use App\Helpers\ExternalRequests;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class FreteService
{
    const BASE_URL          = 'https://melhorenvio.com.br/';
    const SANDBOX_BASE_URL  = 'https://sandbox.melhorenvio.com.br/';

    private function getBaseUrl()
    {
        return 'https://sandbox.melhorenvio.com.br/';
        /* config('melhorenvio.sandbox') ?
            self::SANDBOX_BASE_URL :
            self::BASE_URL; */
    }

    private function authenticate()
    {
        return 'Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiI5NTYiLCJqdGkiOiJhMWI3MzBkZjJhNGE4NWRhMjczMjIxYjM3ZDE4MDdmNDlhZmE1NTg1OWU2ODEyY2YzNjc2Mzc2ODcxMDMyNmJjMTZmNzAzNDgyNzZiNzE2NSIsImlhdCI6MTcyNTE1MTU2Ny42MTQyMDQsIm5iZiI6MTcyNTE1MTU2Ny42MTQyMDcsImV4cCI6MTc1NjY4NzU2Ny42MDA0Niwic3ViIjoiOWNkYTdlMTAtZTFmYS00ZjVlLWEyOGItMjliZmIxMDAxOTJhIiwic2NvcGVzIjpbImNhcnQtcmVhZCIsImNhcnQtd3JpdGUiLCJjb21wYW5pZXMtcmVhZCIsImNvbXBhbmllcy13cml0ZSIsImNvdXBvbnMtcmVhZCIsImNvdXBvbnMtd3JpdGUiLCJub3RpZmljYXRpb25zLXJlYWQiLCJvcmRlcnMtcmVhZCIsInByb2R1Y3RzLXJlYWQiLCJwcm9kdWN0cy1kZXN0cm95IiwicHJvZHVjdHMtd3JpdGUiLCJwdXJjaGFzZXMtcmVhZCIsInNoaXBwaW5nLWNhbGN1bGF0ZSIsInNoaXBwaW5nLWNhbmNlbCIsInNoaXBwaW5nLWNoZWNrb3V0Iiwic2hpcHBpbmctY29tcGFuaWVzIiwic2hpcHBpbmctZ2VuZXJhdGUiLCJzaGlwcGluZy1wcmV2aWV3Iiwic2hpcHBpbmctcHJpbnQiLCJzaGlwcGluZy1zaGFyZSIsInNoaXBwaW5nLXRyYWNraW5nIiwiZWNvbW1lcmNlLXNoaXBwaW5nIiwidHJhbnNhY3Rpb25zLXJlYWQiLCJ1c2Vycy1yZWFkIiwidXNlcnMtd3JpdGUiLCJ3ZWJob29rcy1yZWFkIiwid2ViaG9va3Mtd3JpdGUiLCJ3ZWJob29rcy1kZWxldGUiLCJ0ZGVhbGVyLXdlYmhvb2siXX0.lZ4v8BAiMGHqnidgjq8Ctx-svcWhIjClcbs8nN1rk6vNcTQa68iYmvqzJnXzkPeYJZZ2Jk4-PbITfz28Kz3vkIaoy1qRjjKyWxkdNivR414qgen9Jy23fM5pabh07Rsqhh8mEQxEVJamrpaqUq_90IO5T6nYr5JsZxeJuqgolRZ4GCpXnLO8xhxkKtYiw2QKx6CCcoSEOSz4j65X6mL3fkYtUy3hsLZoM_0F7Su2ofEUAH6NfFAdj3u5r9vVL9Lmjxfdtsm90eb2lW7g0HdzYDZZRQRRRL3jgyDqNRCzMzp20nZJeeE4fZIzWzCTxj-4xZ0iVVjBL5LOwgwDxnJZhC9wgMmdH_a0fCUxTTzF-cV2gDwGV4XMEOlkk-yauoy_C54kGqPTChplmHoJqrgy6ktAAmonZFfjoNpMkHXcHM3QGYbkJAt3T1yCSI9yy3p4KzIwUDtoq-OQdMKGtK1gN7N6WiEunQ3yD3Erdsekjpnm3nZV_SQJO_t5_pVjL4Ajw9awbtsVpvgGVlgkQNE7-yvcVEUNa5F81nPIlmEicOvJMUWXJJNrCjsQJE1bjkmSwBrBfVoKC7WMik4hloWaJock6kQoiEqO0oPaXO1JnSGuhy-IcbrzJ6FD0pW8pPbhwNUhOsKRC2_9xQ8pN5UueyaUsAsSgErTGDO7KhZ9pGs';
        // return 'Bearer ' . config('melhorenvio.token');
        /*   $body = json_encode([
            'grant_type' => 'authorization_code',
            'client_id' => config('melhorenvio.client_id'),
            'client_secret' => config('melhorenvio.client_secret'),
            'redirect_uri' => config('melhorenvio.redirect_uri'),
            'code' => config('melhorenvio.code'),
        ]);

        $response = ExternalRequests::makeRequest([
            'url' => $this->getBaseUrl() . '/oauth/token',
            'method' => 'POST',
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
            'body' => $body,
        ]);

        // {
        //     "token_type": "Bearer",
        //     "expires_in": 2592000,
        //     "access_token": "eyJ0eXAiOiJKV...9FNA",
        //     "refresh_token": "def502004257...b5ff"
        // }
        return $response['token_type'] . ' ' . $response['access_token']; */
    }

    /**
     * Calculate value and deadline for products.
     * @param array $data
     * @return array|bool $response
     * @throws $messageError
     */
    public function calculateShipping($zip, $products)
    {
        /* param $data:
        $data = [
            'zip' => '00000-000',
            'products' => [
                [
                    'id' => 'x',
                    'width' => 11,
                    'height' => 17,
                    'length' => 11,
                    'weight' => 0.3,
                    'insurance_value' => 10.1,
                    'quantity' => 1
                ]
            ]
        ];
        */

        $token = $this->authenticate();
        $body = [
            "from" => [
                "postal_code" => config('app.zip_origin'),
            ],
            "to" => [
                "postal_code" => $zip,
            ],
            "products" => $products,
            "options" => [
                "receipt" => false,
                "own_hand" => false,
            ],
        ];

        $response = ExternalRequests::makeRequest([
            'url' => $this->getBaseUrl() . 'api/v2/me/shipment/calculate',
            'method' => 'POST',
            'headers' => [
                'Authorization' => $token,
                'Content-Type' => 'application/json',
            ],
            'body' => $body,
        ]);

        /*
        [
        {
            "id": 1,
            "name": "PAC",
            "price": "37.79",
            "custom_price": "37.79",
            "discount": "2.09",
            "currency": "R$",
            "delivery_time": 9,
            "delivery_range": {
            "min": 8,
            "max": 9
            },
            "custom_delivery_time": 9,
            "custom_delivery_range": {
            "min": 8,
            "max": 9
            },
            "packages": [
            {
                "price": "37.79",
                "discount": "2.09",
                "format": "box",
                "dimensions": {
                "height": 2,
                "width": 11,
                "length": 16
                },
                "weight": "0.10",
                "insurance_value": "50.00",
                "products": [
                {
                    "id": "pequeno",
                    "quantity": 1
                }
                ]
            }
            ],
            "additional_services": {
            "receipt": true,
            "own_hand": true,
            "collect": false
            },
            "company": {
            "id": 1,
            "name": "Correios",
            "picture": "https://sandbox.melhorenvio.com.br/images/shipping-companies/correios.png"
            }
        },
        ]
 */
        //  [company] => ['service' => [['value' => 0, 'deadline' => 0]]]
        $data = [];
        foreach ($response['data'] as $item) {
            $company = $item['company']['name'] ?? '';
            $service = $item['name'] ?? '';
            $value = $item['price'] ?? 0;
            $error = $item['error'] ?? null;
            $deadline = $item['delivery_time'] ?? 0;

            $data[$company] = [
                'id' => $item['id'],
                'company' => $company,
                'service' => $service,
                'value' => $value,
                'deadline' => $deadline,
                'error' => $error,
            ];
        }
        return $data;
    }

    /**
     * Check if code error and return message error.
     * @param int|string $code
     * @return string $messageError
     */
    public function checkCodeError($code)
    {
        switch ($code) {
            case 0:
                return 'Processamento com sucesso';
            case -1:
                return 'Código de serviço inválido';
            case -2:
                return 'CEP de origem inválido';
            case -3:
                return 'CEP de destino inválido';
            case -4:
                return 'Peso excedido';
            case -5:
                return 'O Valor Declarado não deve exceder R$ 10.000,00';
            case -6:
                return 'Serviço indisponível para o trecho informado';
            case -7:
                return 'O Valor Declarado é obrigatório para este serviço';
            case -8:
                return 'Este serviço não aceita Mão Própria';
            case -9:
                return 'Este serviço não aceita Aviso de Recebimento';
            case -10:
                return 'Precificação indisponível para o trecho informado';
            case -11:
                return 'Para definição do preço deverão ser informados, também, o comprimento, a largura e altura do objeto em centímetros (cm).';
            case -12:
                return 'Comprimento inválido.';
            case -13:
                return 'Largura inválida.';
            case -14:
                return 'Altura inválida.';
            case -15:
                return 'O comprimento não pode ser maior que 105 cm.';
            case -16:
                return 'A largura não pode ser maior que 105 cm.';
            case -17:
                return 'A altura não pode ser maior que 105 cm.';
            case -18:
                return 'A altura não pode ser inferior a 2 cm.';
            case -20:
                return 'A largura não pode ser inferior a 11 cm.';
            case -22:
                return 'O comprimento não pode ser inferior a 16 cm.';
            case -23:
                return 'A soma resultante do comprimento + largura + altura não deve superar a 200 cm.';
            case -24:
                return 'Comprimento inválido.';
            case -25:
                return 'Diâmetro inválido';
            case -26:
                return 'Informe o comprimento.';
            case -27:
                return 'Informe o diâmetro.';
            case -28:
                return 'O comprimento não pode ser maior que 105 cm.';
            case -29:
                return 'O diâmetro não pode ser maior que 91 cm.';
            case -30:
                return 'O comprimento não pode ser inferior a 18 cm.';
            case -31:
                return 'O diâmetro não pode ser inferior a 5 cm.';
            case -32:
                return 'A soma resultante do comprimento + o dobro do diâmetro não deve superar a 200 cm.';
            case -33:
                return 'Sistema temporariamente fora do ar. Favor tentar mais tarde.';
            case -34:
                return 'Código Administrativo ou Senha inválidos.';
            case -35:
                return 'Senha incorreta.';
            case -36:
                return 'Cliente não possui contrato vigente com os Correios.';
            case -37:
                return 'Cliente não possui serviço ativo em seu contrato.';
            case -38:
                return 'Serviço indisponível para este código administrativo.';
            case -39:
                return 'Peso excedido para o formato envelope.';
            case -40:
                return 'Para definicao do preco deverao ser informados, tambem, o comprimento e a largura e altura do objeto em centimetros (cm).';
            case -41:
                return 'O comprimento nao pode ser maior que 60 cm.';
            case -42:
                return 'O comprimento nao pode ser inferior a 16 cm.';
            case -43:
                return 'A soma resultante do comprimento + largura nao deve superar a 120 cm.';
            case -44:
                return 'A largura nao pode ser inferior a 11 cm.';
            case -45:
                return 'A largura nao pode ser maior que 60 cm.';
            case -888:
                return  'Erro ao calcular a tarifa.';
            case 006:
                return 'Localidade de origem não abrange o serviço informado.';
            case 007:
                return 'Localidade de destino não abrange o serviço informado.';
            case '008':
                return 'Serviço indisponível para o trecho informado.';
            case '009':
                return 'CEP inicial pertencente a Área de Risco.';
            case 010:
                return 'CEP de destino está temporariamente sem entrega domiciliar. A entrega será efetuada na agência indicada no Aviso de Chegada que será entregue no endereço do destinatário.';
            case 011:
                return 'CEP de destino está sujeito a condições especiais de entrega pela ECT e será realizada com o acréscimo de até 7 (sete) dias úteis ao prazo regular.';
            case 7:
                return 'Serviço indisponível, tente mais tarde.';
            case 99:
                return 'Outros erros diversos do .Net.';
            default:
                return 'Não foi possivel calcular o frete para este CEP.';
        }
    }
}
