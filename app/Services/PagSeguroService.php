<?php

namespace App\Services;

class PagSeguroService
{
    const BASE_URL          = 'https://ws.pagseguro.uol.com.br/';
    const SANDBOX_BASE_URL  = 'https://ws.sandbox.pagseguro.uol.com.br/';
    const JS_URL            = 'https://stc.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js';
    const SANDBOX_JS_URL    = 'https://stc.sandbox.pagseguro.uol.com.br/pagseguro/api/v2/checkout/pagseguro.directpayment.js';

    public function getSessionToken(){
        $email = $this->getEmail();
        $token = $this->getToken();

        $url = $this->getBaseUrl()."/sessions?email=".$email."&token=".$token;

        $header = [
            'Content-Type: application/x-www-form-urlencoded; charset=UTF-8'
        ];

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $retorno = curl_exec($curl);
        curl_close($curl);
        if($retorno && $retorno != 'Unauthorized'){
            $xml = simplexml_load_string($retorno);
            $data = json_decode(json_encode($xml), true);
    
            return $data['id'];
        }
        return 'erro';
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
    public function pagamentoSimples($data){
        $data['cpf'] =      preg_replace('/[^0-9]/', '', $data['cpf']);
        $data['telefone'] = preg_replace('/[^0-9]/', '', $data['telefone']);

        $areaCode = substr($data['telefone'], 0, 2);
        $phone = substr($data['telefone'], 2);

        $DadosArray['paymentMode'] = 'default';
        $DadosArray['paymentMethod'] = $data['method']; //creditCard, boleto ou eft(debito online)

        if ($DadosArray['paymentMethod'] == "creditCard") {
            $DadosArray['creditCardToken'] = $data['tokenCartao'];
            //parcelamento verificar integrações
            if(!empty($data['parcelas'])){
                $DadosArray['installmentQuantity'] = $data['parcelas'];
            }
            $DadosArray['installmentValue'] = $data['amount'];
            //talvez seja necessário se usar o valor max installment no interest ao consultar as parcelas
            //$DadosArray['noInterestInstallmentQuantity'] = $data['qtdsemjuros'];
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

        } elseif($DadosArray['paymentMethod'] ="eft"){
            $DadosArray['bankName'] = $data['bank'];
        }

        $DadosArray['receiverEmail'] = $this->getEmail();
        $DadosArray['currency'] = "BRL";

        $DadosArray["itemId1"] = $data['itemId'];
        $DadosArray["itemDescription1"] = $data['itemDesc'];
        $DadosArray["itemAmount1"] = $data['amount'];
        $DadosArray["itemQuantity1"] = $data['itemQtd'];

        $DadosArray['notificationURL'] = route('pagseguro.notificacao');
        $DadosArray['reference'] = $data['numero_pedido'];

        $DadosArray['senderHash'] = $data['hashCartao'];
        $DadosArray['senderName'] = $data['nomeCartao'];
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
        $DadosArray['shippingCost'] = $data['entrega']['valor'];

        $buildQuery = http_build_query($DadosArray);

        $url = $this->getBaseUrl()."v2/transactions?email=".$this->getEmail()."&token=".$this->getToken();

        \Log::info('Calling url pagamento'.$url);
        \Log::info($buildQuery);

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, Array("Content-Type: application/x-www-form-urlencoded; charset=UTF-8"));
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

        if(isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $xml = simplexml_load_string($retorno);
            $erro = false;
        }else{
            $xml = $retorno;
            $erro = true;
        }

        return ['erro' => $erro, 'retorno' => $xml, 'DadosArray' => $DadosArray];
    }

    // consulta notificacao de atualizacao de transacao
    public function getTransacaoInfo($code){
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

        if(isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $data = simplexml_load_string($retorno);
        }else{
            $data = 'erro';
        }
    
        return $data;
    }

    // consulta notificacao de atualizacao de assinatura
    public function getAssinaturaInfo($code){
        $email = $this->getEmail();
        $token = $this->getToken();
        
        $url = $this->getBaseUrl() . "v2/pre-approvals/notifications/" . $code . "?email=" . $email . "&token=" . $token;

        //http://br2.php.net/manual/pt_BR/function.curl-setopt.php
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_POST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        \Log::info('Retorno de consulta assinatura: ' . $code);
        \Log::info($retorno);

        if(isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $data = simplexml_load_string($retorno);
        }else{
            $data = 'erro';
        }
    
        return $data;
    }

