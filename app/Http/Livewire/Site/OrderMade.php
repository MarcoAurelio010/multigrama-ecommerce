<?php

namespace App\Http\Livewire\Site;

use App\Models\Pagamentos;
use App\Services\PagamentoService;
use Livewire\Component;

class OrderMade extends Component
{
    public Pagamentos $payment;

    public function mount(int $id, PagamentoService $paymentService)
    {
        $payment = $paymentService->find($id);
        if (blank($payment)) {
            return redirect()->route('site.index');
        }
        $this->payment = $payment;
    }

    public function render()
    {
        return view('livewire..site.order-made');
    }
}
