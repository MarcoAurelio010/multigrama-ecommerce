<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PagSeguroService;

class PagSeguroController extends Controller
{
    // recebe todas as notificacoes do pagseguro
    public function recebeNotificacao(Request $request){
        \Log::info('Recebendo evento do pagseguro', $request->all());
        $type = $request->notificationType;
        $code = $request->notificationCode;

        if($type == 'transaction'){
            $this->verificaTransacao($code);
        } elseif($type == 'preApproval'){
            $this->verificaAssinatura($code);
        } else {
            return 404;
        }

        return 200;
    }

    // verifica notificacao de transacao
    public function verificaTransacao($code){
        try {
            $service = new PagSeguroService();
            $retorno = $service->getTransacaoInfo($code);

            if($retorno != 'erro'){

                //localiza o pagamento, pedido ao qual se refere e atualiza status do pedido e segue com a liberação do mesmo
                
                return 'sucesso';
            } else {
                return 'erro';
            }

        } catch (Exception $e) {
            \Log::error('Erro ao verificar transacao ' . $e->getMessage());
        }
    }

    //verifica notificacao de plano mensal
    public function verificaAssinatura($code){
        try {
            $service = new PagSeguroService();
            $retorno = $service->getAssinaturaInfo($code);

            if($retorno != 'erro'){
                
                //validacao de assinatura de acordo com status informado na requisição

                return 'ok';
            } else {
                return 'erro';
            }

        } catch (Exception $e) {
            \Log::error('Erro ao verificar assinatura ' . $e->getMessage());
        }
    }
}