    //cria um plano de adesão, para pagamento mensal
    public function criarPlanoAdesao($valor){
        $array = array(
            'preApproval' => [
                'name' => 'Mensalidade teste',
                'reference' => 'Assinatura Mensal',
                'charge' =>  'AUTO',
                'period' => 'MONTHLY',
                'amountPerPayment' => $valor
            ]
        );

        $xml = $this->createXML($array);

        $email = $this->getEmail();
        $token = $this->getToken();

        $url = $this->getBaseUrl()."/pre-approvals/request/?email=".$email."&token=".$token;

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, Array('Content-Type:application/xml;charset=ISO-8859-1;'));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $xml);
        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        \Log::info('Retorno de criar plano: ' . $retorno);

        $retorno = simplexml_load_string($retorno);

        return $retorno;
    }

    // faz adesão ao plano de pagamento mensal, baseado no código retornado no endpoint criar plano adesao
    public function aderirPlanoMensal($data){

        $dados = [
            "plan" => $data['plano'],
            "reference" => "ASSINATURA",
            "sender" => [
                "name" => $data['name'],
                "email" => $data['email'],
                "hash" => $data['hashCartao'],
                "phone" => [
                    "areaCode" => $data['areaCode'],
                    "number" => $data['phoneNumber']
                ],
                "address" => [
                    "street" => $data['street'],
                    "number" => $data['number'],
                    "complement" => $data['complement'],
                    "district" => $data['district'],
                    "city" => $data['city'],
                    "state" => $data['state'],
                    "country" => "BRA",
                    "postalCode" => $data['cep']
                ],
                "documents" => [[
                    "type" => "CPF",
                    "value" => $data['cpf']
                ]]
            ],
            "paymentMethod" => [
                "type" => "CREDITCARD",
                "creditCard" => [
                    "token" => $data['tokenCartao'],
                    "holder" => [
                        "name" => $data['nomeCartao'],
                        "birthDate" => $data['birthday'],
                        "documents" => [[
                            "type" => "CPF",
                            "value" => $data['cpf']
                        ]],
                        "phone" => [
                            "areaCode" => $data['areaCode'],
                            "number" => $data['phoneNumber']
                        ]
                    ],
                ]
            ]
        ];

        $dados = json_encode($dados);

        $url = $this->getBaseUrl()."/pre-approvals?email=".$this->getEmail()."&token=".$this->getToken();

        \Log::info('Calling url recorrencia'.$url);
        \Log::info($dados);

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, Array("Accept: application/vnd.pagseguro.com.br.v3+json;charset=ISO-8859-1", "Content-Type:application/json"));
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $dados);
        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        \Log::info('Retorno recorrencia:');
        \Log::info($retorno);

        if(isset($retorno) && $retorno != "Internal Server Error" && $http_status == '200') {
            $json = json_decode($retorno);
            $erro = false;
        }else{
            $json = $retorno;
            $erro = true;
        }

        return ['erro' => $erro, 'retorno' => $json, 'dados' => $dados];
    }

    // cancela a assinatura de um plano de pagamento mensal
    public function cancelarAssinatura($code){

        $url = $this->getBaseUrl()."pre-approvals/" . $code . "/cancel?email=".$this->getEmail()."&token=".$this->getToken();

        \Log::info('Calling url cancel '.$url);

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, Array("Accept: application/vnd.pagseguro.com.br.v3+json;charset=ISO-8859-1", "Content-Type:application/json"));
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $retorno = curl_exec($curl);
        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        \Log::info('Retorno cancel mensalidade:');
        \Log::info($retorno);

        if($http_status == '204') {
            $erro = false;
        }else{
            $erro = true;
        }

        return ['erro' => $erro];
    }

    public function getDirectPaymentUrl(){
        if(config('pagseguro.sandbox')){
            return self::SANDBOX_JS_URL;
        }
        return self::JS_URL;
    }

    private function getEmail(){
        return config('pagseguro.email');
    }

    private function getToken(){
        return config('pagseguro.token');
    }

    private function getBaseUrl(){
        if(config('pagseguro.sandbox')){
            return self::SANDBOX_BASE_URL;
        }
        return self::BASE_URL;
    }

    private function createXML($array){
        //create the xml document
        $xmlDoc = new \SimpleXMLElement('<?xml version="1.0" encoding="ISO-8859-1"?><preApprovalRequest></preApprovalRequest>');
        
        $preApproval = $xmlDoc->addChild('preApproval');
        foreach($array['preApproval'] as $key => $val){
            $preApproval->addChild($key, $val);
        }
        
        //return xml
        return $xmlDoc->asXML();
    }
}
