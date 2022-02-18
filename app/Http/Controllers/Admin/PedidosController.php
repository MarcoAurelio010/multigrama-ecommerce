<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedidos;
use App\Services\PagamentoService;
use App\Services\PedidoService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;

class PedidosController extends Controller
{
    /** @var PedidoService */
    public $orderService;

    public function __construct(PedidoService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * @return View
     */
    public function index(Request $request)
    {
        $search = array_key_exists('search', $request->all()) ? $request->search : null;
        if (blank($search)) {
            $orders = $this->orderService->withRelation('cliente');
        } else {
            $queryBuilder = $this->orderService->withRelation('cliente', true);
            $orders = $this->orderService->search('id', '=', $search, false, $queryBuilder);
        }
        return view('admin.orders-list')->with(compact('orders'));
    }

    /**
     * @param int|Pedidos @order
     * @return View
     */
    public function edit($id)
    {
        try {
            if (filled($id)) {
                $queryBuilder = $this->orderService->withRelation(['cliente', 'endereco_entrega', 'endereco_cobranca', 'pagamento', 'pedido_produtos.produto_combinado.imagens'], true);
                $order = $this->orderService->whereIn('id', [$id], false, $queryBuilder)->first();
                if (blank($order)) {
                    throw new Exception("Pedido não encontrado.", 1);
                }
                return view('admin.orders')->with(compact('order'));
            }
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
            return redirect()->route('admin.orders.index');
        }
    }

    public function update(int $id, Request $request)
    {
        try {
            if (blank($id)) {
                throw new Exception("Pedido não selecionado para efetuar as alterações", 1);
            }
            $data = array_key_exists('status', $request->all()) ? ['status' => $request->status] : [];
            if (blank($data)) {
                throw new Exception("Erro, dados para atualização não encontrado.", 1);
            }
            if ($data['status'] === strval(Pedidos::STATUS_PAID_ORDER)) {
                $data['pago_em'] = Carbon::now()->format('Y-m-d H:i:s');
            }
            if ($data['status'] === strval(Pedidos::STATUS_ORDER_SENT)) {
                $data['enviado_em'] = Carbon::now()->format('Y-m-d H:i:s');
            }
            $order = $this->orderService->find($id);
            if (blank($order)) {
                throw new Exception("Erro, Pedido não encontrado.", 1);
            }
            $order = $this->orderService->update($order, $data);
            session()->flash('success', 'Pedido atualizado com sucesso.');
            return redirect()->route('admin.orders.edit', ['order' => $order->id]);
        } catch (Exception $e) {
            session()->flash(
                'errors',
                [$e->getMessage()]
            );
            return redirect()->route('admin.orders.index');
        }
    }

    /**
     * @param int|Pedidos $order
     * @return Redirect
     */
    public function destroy($order)
    {
        $response = $this->orderService->delete($order);
        if (blank($response)) {
            session()->flash('errors', ['Não foi possivel deletar o pedido.']);
            return redirect()->route('');
        }
        session()->flash('success', $response);
        return redirect()->back();
    }
}
