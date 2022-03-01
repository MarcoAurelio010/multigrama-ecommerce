<?php

namespace App\Observers;

use App\Models\Pedidos;
use App\Notifications\OrderCancelled;
use App\Notifications\OrderPlaced;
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
        Notification::send($pedido->cliente, new OrderPlaced($pedido));
    }
 
    /**
     * Handle the Pedidos "updated" event.
     *
     * @param  \App\Models\Pedidos  $pedido
     * @return void
     */
    public function updated(Pedidos $pedido)
    {
        if(!$pedido->isDirty('status')){
            return;
        }
        if($pedido->status === Pedidos::STATUS_ORDER_SENT){
           Notification::send($pedido->cliente, new OrderSent($pedido));
        }
        if($pedido->status === Pedidos::STATUS_CANCELED){
            Notification::send($pedido->cliente, new OrderCancelled($pedido));
        }
    }
}
