<?php

namespace App\Observers;

use App\Models\Pedidos;
use App\Notifications\OrderCancelled;
use App\Notifications\OrderPaid;
use App\Notifications\OrderSent;
use Illuminate\Support\Facades\Notification;

class PedidosObserver
{
    /**
     * Handle events after all transactions are committed.
     *
     * @var bool
     */
    public $afterCommit = true;

    /**
     * Handle the Pedidos "created" event.
     *
     * @param  \App\Models\Pedidos  $pedido
     * @return void
     */
    public function created(Pedidos $pedido)
    {
        //
    }

    /**
     * Handle the Pedidos "updated" event.
     *
     * @param  \App\Models\Pedidos  $pedido
     * @return void
     */
    public function updated(Pedidos $pedido)
    {
       /*  $changes = $pedido->getChanges();
        if(array_key_exists('status',$changes)){
            if ($pedido->status == Pedidos::STATUS_ORDER_SENT) {
                Notification::send($pedido->cliente, new OrderSent($pedido));
            }
            if ($pedido->status == Pedidos::STATUS_CANCELED) {
                Notification::send($pedido->cliente, new OrderCancelled($pedido));
            }
            if ($pedido->status == Pedidos::STATUS_PAID_ORDER) {
                Notification::send($pedido->cliente, new OrderPaid($pedido));
            }
        } */
    }
}
