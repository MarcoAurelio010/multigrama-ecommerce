<?php

namespace App\Services;

use App\Helpers\ExternalRequests;
use App\Models\Pagamentos;
use App\Models\Pedidos;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Exception;
use Illuminate\Support\Facades\Log;

class PagSeguroService
{
    const BASE_URL          = 'https://api.pagseguro.com/';
    const SANDBOX_BASE_URL  = 'https://sandbox.api.pagseguro.com/';

    #Payment methods
    const CREDIT_CARD = 'CREDIT_CARD';
    const BOLETO = 'BOLETO';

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

    private function makeRequestTest($params)
    {
        $url = $this->getBaseUrl() . $params['url'];
        $fields = $params['fields'];
        $headers = $params['headers'];
        $method = $params['method'];
        $options = $params['options'] ?? [];

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        if($method === 'POST') {
            curl_setopt($curl, CURLOPT_POST, true);
        }else{
            curl_setopt($curl, CURLOPT_POST, false);
        }

        if(isset($fields)) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $fields);
        }

        //Debug
        curl_setopt($curl, CURLOPT_VERBOSE, true);

        $streamVerboseHandle = fopen('php://temp', 'w+');
        curl_setopt($curl, CURLOPT_STDERR, $streamVerboseHandle);

        // Adiciona as opções passadas
        // Sobrescreve as opções padrão se houver conflito
        if($options) {
            foreach ($options as $option => $value) {
                curl_setopt($curl, $option, $value);
            }
        }

        $retorno = curl_exec($curl);


        /*
            Se estiver no modo sandbox e o código de resposta for 503, tenta novamente até status 200.
            O sandbox da pagseguro é instável e retorna 503 com frequência.
        */

        $tentativas = 10;
        while (
            config('pagseguro.sandbox') &&
            curl_getinfo($curl, CURLINFO_HTTP_CODE) === 503 &&
            $tentativas < 10
        ) {
            usleep(0,5 * pow(10,6)); // Espera meio segundo
            $retorno = curl_exec($curl);
            $tentativas++;
        }

        $numero_erro = curl_errno($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        //Debug part 2
        if ($retorno === FALSE) {
            printf("cUrl error (#%d): %s<br>\n",
                curl_errno($curl),
                htmlspecialchars(curl_error($curl)));
        }

        rewind($streamVerboseHandle);
        $verboseLog = stream_get_contents($streamVerboseHandle);

        echo "cUrl verbose information:\n","<pre>", htmlspecialchars($verboseLog), "</pre>\n";

        curl_close($curl);

        echo $retorno;
        return [
            'retorno' => $retorno,
            'numero_erro' => $numero_erro,
            'http_code' => $http_code,
        ];
    }

    public function getSessionToken()
    {
        return config('pagseguro.token');
     /*    $time = session()->get(self::SESSION_TIME, 0);
        if (session()->has(self::SESSION_ID) && time() < $time) {
            return session()->get(self::SESSION_ID);
        }
        $email = $this->getEmail();
        $token = $this->getToken();

        $request = $this->makeRequestTest([
            'url' => 'sessions',
            'fields' => "email=" . $email . "&token=" . $token,
            'headers' => [
                'Content-Type: application/x-www-form-urlencoded',
            ],
            'method' => 'POST',
        ]);
        $numero_erro = $request['numero_erro'];
        $retorno = $request['retorno'];

        if ($numero_erro !== 0 || $retorno === 'erro') {
            Log::error("Erro ao buscar o session id com a pagseguro, erro: $retorno ERRO CURL: " . $numero_erro);
            throw new Exception('Erro ao buscar o session id com a pagseguro');
            return 'erro';
        }

        if (
            filled($retorno) &&
            $retorno != 'Unauthorized'
        ) {
            $data = $this->xml_to_array($retorno);
            if (isset($data['id'])) {
                session()->put(self::SESSION_ID, $data['id']);
                session()->put(self::SESSION_TIME, time() + 60 * 30);
                return $data['id'];
            }
        }
        Log::error("Erro ao buscar o session id com a pagseguro, erro: $retorno");

        return 'erro'; */
    }

    /*
    // TODO delete this:
    public function xml_to_array($xmlContent, $out = array())
    {
        if (substr($xmlContent, 0, 1) == '{') {
            return json_decode($xmlContent, true);
        }
        $xmlObject = is_object($xmlContent) ? $xmlContent : simplexml_load_string($xmlContent);
        foreach ((array) $xmlObject as $index => $node)
            $out[$index] = (is_object($node) || is_array($node)) ? $this->xml_to_array($node) : $node;
        return $out;
    } */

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
                    number?: string, // Número do cartão de crédito.
                    network_token ?: string //Número do token de bandeira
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
                return [
                    'type' => $this::BOLETO,
                    'boleto' => [
                        'due_date' => (new DateTime('tomorrow'))->format('Y-m-d'),
                    ],
                    'holder' => [
                        'name' => $data['nome'],
                        'tax_id' => $data['cpf'],
                        'email' => $data['email'],
                        'address' => [
                            'street' => $data['cobranca']['endereco'],
                            'number' => $data['cobranca']['numero'],
                            'locality' => $data['cobranca']['bairro'],
                            'city' => $data['cidade'],
                            'region' => $data['cobranca']['estado'],
                            'region_code' => $data['cobranca']['estado'], //TODO fix this code
                            'country' => 'BRA', //TODO fix this code
                            'postal_code' => $data['cobranca']['cep'],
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

        $charges = [
            'amount' => [
                'value' => number_format($data['amount'] * 100, 0, '.', ''),
                'currency' => 'BRL',
            ],
            'payment_method' => $this->criarPaymentMethodBody($data),
        ];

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

        $body = [
            // 'reference_id' => $data['reference_id'],
            'customer' => $customer,
            'items' => $items,
            'charges' => [$charges],
            'shipping' => $shipping,
        ];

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
            Log::error('Erro ao criar pedido na pagseguro, erro: ' . $data);
            var_dump($response);
            throw new Exception('Erro ao processar pagamento. Cheque seus dados.');
        } else {
            var_dump($response);
            Log::error('Erro ao criar pedido na pagseguro, erro: ' . $data);
            throw new Exception('Erro ao processar pagamento. Tente novamente mais tarde.');
        }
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
    /* public function pagamentoSimplesAntigo($data)
    {
        $data['cpf'] =      preg_replace('/[^0-9]/', '', $data['cpf']);
        $data['telefone'] = preg_replace('/[^0-9]/', '', $data['telefone']);

        $areaCode = substr($data['telefone'], 0, 2);
        $phone = substr($data['telefone'], 2);

        $DadosArray['paymentMode'] = 'default';
        $DadosArray['paymentMethod'] = $data['method']; //creditCard, boleto ou eft(debito online)

        if ($DadosArray['paymentMethod'] == "creditCard") {
            $DadosArray['creditCardToken'] = $data['tokenCartao'];
            //parcelamento verificar integrações
            if (filled($data['parcelas']) && filled($data['amountInstallments'])) {
                $DadosArray['installmentQuantity'] = $data['parcelas'];
                $DadosArray['installmentValue'] = number_format($data['amountInstallments'], 2, '.', '');
                // Necessário se usar o valor max installment no interest ao consultar as parcelas
                if (isset($data['qtdsemjuros'])) {
                    $DadosArray['noInterestInstallmentQuantity'] = $data['qtdsemjuros'];
                }
            } else {
                $DadosArray['installmentValue'] = $data['amount'];
            }
            $DadosArray['creditCardHolderName'] = $data['nomeCartao'];
            $DadosArray['creditCardHolderCPF'] = $data['cpf'];
            $DadosArray['creditCardHolderBirthDate'] = $data['birthday'];
            $DadosArray['creditCardHolderAreaCode'] = $areaCode;
            $DadosArray['creditCardHolderPhone'] = $phone;
            //endereco de cobranca
            $DadosArray['billingAddressStreet'] =  $data['cobranca']['endereco'];
            $DadosArray['billingAddressNumber'] = $data['cobranca']['numero'];
            $DadosArray['billingAddressComplement'] = $data['cobranca']['complemento'];
            $DadosArray['billingAddressDistrict'] = $data['cobranca']['bairro'];
            $DadosArray['billingAddressPostalCode'] = $data['cobranca']['cep'];
            $DadosArray['billingAddressCity'] = $data['cobranca']['cidade'];
            $DadosArray['billingAddressState'] = $data['cobranca']['estado'];
            $DadosArray['billingAddressCountry'] = $data['cobranca']['pais'];
        } elseif ($DadosArray['paymentMethod'] === "eft") {
            $DadosArray['bankName'] = $data['bank'];
        }

        $DadosArray['receiverEmail'] = $this->getEmail();
        $DadosArray['currency'] = "BRL";

        $index = 1;
        foreach ($data['itens'] as $item) {
            $DadosArray["itemId" . $index] = $item['id'];
            $DadosArray["itemDescription" . $index] = $item['description'];
            $DadosArray["itemAmount" . $index] = number_format($item['amount'], 2);
            $DadosArray["itemQuantity" . $index] = $item['quantity'];
            $index++;
        }

        $DadosArray['notificationURL'] = route('pagseguro.notificacao');
        $DadosArray['reference'] = $data['id_pagamento'];

        $DadosArray['senderHash'] = $data['hashCartao'];
        $DadosArray['senderName'] = $data['nome'];
        $DadosArray['senderCPF'] = $data['cpf'];
        $DadosArray['senderAreaCode'] = $areaCode;
        $DadosArray['senderPhone'] = $phone;
        $DadosArray['senderEmail'] = $data['email'];

        $DadosArray['shippingAddressRequired'] = "true";
        $DadosArray['shippingAddressStreet'] = $data['entrega']['endereco'];
        $DadosArray['shippingAddressNumber'] = $data['entrega']['numero'];
        $DadosArray['shippingAddressComplement'] = $data['entrega']['complemento'];
        $DadosArray['shippingAddressDistrict'] = $data['entrega']['bairro'];
        $DadosArray['shippingAddressPostalCode'] = $data['entrega']['cep'];
        $DadosArray['shippingAddressCity'] = $data['entrega']['cidade'];
        $DadosArray['shippingAddressState'] = $data['entrega']['estado'];
        $DadosArray['shippingAddressCountry'] = $data['entrega']['pais'];
        $DadosArray['shippingType'] = $data['entrega']['tipo'];
        $DadosArray['shippingCost'] = number_format($data['entrega']['valor'], 2, '.', '');

        $buildQuery = http_build_query($DadosArray);

        $url = $this->getBaseUrl() . "v2/transactions?email=" . $this->getEmail() . "&token=" . $this->getToken();

        Log::info('Calling url pagamento' . $url);
        $request = $this->makeRequestTest([
            'url' => $url,
            'fields' => $buildQuery,
            'headers' => [
                'Content-Type: application/x-www-form-urlencoded; charset=UTF-8',
            ],
            'method' =>  count($DadosArray) > 0 ? 'POST' : 'GET',
            'options' => [
                CURLOPT_SSL_VERIFYPEER => false,
            ],
        ]);
        $retorno = $request['retorno'];
        $http_status = $request['http_code'];

        Log::info($buildQuery);
        Log::info('Retorno pagamento:');
        Log::info($retorno);

        if (isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $xml = simplexml_load_string($retorno);
            $json = json_encode($xml);
            $dataResponse = json_decode($json, TRUE);
            $erro = false;
        } else {
            $dataResponse = $retorno;
            $erro = true;
        }

        return ['error' => $erro, 'response' => $dataResponse, 'DadosArray' => $DadosArray];
    } */

    // consulta notificacao de atualizacao de transacao
    public function getTransacaoInfo($code)
    {
        $email = $this->getEmail();
        $token = $this->getToken();
        $url = $this->getBaseUrl() . "v2/transactions/notifications/" . $code . "?email=" . $email . "&token=" . $token;

        $request = $this->makeRequestTest([
            'url' => $url,
            'fields' => null,
            'headers' => [
                'Content-Type: application/x-www-form-urlencoded',
            ],
            'method' => 'GET',
            'options' => [
                CURLOPT_SSL_VERIFYPEER => true,
            ],
        ]);
        $retorno = $request['retorno'];
        $http_status = $request['http_code'];

        Log::info('Retorno de consulta transacao: ' . $code);
        Log::info($retorno);

        if (isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $xml = simplexml_load_string($retorno);
            $json = json_encode($xml);
            $pagseguroPayment = json_decode($json, TRUE);
            return $this->updatePayment($pagseguroPayment);
        } else {
            return 'error';
        }
    }

   /*  public function getDirectPaymentUrl()
    {
        if (config('pagseguro.sandbox')) {
            return self::SANDBOX_JS_URL;
        }
        return self::JS_URL;
    } */

    private function getEmail()
    {
        return config('pagseguro.email');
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

    /**
     * Updating payments.
     * @param array $pagseguroPayments
     * @return string $error/$success
     */
    public function updatePayment(array $pagseguroPayments)
    {
        try {
            if (isset($pagseguroPayments['transactions'])) {
                if ($pagseguroPayments['resultsInThisPage'] == 1) {
                    $paymentsPS = collect([$pagseguroPayments['transactions']['transaction']]);
                } else {
                    $paymentsPS = collect($pagseguroPayments['transactions']['transaction']);
                }
            } else {
                $paymentsPS = collect([$pagseguroPayments]);
            }

            if (count($paymentsPS) === 0) {
                return 'success';
            }

            $pluckId = $paymentsPS->pluck('reference')->unique()->toArray();
            $payments = $this->paymentService->whereIn('id', $pluckId);
            $sortedPaymentPS = $paymentsPS->sortBy('date');

            foreach ($sortedPaymentPS as $paymentPS) {
                $payment = $payments->firstWhere('id', $paymentPS['reference']);
                $lastEvent = Carbon::parse($paymentPS['lastEventDate'])->format('Y-m-d H:i:s');

                if (blank($payment)) {
                    Log::error('Pagamento não encontrado para atualização, pagamento pagseguro:', $paymentPS);
                    continue;
                }
                if ($lastEvent > $payment['data_ultimo_evento'] && $paymentPS['status'] !== $payment['status']) {
                    $data = [
                        'data_ultimo_evento' => $lastEvent,
                        'status' => $paymentPS['status'],
                    ];
                    $payment = $this->paymentService->update($payment, $data);

                    $order = $this->orderService->find($payment->id_pedido);
                    if (blank($order)) {
                        Log::error('Erro ao processar pagamento, pedido não encontrado. Reposta consulta: ', $paymentPS);
                        continue;
                    }

                    if (in_array($paymentPS['status'], Pagamentos::STATUS_CANCELED)) {
                        $queryBuilder = $this->productOrderService->with('produto_combinado', true);
                        $productOrder = $this->productOrderService->where('id_pedido', '=', $payment->id_pedido, false, $queryBuilder);
                        $service = $this->productCombinedService;
                        $productOrder->map(function ($item, $key) use ($service) {
                            $quantity = $item->quantidade + $item->produto_combinado->qtd_estoque;
                            $data = ['qtd_estoque' => $quantity];
                            $productCombined = $item->produto_combinado;
                            $service->update($productCombined, $data);
                        });
                        $data = ['status' => Pedidos::STATUS_CANCELED];
                        $order = $this->orderService->update($payment->id_pedido, $data);
                    }
                    if (in_array($paymentPS['status'], Pagamentos::STATUS_PAID)) {
                        if (filled($order->pago_em) && $order->status === Pedidos::STATUS_PAID_ORDER) {
                            continue;
                        }
                        $data = ['pago_em' => $lastEvent, 'status' => Pedidos::STATUS_PAID_ORDER];
                        $order = $this->orderService->update($payment->id_pedido, $data);
                    }
                }
            }

            return 'success';
        } catch (Exception $e) {
            Log::error('Erro ao atualizar os pagamentos. Erro: '.$e->getMessage().'. Pagamentos: ',$pagseguroPayments);
            return 'error';
        }
    }

    /**
     * Get all payments at the last hour on pagseguro.
     * @param int $lasHours
     * @return array|string $paymentsPagSeguro
     */
    public function getPaymentsPagSeguro($lastHours = 1)
    {
        try {
            $initialDate = Carbon::now(new DateTimeZone('America/Sao_Paulo'))->subHours($lastHours)->isoFormat('YYYY-MM-DDTHH:mm');
            $finalDate = Carbon::now(new DateTimeZone('America/Sao_Paulo'))->isoFormat('YYYY-MM-DDTHH:mm');
            $email = $this->getEmail();
            $token = $this->getToken();
            $url = $this->getBaseUrl() . "v2/transactions?email=$email&token=$token&initialDate=$initialDate&finalDate=$finalDate";

            $response = $this->makeRequestTest([
                'url' => $url,
                'fields' => null,
                'headers' => [
                    'Content-Type: application/x-www-form-urlencoded',
                ],
                'method' => 'GET',
                'options' => [
                    CURLOPT_SSL_VERIFYPEER => true,
                ],
            ]);
            $response = $response['retorno'];
            $http_status = $response['http_code'];

            if (isset($response) && $response !== "Internal Server Error" && $http_status === 200) {
                $xml = simplexml_load_string($response);
                $json = json_encode($xml);
                $pagseguroPayments = json_decode($json, TRUE);
                return $pagseguroPayments;
            } else {
                throw new Exception('Erro ao consultar pagamentos na pagseguro durante a busca de pagamento no pagseguro. resposta: ' . json_encode($response));
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return 'error';
        }
    }
}
