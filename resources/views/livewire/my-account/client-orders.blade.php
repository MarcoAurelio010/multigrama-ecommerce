<section>
    <span class="loading_class" wire:loading.delay>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>
    <div class="orders-main-section">
        <div class="orders-options">
            <div class="options-container">
                <div class="options-title">
                    <h1>Minha Conta</h1>
                </div>
            </div>
            <div class="options-buttons">
                <div class="buttons-orders">
                    <a href="{{ route('profile.data') }}">
                        <i class="las la-user mr-3"></i>
                        Meus Dados
                    </a>
                </div>
                <div class="buttons-orders active">
                    <a href="{{ route('profile.orders') }}">
                        <i class="las la-shopping-bag mr-3"></i>
                        Pedidos
                    </a>
                </div>
            </div>
        </div>
        <div class="orders-container">
            <div>
                <h1>Pedidos</h1>
            </div>
            @if (count($orders) === 0)
                <p class="text-center pt-3">Você ainda não tem pedidos realizados.</p>
            @endif
            @foreach ($orders as $order)
                <div class="order-in-shipping">
                    <div
                        class="order-in-shipping-title @if ($order['status'] === $order::STATUS_ORDER_MADE || $order['status'] === $order::STATUS_PAID_ORDER) order-awaiting-payment-status @elseif($order['status'] === $order::STATUS_CANCELED) order-canceled-status @elseif($order['status'] === $order::STATUS_ORDER_SENT) order-sent-status @endif">
                        <div>
                            <strong>#{{$order->id}} - {{ config('translate.order.status-client.' . $order->status) }}</strong>
                            @if ($order['status'] === $order::STATUS_ORDER_SENT)
                                <p>{{ '(Previsão ' . calculateDeliveryForecast($order->previsao_entrega, $order->enviado_em) . ')' }}
                                </p>
                            @endif
                            @if($order->pagamento->metodo_pagamento == $order->pagamento::METHOD_BANK_SLIP)
                                <a href="{{$order->pagamento->link_pagamento}}" target="_blank" class="order-in-shipping-boleto">Visualizar Boleto</a>
                            @endif
                        </div>
                        <a href="#" class="toggle-order">
                            <i class="las la-angle-down"></i>
                            <i class="las la-angle-up"></i>
                        </a>
                    </div>
                    <div class="order-in-shipping-products">
                        @foreach ($order->pedido_produtos as $productOrder)
                            <div class="in-shipping-individual-product">
                                @if(isset($productOrder->produto_combinado->imagens[0]) && isset($productOrder->produto_combinado->imagens[0]->source) && !blank($productOrder->produto_combinado->imagens[0]->source))
                                    <img src="{{ asset('img/uploads/products/' . $productOrder->produto_combinado->imagens[0]->source) }}" alt="Imagem em miniatura do produto">
                                @elseif(isset($productOrder->produto->imagens[0]) && isset($productOrder->produto->imagens[0]->source) && !blank($productOrder->produto->imagens[0]->source))
                                    <img src="{{ asset('img/uploads/products/' . $productOrder->produto->imagens[0]->source) }}" alt="Imagem em miniatura do produto">
                                @else
                                    <img src="{{ asset('img/uploads/products/produto_placeholder.jpg') }}" alt="Imagem em miniatura do produto">
                                @endif
                                <div>
                                    <h2>{{ $productOrder->produto_combinado->nome }}</h2>
                                    <p>#{{ $productOrder->produto_combinado->sku }}</p>
                                </div>
                            </div>
                        @endforeach
                        <div class="individual-product-status">
                            <div class="orders-content">
                                <div class="orders-status">
                                    <div class="order-status-icon">
                                        <img src="{{ asset('img/default-assets/cabecalho_sacolabranca_icn.svg') }}"
                                            alt="Sacola">
                                    </div>
                                    <div
                                        class="@if ($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-separator @else order-status-pending-separator @endif">
                                    </div>
                                    <div
                                        class="@if ($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-icon @else order-status-pending-icon @endif">
                                        <img src="{{ asset('img/default-assets/cabecalho_sacolabranca_icn.svg') }}"
                                            alt="Sacola">
                                    </div>
                                    <div
                                        class="@if ($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-separator @else order-status-pending-separator @endif">
                                    </div>
                                    <div
                                        class="@if ($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-icon @else order-status-pending-icon @endif">
                                        <img src="{{ asset('img/default-assets/cabecalho_sacolabranca_icn.svg') }}"
                                            alt="Sacola">
                                    </div>
                                </div>
                                <div class="order-status-text-container">
                                    <div class="order-status-text">
                                        <p>Pedido realizado</p>
                                        <time>{{ formatDateWithoutTime($order->created_at) }}</time>
                                    </div>
                                    <div
                                        class="@if ($order['status'] > $order::STATUS_ORDER_MADE && $order['status'] !== $order::STATUS_CANCELED) order-status-text @else order-status-pending-text @endif">
                                        <p>Pagamento confirmado</p>
                                        <time>{{ formatDateWithoutTime($order->pago_em) }}</time>
                                    </div>
                                    <div
                                        class="@if ($order['status'] > $order::STATUS_PAID_ORDER && $order['status'] !== $order::STATUS_CANCELED) order-status-text @else order-status-pending-text @endif">
                                        <p>Pedido enviado</p>
                                        <time>{{ formatDateWithoutTime($order->enviado_em) }}</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <hr class="separator mt-0">
</section>
