<?php

namespace App\Providers;

use App\Models\Pedidos;
use App\Models\Pagamentos;
use App\Models\ProdutosCombinados;
use App\Observers\PagamentosObserver;
use App\Observers\PedidosObserver;
use App\Observers\ProdutosCombinadosObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Pedidos::observe(PedidosObserver::class); 
        Pagamentos::observe(PagamentosObserver::class);
        ProdutosCombinados::observe(ProdutosCombinadosObserver::class);
    }
}
