<?php

namespace App\Observers;

use App\Models\Pagamentos;
use App\Notifications\OrderPlaced;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class PagamentosObserver
{
    /**
     * Handle events after all transactions are committed.
     *
     * @var bool
     */
    public $afterCommit = true;

    /**
     * Handle the Pagamentos "created" event.
     *
     * @param  \App\Models\Pagamentos  $payment
     * @return void
     */
    public function created(Pagamentos $payment)
    {
        //
    }

    /**
     * Handle the Pagamentos "updated" event.
     *
     * @param  \App\Models\Pagamentos  $payment
     * @return void
     */
    public function updated(Pagamentos $payment)
    {
        $changes = $payment->getChanges();
        $createdAt = Carbon::parse($payment->created_at);
        $aTwoMinutesAgo = Carbon::now()->subMinutes(2);
        if (array_key_exists('id_transacao',$changes) && $createdAt > $aTwoMinutesAgo) {
            Notification::send($payment->pedido->cliente, new OrderPlaced($payment->pedido));
        }
    }
}
