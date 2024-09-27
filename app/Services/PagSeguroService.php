<?php

namespace App\Services;

use App\Helpers\ExternalRequests;
use App\Models\Pagamentos;
use App\Models\Pedidos;
use Carbon\Carbon;
use DateTimeZone;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PagSeguroService
{
    const BASE_URL          = 'https://api.pagseguro.com/';
    const SANDBOX_BASE_URL  = 'https://sandbox.api.pagseguro.com/';

    #Payment methods
    const CREDIT_CARD = 'CREDIT_CARD';
    const BOLETO = 'BOLETO';

    # PAYMENT STATUS
    const STATUS_AUTHORIZED = 'AUTHORIZED'; // indica que a cobrança está pré-autorizada.
    const STATUS_PAID = 'PAID'; // indica que a cobrança está paga (capturada).
    const STATUS_IN_ANALYSIS = 'IN_ANALYSIS'; // indica que o comprador optou por pagar com um Cartão de Crédito e o PagBank está analisando o risco da transação.
    const STATUS_DECLINED = 'DECLINED'; // Indica que a cobrança foi negada pelo PagBank ou Emissor.
    const STATUS_CANCELED = 'CANCELED'; //  indica que a cobrança foi cancelada.
    const STATUS_WAITING = 'WAITING'; // Indica que a cobrança está aguardando pagamento.

    /** @var PedidoService */
    public $orderService;

    /** @var PagamentoService */
    public $paymentService;

    /** @var ProdutoPedidoService */
    public $productOrderService;

    /** @var ProdutoCombinadoService */
    public $productCombinedService;

    public function __construct(PagamentoService $paymentService, PedidoService $orderService, ProdutoPedidoService $productOrderService, ProdutoCombinadoService $productCombinedService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
        $this->productOrderService = $productOrderService;
        $this->productCombinedService = $productCombinedService;
    }

    private function getToken()
    {
        return config('pagseguro.token');
    }

    private function getBaseUrl()
    {
        if (config('pagseguro.sandbox')) {
            return self::SANDBOX_BASE_URL;
        }
        return self::BASE_URL;
    }

    public function checkPaymentHasError($status)
    {
        return $status !== "20000";
    }


    public function getSessionToken()
    {
        return config('pagseguro.token');
    }

    private function criarPaymentMethodBody($data)
    {
        switch ($data['method']) {
            case Pagamentos::METHOD_CREDIT_CARD:
                /*
            {
                type: 'CREDIT_CARD',
                installments: int, //Quantidade de parcelas
                //Transacao apenas pré-autorizada ou cobrada imediatamente:
                // false para pré-autorização
                // true para cobrança imediata
                capture: boolean (true ?),
                soft_descriptor: string, //Descrição que aparecerá na fatura do cartão
                card: {
                    id?: string, // Identificador PagBank do Cartão de Crédito salvo (Cartão Tokenizado pelo PagBank).
                    encrypted?: string, // Criptograma do cartão criptografado.
                    network_token ?: string //Número do token de bandeira
                    number?: string, // Número do cartão de crédito.
                    exp_month: int //Mês de expiração do cartão de crédito.
                    exp_year: int //Ano de expiração do cartão de crédito.
                    security_code ?: string //Código de segurança do cartão de crédito.
                    store ?: boolean //Indica se o cartão deve ser salvo np pagseguro para futuras transações.
                    holder?: {
                        name?: string //Nome do titular do cartão de crédito.
                        tax_id?: string //CPF do titular do cartão de crédito.
                    }
                    },
                }
            */
                return [
                    'type' => $this::CREDIT_CARD,
                    'installments' => $data['parcelas'],
                    'capture' => true, //Cobrança imediata
                    'soft_descriptor' => config('pagseguro.nome_estabelecimento'),
                    'card' => [
                        'encrypted' => $data['tokenCartao'],
                        'store' => false,
                        // 'number' => $data['numeroCartao'],
                        // 'security_code' => $data['codigoSeguranca'],
                        // 'exp_month' => $data['mesVencimento'],
                        // 'exp_year' => $data['anoVencimento'],
                        // 'holder' => [
                        //     'name' => $data['nomeCartao'],
                        //     // 'tax_id' => $data['cpf'],
                        // ],
                    ],
                ];
            case Pagamentos::METHOD_BANK_SLIP:
                /*
            // payment_method: Boleto
            {
                type: 'BOLETO',
                boleto: {
                    due_date: string //Data de vencimento do boleto no formato yyyy-MM-dd
                }
                holder: {
                    name: string,
                    tax_id: string // CPF ou CNPJ
                    email: string
                    address: {
                        street: string
                        number: string
                        locality: string //Bairro
                        city: string
                        region: string //Estado
                        region_code: string //Sigla do estado ISO-3166-2
                        country: string //País ISO-3166-1 alpha-3
                        postal_code: string //CEP
                    }
                }
            }
        */
                $dueDate = (new \DateTime())->modify('+' . trim(config('pagseguro.boleto_days_to_expire')) . ' day');
                return [
                    'type' => $this::BOLETO,
                    'boleto' => [
                        'due_date' => $dueDate->format('Y-m-d'),
                        'holder' => [
                            'name' => $data['nome'],
                            'tax_id' => $data['cpf'],
                            'email' => $data['email'],
                            'address' => [
                                'street' => $data['cobranca']['endereco'],
                                'number' => $data['cobranca']['numero'],
                                'locality' => $data['cobranca']['bairro'],
                                'city' => $data['cobranca']['cidade'],
                                'region' => $data['cobranca']['estado'],
                                'region_code' => $data['cobranca']['estado'],
                                'country' => 'BRA',
                                'postal_code' => $data['cobranca']['cep'],
                            ],
                        ],
                    ],
                ];
            default:
                return null;
        }
    }

    //TODO document this:
    private function criarBodyPedido($data)
    {
        // https://developer.pagbank.com.br/reference/criar-pedido

        $cpf = preg_replace('/[^0-9]/', '', $data['cpf']);
        $data['cpf'] = $cpf;

        $cleadedPhone = preg_replace('/[^0-9]/', '', $data['telefone']);
        $phoneAreaCode = substr($cleadedPhone, 0, 2);
        $phoneNumber = substr($cleadedPhone, 2);

        $customer = [
            'name' => $data['nome'],
            'email' => $data['email'],
            'tax_id' => $data['cpf'],
            'phones' => [
                [
                    'type' => 'MOBILE',
                    'country' => 55,
                    'area' => $phoneAreaCode,
                    'number' => $phoneNumber,
                ]
            ],
        ];

        $items = [];
        foreach ($data['itens'] as $item) {
            $items[] = [
                'name' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_amount' => number_format($item['amount'] * 100, 0, '.', ''),
            ];
        }
        if ($data['entrega']['valor']) {
            $items[] = [
                'name' => 'Frete ' . $data['entrega']['tipo'],
                'quantity' => 1,
                'unit_amount' => number_format($data['entrega']['valor'] * 100, 0, '.', ''),
            ];
        }

        $defaultAmountSemParcelas = [
                'value' => number_format($data['amount'] * 100, 0, '.', ''),
                'currency' => 'BRL',
        ];

        $charges = [
            'amount' => $data['creditCardAmountObject'] ?? $defaultAmountSemParcelas,
            'payment_method' => $this->criarPaymentMethodBody($data),
        ];

        $body = [
            // 'reference_id' => $data['reference_id'],
            'customer' => $customer,
            'items' => $items,
            'charges' => [$charges],
        ];

        if (!is_null($data['entrega'])) {
            $shipping = [
                'address' => [
                    'street' => $data['entrega']['endereco'],
                    'number' => $data['entrega']['numero'],
                    'locality' => $data['entrega']['bairro'],
                    'city' => $data['entrega']['cidade'],
                    'region_code' => $data['entrega']['estado'],
                    'country' => 'BRA',
                    'postal_code' => $data['entrega']['cep'],
                ]
            ];
            if ($data['entrega']['complemento']) {
                $shipping['address']['complement'] = $data['entrega']['complemento'];
            }
        }

        return $body;
    }


    /**
     *
     * Envia o pagamento para o pagseguro.
     *
     * @param $data     Array contendo:
     *                      tokenCartao     Token obtido via js
     *                      amount          Valor do pagamento
     *                      nomeCartao      Nome do dono do cartão
     *                      cpf             Cpf do pagador
     *                      birthday        Data de aniversário
     *                      telefone        Telefone
     *                      hashCartao      Sender hash obtido via js
     *                      email           Ex: c46650995161217559768@sandbox.pagseguro.com.br
     *
     */
    public function pagamentoSimples($data)
    {
        $body = $this->criarBodyPedido($data);

        // throw new Exception('Pagamento simples não implementado');

        $response = ExternalRequests::makeRequest([
            'url' => $this->getBaseUrl() . 'orders',
            'body' => $body,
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
            $errorMessage = $data['error_messages'][0]['error'];
            Log::error('Erro ao criar pedido na pagseguro, erro: ' . $errorMessage);
            throw new Exception('Erro ao processar pagamento. Cheque seus dados: ' . $errorMessage);
        } else {
            Log::error('Erro ao criar pedido na pagseguro, erro: ' . $data);
            throw new Exception('Erro ao processar pagamento. Tente novamente mais tarde.');
        }
    }

    public function cancelarPedido($idPedido)
    {
        $queryBuilder = $this->productOrderService->with('produto_combinado', true);
        $productOrder = $this->productOrderService->where('id_pedido', '=', $idPedido, false, $queryBuilder);
        $service = $this->productCombinedService;
        $productOrder->map(function ($item, $key) use ($service) {
            $quantity = $item->quantidade + $item->produto_combinado->qtd_estoque;
            $data = ['qtd_estoque' => $quantity];
            $productCombined = $item->produto_combinado;
            $service->update($productCombined, $data);
        });
        $data = ['status' => Pedidos::STATUS_CANCELED];
        $this->orderService->update($idPedido, $data);
    }

    public function setPedidoStatusPago($orderId, $lastEvent)
    {
        $order = $this->orderService->find($orderId);
        if (filled($order->pago_em) && $order->status === Pedidos::STATUS_PAID_ORDER) {
            return;
        }
        $data = ['pago_em' => $lastEvent, 'status' => Pedidos::STATUS_PAID_ORDER];
        $order = $this->orderService->update($orderId, $data);
    }

    public function parsePagseguroToLocalStatus($paymentStatus)
    {
        /*
            Como a API do pagseguro alterou, os status tbm mudaram
            Essa funçao é para mapear os status do pagseguro para os status do model Pagamentos.php
        */

        switch ($paymentStatus) {
            case $this::STATUS_AUTHORIZED:
                return Pagamentos::RETENÇÃO_TEMPORARIA;
            case $this::STATUS_PAID:
                return Pagamentos::PAGO;
            case $this::STATUS_IN_ANALYSIS:
                return Pagamentos::EM_ANALISE;
            case $this::STATUS_DECLINED:
                return Pagamentos::NEGADO;
            case $this::STATUS_CANCELED:
                return Pagamentos::CANCELADA;
            case $this::STATUS_WAITING:
                return Pagamentos::AGUARDANDO_PAGAMENTO;
        }
    }

    private function updatePaymentStatus($idPagamento, $status, $lastEvent)
    {
        $data = [
            'data_ultimo_evento' => $lastEvent,
            'status' => $status,
        ];
        $this->paymentService->update($idPagamento, $data);
    }

    private function fetchChargeInfo($chargeId)
    {
        $url = $this->getBaseUrl() . 'charges/' . $chargeId;
        $response = ExternalRequests::makeRequest([
            'url' => $url,
            'headers' => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->getToken(),
                // 'Accept: application/json',
            ],
            'method' => 'GET',
            'options' => [
                CURLOPT_SSL_VERIFYPEER => false,
            ],
        ]);
        $data = $response['data'];
        $http_code = $response['http_code'];

        if ($http_code >= 200 && $http_code < 300) {
            return $data;
        } else {
            Log::error('Erro JOB consultar cobrança pagseguro: ' . $url);
            var_dump($response);
            throw new Exception('Erro ao consultar cobrança na pagseguro. Resposta: ' . $url);
        }
    }

    public function handleChargeStatusUpdate($charge, $pagamento)
    {
        $paymentStatus = $charge['status'];
        $paymentStatusNumber = $this->parsePagseguroToLocalStatus($paymentStatus);
        $lastEvent = $charge['paid_at'] ?? Carbon::now(new DateTimeZone('America/Sao_Paulo'));

        print('Pagamento ' . $pagamento->id . ' status: ' . $paymentStatus . ' - ' . $paymentStatusNumber . "<br>");
        if ($paymentStatusNumber !== $pagamento->status) {
            echo 'Atualizando status do pagamento ' . $pagamento->id . ' para ' . $paymentStatusNumber . PHP_EOL;
            $this->updatePaymentStatus($pagamento->id, $paymentStatusNumber, $lastEvent);

            print_r('boool' . in_array($paymentStatusNumber, Pagamentos::STATUS_CANCELED) . "<br>" . in_array($paymentStatusNumber, Pagamentos::STATUS_PAID));
            print($paymentStatus . "<br>");
            if (in_array($paymentStatusNumber, Pagamentos::STATUS_CANCELED)) {
                echo 'Cancelando pedido ' . $pagamento->id_pedido . 'de ' . $pagamento->status . ' para cancelado' . PHP_EOL;
                $this->cancelarPedido($pagamento->id_pedido);
            } else if (in_array($paymentStatusNumber, Pagamentos::STATUS_PAID)) {
                echo 'Atualizando status do pedido ' . $pagamento->id_pedido . 'de ' . $pagamento->status . ' para pago' . PHP_EOL;
                $this->setPedidoStatusPago($pagamento->id_pedido, $lastEvent);
            }
        }
    }

    public function updatePaymentJob($lastHours)
    {
        $initialDate = Carbon::now()->subHours($lastHours)->isoFormat('YYYY-MM-DDTHH:mm');
        $finalDate = Carbon::now()->isoFormat('YYYY-MM-DDTHH:mm');

        $pagamentos = $this->paymentService->createdBetween($initialDate, $finalDate);
        echo "datas " . $initialDate . ' - ' . $finalDate . PHP_EOL;
        print('qtty pagamentos ' . count($pagamentos->toArray()) . PHP_EOL);

        foreach ($pagamentos as $pagamento) {
            try {
                DB::beginTransaction();

                $charge = $this->fetchChargeInfo($pagamento->id_transacao);
                $this->handleChargeStatusUpdate($charge, $pagamento);

                DB::commit();
                sleep(1);
            } catch (\Throwable $th) {
                DB::rollBack();
            }
        }
    }

    public function getParcelas($numero_cartao, $value)
    {
        $params = [
            "payment_methods" => $this::CREDIT_CARD,
            "value" => number_format($value * 100, 0, '.', ''),
            "max_installments" => config('pagseguro.max_installments_allowed'),
            "max_installments_no_interest" => config('pagseguro.max_installments_without_tax'),
            "credit_card_bin" => substr($numero_cartao, 0, 6),
        ];

        $response = ExternalRequests::makeRequest([
            'url' => $this->getBaseUrl() . 'charges/fees/calculate?' . http_build_query($params),
            'headers' => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->getToken(),
            ],
            'method' => 'GET',
        ]);
        $data = $response['data'];

        /* "payment_methods": {
		"credit_card": {
			"mastercard": {
				"installment_plans": [
					{
						"installments": 1,
						"installment_value": 60000,
						"interest_free": true,
						"amount": {
							"value": 60000,
							"currency": "BRL"
						}
					},
                    ...
                    {
						"installments": 5,
						"installment_value": 12631,
						"interest_free": false,
						"amount": {
							"value": 63156,
							"fees": {
								"buyer": {
									"interest": {
										"total": 3156,
										"installments": 2
									}
								}
							},
							"currency": "BRL"
						}
					},
                ] */
        $parcelaPorBandeira = $data['payment_methods']['credit_card'];
        $parcelasResponse = [];

        foreach ($parcelaPorBandeira as $bandeira => $value) {
            $parcelas = $value['installment_plans'];
            foreach ($parcelas as $parcela) {
                $parcelasResponse[] = [
                    'quantity' => $parcela['installments'],
                    'installmentAmount' => $parcela['installment_value'] / 100,
                    'interestFree' => $parcela['interest_free'],
                    'amountObject' => $parcela['amount']
                ];
            }
        }

        return $parcelasResponse;
    }
}
