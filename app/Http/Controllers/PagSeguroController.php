<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PagSeguroService;
use Exception;
use Illuminate\Support\Facades\Log;

class PagSeguroController extends Controller
{
    /** @var PagSeguroService */
    public $pagseguroService;

    public function __construct(PagSeguroService $pagseguroService)
    {
        $this->pagseguroService = $pagseguroService;
        
    }
    
    // recebe todas as notificacoes do pagseguro
    public function recebeNotificacao(Request $request)
    {
        Log::info('Recebendo evento do pagseguro', $request->all());
        $type = $request->notificationType;
        $code = $request->notificationCode;

        if ($type == 'transaction') {
            $this->verificaTransacao($code);
        } else {
            return 404;
        }

        return 200;
    }

    // verifica notificacao de transacao
    public function verificaTransacao($code)
    {
        try {
            $retorno = $this->pagseguroService->getTransacaoInfo($code);

            if ($retorno != 'error') {
                return 'success';
            } else {
                return 'error';
            }
        } catch (Exception $e) {
            Log::error('Erro ao verificar transacao ' . $e->getMessage());
        }
    }
}
