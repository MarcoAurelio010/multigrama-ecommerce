<?php

namespace App\Services;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class CorreiosService
{
    const URL_FRETE = 'http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx';
    const SEDEX = 'sedex';
    const SEDEX_CODE = '04014';
    const PAC = 'pac';
    const PAC_CODE = '04510';

    /**
     * Calculate value and deadline for products.
     * @param array $data
     * @return array|bool $response
     * @throws $messageError
     */
    public function calculateShipping($data)
    {
        $zip = preg_replace("/[^0-9]/", "", $data['zip']);
        if (strlen($zip) <= 7) {
            throw new Exception("CEP inválido para calculo.", 1);
        }
        $client = new Client();
        $parameters = [
            'StrRetorno' => 'xml',
            'nCdServico' => $data['type'] == self::SEDEX ? self::SEDEX_CODE : self::PAC_CODE,
            'nVlPeso' => $data['product']['weigth'],
            'sCepOrigem' => config('app.zip_origin'),
            'sCepDestino' => $zip,
            'nCdFormato' => 1,
            'nVlComprimento' => $data['product']['length'],
            'nVlAltura' => $data['product']['height'],
            'nVlLargura' => $data['product']['width'],
            'sCdMaoPropria' => 'N',
            'sCdAvisoRecebimento' => 'N',
            'nVlValorDeclarado' => 0,
        ];
        // $parameters['nCdEmpresa'] = LOGIN;
        // $parameters['sDsSenha'] = SENHA;

        $response = $client->get(self::URL_FRETE, ['query' => $parameters, 'headers' => []]);
        $response_array = simplexml_load_string($response->getBody()->getContents());
        $json = json_encode($response_array);
        $dataResponse = json_decode($json, TRUE);
        if ($dataResponse['cServico']['Erro'] != 0) {
            $message = $this->checkCodeError($dataResponse['cServico']['Erro']);
            Log::error("Erro ao calcular frete: $message Dados: " . json_encode($parameters));
            throw new Exception("Não foi possivel calcular o frete para este CEP.", 1);
        }
        $shipping['value'] = $dataResponse['cServico']['Valor'];
        $shipping['deadline'] = $dataResponse['cServico']['PrazoEntrega'];
        return $shipping;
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
