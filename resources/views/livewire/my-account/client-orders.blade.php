<section class="orders-main-section">
    <div class="orders-options">
        <div class="options-container">
            <div class="options-title"><h1>Minha Conta</h1></div>
        </div>
        <div class="options-buttons">
            <div class="buttons-mydata">
                <a href="{{route('profile.data')}}">
                    <img src="../img/default-assets/menu_sacola_icn.svg" alt="Botão que informa que está na aba Meus Dados">
                    Meus Dados
                </a>
            </div>
            <div class="buttons-orders">
                <a href="{{route('profile.orders')}}">
                    <img src="../img/default-assets/menu_sacola_icn.svg" alt="Botão para acessar pedidos">
                    Pedidos
                </a>
            </div>
        </div>
    </div>
    <div class="orders-options-mobile">
        <div class="options-container">
            <div class="options-title"><h1>Minha Conta</h1></div>
        </div>
        <div class="options-buttons">
            <div class="buttons-mydata">
                <a href="{{route('profile.data')}}">
                    <img src="../img/default-assets/menu_sacola_icn.svg" alt="Botão que informa que está na aba Meus Dados">
                    Meus Dados
                </a>
            </div>
            <div class="buttons-orders">
                <a href="{{route('profile.orders')}}">
                    <img src="../img/default-assets/menu_sacola_icn.svg" alt="Botão para acessar pedidos">
                    Pedidos
                </a>
            </div>
        </div>
    </div>

    <div class="orders-container">
        <div>
            <h1>Pedidos</h1>
        </div>
        @if(count($orders) === 0)
            <p class="text-center pt-3">Você ainda não tem pedidos realizados.</p>
        @endif
        @foreach ($orders as $order)
            <div class="order-in-shipping">
                    <div class="order-in-shipping-title @if($order['status'] === $order::STATUS_ORDER_MADE || $order['status'] === $order::STATUS_PAID_ORDER) order-awaiting-payment-status @elseif($order['status'] === $order::STATUS_CANCELED) order-canceled-status @elseif($order['status'] === $order::STATUS_ORDER_SENT) order-sent-status @endif">
                        <div>
                            <strong>{{config('translate.order.status-client.'.$order->status)}}</strong>
                            @if ($order['status'] === $order::STATUS_ORDER_SENT)
                                <p>{{'(Previsão '.calculateDeliveryForecast($order->previsao_entrega,$order->enviado_em) . ')'}}</p>
                            @endif
                        </div>
                        <a href="">
                            <img src="../img/default-assets/categoria_setabaixo_Icn.svg" alt="Abrir Detalhes do Pedido">
                        </a>
                    </div>
                <div class="order-in-shipping-products">
                    @foreach ($order->pedido_produtos as $productOrder)
                        <div class="in-shipping-individual-product">
                            <img src="@if (isset($productOrder->produto_combinado->imagens[0]) && isset($productOrder->produto_combinado->imagens[0]->source) && !blank($productOrder->produto_combinado->imagens[0]->source)) {{asset('img/uploads/products/'.$productOrder->produto_combinado->imagens[0]->source)}} @else {{asset('img/uploads/products/produto_placeholder.jpg')}}@endif" alt="">
                            <div>
                                <h2>{{$productOrder->produto_combinado->nome}}</h2>
                                <p>#{{$productOrder->produto_combinado->sku}}</p>
                                {{-- <span>27/10/2021 - 8:54h</span> --}}
                            </div>
                        </div>
                    @endforeach
                    <div class="individual-product-status">
                        <div class="orders-content">
                            <div class="orders-status">
                                <div class="order-status-icon">
                                    <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                                </div>
                                <div class="@if($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-separator @else order-status-pending-separator @endif"></div>
                                <div class="@if($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-icon @else order-status-pending-icon @endif">
                                    <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                                </div>
                                <div class="@if($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-separator @else order-status-pending-separator @endif"></div>
                                <div class="@if($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-icon @else order-status-pending-icon @endif">
                                    <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                                </div>
                            </div>
                            <div class="order-status-text-container">
                                <div class="order-status-text">
                                    <p>Pedido realizado</p>
                                    <time>{{formatDateWithoutTime($order->created_at)}}</time>
                                </div>
                                <div class="@if($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-text @else order-status-pending-text @endif">
                                    <p>Pagamento confirmado</p>
                                    <time>{{formatDateWithoutTime($order->pago_em)}}</time>
                                </div>
                                <div  class="@if($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-text @else order-status-pending-text @endif">
                                    <p>Pedido enviado</p>
                                    <time>{{formatDateWithoutTime($order->enviado_em)}}</time>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="individual-product-status-mobile">
                        <div class="orders-content-mobile">
                            <div>
                                <div class="order-status-icon">
                                    <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                                </div>
                                <div class="order-status-text">
                                    <p>Pedido realizado</p>
                                    <time>{{formatDateWithoutTime($order->created_at)}}</time>
                                </div>
                            </div>
                            <div>
                                <div class="@if($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-icon @else order-status-pending-icon @endif">
                                    <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                                </div>
                                <div class="@if($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-text @else order-status-pending-text @endif">
                                    <p>Pagamento confirmado</p>
                                    <time>{{formatDateWithoutTime($order->pago_em)}}</time>
                                </div>
                            </div>
                            <div>
                                <div class="@if($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-icon @else order-status-pending-icon @endif">
                                    <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                                </div>
                                <div class="@if($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-text @else order-status-pending-text @endif">
                                    <p>Pedido enviado</p>
                                    <time>{{formatDateWithoutTime($order->enviado_em)}}</time>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
<hr class="separator">