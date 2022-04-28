<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Enderecos;
use App\Models\User;
use App\Services\CorreiosService;
use App\Services\PedidoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;

class PedidosController extends Controller
{
    /** @var PedidoService */
    public $pedidoService;

    /** @var CorreiosService */
    public $correiosService;

    public function __construct(PedidoService $pedidoService, CorreiosService $correiosService)
    {
        $this->pedidoService = $pedidoService;
        $this->correiosService = $correiosService;
    }

    /**
     * List all orders from the authenticated user.
     * @return View
     */
    public function index()
    {
        $user = Auth::user();
        $orders = [];
        if (isset($user->id)) {
            $orders = $this->pedidoService->search('id_cliente', '=', $user->id);
        }
        $optionsShipping = ['pac', 'sedex'];
        return view()->with(compact('orders', 'optionsShipping'));
    }

    /**
     * Create a new order
     * @param Request $request
     * @return Redirect
     */
    public function create(Request $request)
    {
        $dataOrder = $request->all();
        if (!session()->has(['products']) || !session()->has(['value_total_products'])) {
            session()->flash('errors', ['Não foi possivel processar seu pedido, não há produtos na sacola.']);
            return redirect()->back();
        }
        $cart = session()->all();
        // TODO: somente para testes, precisa ser alterado.
        $data = [
            'preco_produtos' => $cart['value_total_products'] ?? 0,
            'id_cliente' => Auth::user()->id ?? User::inRandomOrder()->first()->id,
            'opcao_frete' => $dataOrder['shipping_option'] ?? "Frete Padrão",
            'preco_frete' => $dataOrder['shipping_cost'] ?? 0,
            'descontos' => $dataOrder['discount'] ?? 0,
            'preco_total' => $cart['value_total_products'] ?? 0 + $dataOrder['shipping_cost'] ?? 0 - $dataOrder['discount'] ?? 0,
            'id_endereco_entrega' => $dataOrder['id_endereco_entrega'] ?? Enderecos::inRandomOrder()->first()->id,
            'status' => $dataOrder['status'] ?? 1,
        ];
        $order = $this->pedidoService->create($data);

        // TODO: retornar para página de acordo com o fluxo.
        return redirect()->route('')->with(compact('order'));
    }
}
