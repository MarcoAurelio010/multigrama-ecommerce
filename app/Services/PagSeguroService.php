<?php

namespace App\Services;

use App\Models\Pagamentos;
use App\Models\Pedidos;
use Carbon\Carbon;
use DateTimeZone;
use Exception;
use Illuminate\Support\Facades\Log;

class PagSeguroService
{
    const BASE_URL          = 'https://ws.pagseguro.uol.com.br/';
    const SANDBOX_BASE_URL  = 'https://ws.sandbox.pagseguro.uol.com.br/';
    const JS_URL            = 'https://stc.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js';
    const SANDBOX_JS_URL    = 'https://stc.sandbox.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js';
    const SESSION_ID        = 'sessionIdPagseguro';
    const SESSION_TIME      = 'sessionTimePagseguro';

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

    public function getSessionToken()
    {
        $time = session()->get(self::SESSION_TIME, 0);
        if (session()->has(self::SESSION_ID) && time() < $time) {
            return session()->get(self::SESSION_ID);
        }
        $email = $this->getEmail();
        $token = $this->getToken();

        $url = $this->getBaseUrl() . "sessions";
        $fields = "email=" . $email . "&token=" . $token;

        $headers = array();
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $retorno = curl_exec($curl);

        if (curl_errno($curl)) {
            Log::error("Erro ao buscar o session id com a pagseguro, erro: $retorno ERRO CURL: " . curl_error($curl));
            return 'erro';
        }

        curl_close($curl);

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

        return 'erro';
    }

    public function xml_to_array($xmlContent, $out = array())
    {
        if (substr($xmlContent, 0, 1) == '{') {
            return json_decode($xmlContent, true);
        }
        $xmlObject = is_object($xmlContent) ? $xmlContent : simplexml_load_string($xmlContent);
        foreach ((array) $xmlObject as $index => $node)
            $out[$index] = (is_object($node) || is_array($node)) ? $this->xml_to_array($node) : $node;
        return $out;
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

        \Log::info('Calling url pagamento' . $url);
        \Log::info($buildQuery);

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-Type: application/x-www-form-urlencoded; charset=UTF-8"));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $buildQuery);
        curl_setopt($curl, CURLOPT_POST, count($DadosArray));
        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        \Log::info('Retorno pagamento:');
        \Log::info($retorno);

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
    }

    // consulta notificacao de atualizacao de transacao
    public function getTransacaoInfo($code)
    {
        $email = $this->getEmail();
        $token = $this->getToken();

        $url = $this->getBaseUrl() . "v2/transactions/notifications/" . $code . "?email=" . $email . "&token=" . $token;

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_POST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        \Log::info('Retorno de consulta transacao: ' . $code);
        \Log::info($retorno);

        if (isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $xml = simplexml_load_string($retorno);
            $json = json_encode($xml);
            $pagseguroPayment = json_decode($json, TRUE);
            return $this->updatePayment($pagseguroPayment);
        } else {
            return 'error';
        }
    }

    public function getDirectPaymentUrl()
    {
        if (config('pagseguro.sandbox')) {
            return self::SANDBOX_JS_URL;
        }
        return self::JS_URL;
    }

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

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_POST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($curl);
            $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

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
