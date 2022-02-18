<?php

namespace App\Http\Livewire\MyAccount;

use Auth;
use App\Services\PedidoService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class ClientOrders extends Component
{
    public Collection $orders;

    public function mount(PedidoService $orderService)
    {
        $this->orders = $orderService->search('id_cliente', '=', Auth::user()->id);
    }
    
    public function render()
    {
        return view('livewire.my-account.client-orders');
    }
}
