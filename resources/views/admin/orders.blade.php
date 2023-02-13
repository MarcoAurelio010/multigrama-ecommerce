@extends('layouts.admin', ['hide_menu' => true])

@section('content')

<header class="orders-header">
    <div class="admin__header mb-0">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin__header__block">
                    <a href="{{route('admin.orders.index')}}" class="btn__admin__return" title="Voltar">
                        <img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}" alt="Seta apontando para esquerda">
                        <h1 class="admin__header__title">PEDIDO
                            #{{$order->id}}
                        </h1>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="order-informations-header">
        <div class="container-fluid d-flex justify-content-between">
            <div class="information-header-list">
                <div class="information-header-item">
                    <img src="{{asset('img/default-assets/icone2.svg')}}" alt="Envelope">
                    <p>{{$order->cliente->nome}}</p>
                </div>
                <div class="information-header-item">
                    <img src="{{asset('img/default-assets/icone2.svg')}}" alt="Envelope">
                    <a href="mailto:{{$order->cliente->email}}">{{$order->cliente->email}}</a>
                </div>
                <div class="information-header-item">
                    <img src="{{asset('img/default-assets/icone2.svg')}}" alt="Envelope">
                    <p>{{formatDateWithoutTime($order->created_at)}}</p>
                </div>
                <div class="information-header-item">
                    <img src="{{asset('img/default-assets/icone2.svg')}}" alt="Envelope">
                    <p>{{$order->cliente->cpf}}</p>
                </div>
                <div class="information-header-item">
                    <img src="{{asset('img/default-assets/icone2.svg')}}" alt="Telefone">
                    <a href="tel:{{$order->cliente->telefone}}" target="_blank">{{$order->cliente->telefone}}</a>
                </div>
            </div>
            <a href="{{route('admin.clients.edit',['id' => $order->cliente->id])}}"><img src="{{asset('img/default-assets/icone2.svg')}}" alt="Link Externo"></a>
        </div>
    </div>
</header>

<div class="container">
    <div class="orders-grid">
        <div class="orders-content">
            @if($order->status == $order::STATUS_ORDER_MADE)
                <div class="orders-status order-made">
                    <div class="position-relative">
                        <div class="order-status-icon active">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text active">
                            <p>Pedido realizado</p>
                            <time>{{formatDateWithoutTime($order->created_at)}}</time>
                        </div>
                    </div>

                    <div class="order-status-separator active"></div>

                    <form action="{{route('admin.orders.update',['order' => $order->id,'status' => 2])}}" method="POST">
                        @csrf
                        @method("PUT")
                        <button class="order-status-progress" type="submit" @if ($order->status !== $order::STATUS_ORDER_MADE ) hidden @endif>
                            faturar
                        </button>
                    </form>

                    <div class="order-status-separator"></div>

                    <div class="position-relative">
                        <div class="order-status-icon">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text">
                            <p>Pagamento confirmado</p>
                        </div>
                    </div>

                    <div class="order-status-separator"></div>
                    <div class="order-status-separator"></div>

                    <div class="position-relative">
                        <div class="order-status-icon">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text">
                            <p>Pedido enviado</p>
                        </div>
                    </div>
                </div>
            @elseif($order->status == $order::STATUS_PAID_ORDER)
                <div class="orders-status order-payment">
                    <div class="position-relative">
                        <div class="order-status-icon active">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text active">
                            <p>Pedido realizado</p>
                            <time>{{formatDateWithoutTime($order->created_at)}}</time>
                        </div>
                    </div>

                    <div class="order-status-separator active"></div>
                    <div class="order-status-separator active"></div>

                    <div class="position-relative">
                        <div class="order-status-icon active">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text active">
                            <p>Pagamento confirmado</p>
                            <time>{{formatDateWithoutTime($order->pago_em)}}</time>
                        </div>
                    </div>

                    <div class="order-status-separator"></div>

                    <form action="{{route('admin.orders.update',['order' => $order->id,'status' => 3])}}" method="POST">
                        @csrf
                        @method("PUT")
                        <button class="order-status-progress" type="submit">
                            enviar
                        </button>
                    </form>
                    <div class="order-status-separator"></div>

                    <div class="position-relative">
                        <div class="order-status-icon">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text">
                            <p>Pedido enviado</p>
                        </div>
                    </div>
                </div>
            @elseif($order->status == $order::STATUS_ORDER_SENT)
                <div class="orders-status order-received">
                    <div class="position-relative">
                        <div class="order-status-icon active">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text active">
                            <p>Pedido realizado</p>
                            <time>{{formatDateWithoutTime($order->created_at)}}</time>
                        </div>
                    </div>

                    <div class="order-status-separator active"></div>

                    <div class="position-relative">
                        <div class="order-status-icon active">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text active">
                            <p>Pagamento confirmado</p>
                            <time>{{formatDateWithoutTime($order->pago_em)}}</time>
                        </div>
                    </div>

                    <div class="order-status-separator active"></div>

                    <div class="position-relative">
                        <div class="order-status-icon active">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text active">
                            <p>Pedido enviado</p>
                            <time>{{formatDateWithoutTime($order->enviado_em)}}</time>
                        </div>
                    </div>
                </div>
            @else
                <div class="orders-status order-error">
                    <div class="position-relative">
                        <div class="order-status-icon canceled">
                            <img src="{{asset('img/default-assets/cabecalho_sacolabranca_icn.svg')}}" alt="Sacola">
                        </div>
                        <div class="order-status-text canceled">
                            <p>Pedido Cancelado</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="orders-status order-information">
                <div class="order-payment-list">
                    <h3>Dados de pagamento</h3>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Forma de Pagamento</p>
                        <strong>{{config('translate.payment.method.'.$order->pagamento->metodo_pagamento)}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Bandeira do Cartão</p>
                        <strong>{{$order->pagamento->bandeira}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Últimos 4 dígitos</p>
                        <strong>{{$order->pagamento->ultimos_digitos}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Parcelas</p>
                        <strong>{{$order->pagamento->parcelas.'x de ' . formatPrice($order->pagamento->valor/$order->pagamento->parcelas)}} {{ textJuros($order->pagamento->juros) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Id Transação</p>
                        <strong>{{$order->pagamento->id_transacao}}</strong>
                    </div>

                    <hr>

                    <h3>Endereço de Cobrança</h3>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Nome</p>
                        <strong>{{$order->cliente->nome}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>CEP</p>
                        <strong>{{$order->endereco_cobranca->cep}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Endereço</p>
                        <strong>{{$order->endereco_cobranca->endereco}}, n° {{$order->endereco_cobranca->numero}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Complemento</p>
                        <strong>{{$order->endereco_cobranca->complemento}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Bairro</p>
                        <strong>{{$order->endereco_cobranca->bairro}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Cidade</p>
                        <strong>{{$order->endereco_cobranca->cidade}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p class="mr-2">Telefone</p>
                        <strong>{{$order->cliente->telefone}}</strong>
                        {{-- <div class="d-flex">
                            <p class="mr-2">Telefone</p>
                            <strong>{{$order->cliente->telefone}}</strong>
                        </div>
                        <div class="d-flex">
                            <p class="mr-2">Telefone</p>
                            <strong>(11) 98501-5497</strong>
                        </div> --}}
                    </div>
                </div>

                <div class="order-payment-list">
                    <h3>Endereço de entrega</h3>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Nome</p>
                        <strong>{{$order->cliente->nome}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>CEP</p>
                        <strong>{{$order->endereco_entrega->cep}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Endereço</p>
                        <strong>{{$order->endereco_entrega->endereco}}, n° {{$order->endereco_entrega->numero}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Complemento</p>
                        <strong>{{$order->endereco_entrega->complemento}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Bairro</p>
                        <strong>{{$order->endereco_entrega->bairro}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p>Cidade</p>
                        <strong>{{$order->endereco_entrega->cidade}}</strong>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <p class="mr-2">Telefone</p>
                        <strong>{{$order->cliente->telefone}}</strong>
                        {{-- <div class="d-flex">
                            <p class="mr-2">Telefone</p>
                            <strong>{{$order->cliente->telefone}}</strong>
                        </div>
                        <div class="d-flex">
                            <p class="mr-2">Telefone</p>
                            <strong>(11) 98501-5497</strong>
                        </div> --}}
                    </div>

                    <hr>
                </div>
            </div>
        </div>

        <div class="orders-aside">
            <div class="orders-aside-block">
                <h3>Resumo do pedido</h3>
                <div class="orders-aside-table-wrapper custom__table__scrollbar">
                    <table class="table orders-aside-table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Produtos</th>
                                <th>QTD.</th>
                                <th>Preço</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->pedido_produtos as $productOrder)
                                <tr>
                                    <td scope="row"><img src="@if (isset($productOrder->produto->imagens[0]) && isset($productOrder->produto->imagens[0]->source) && !blank($productOrder->produto->imagens[0]->source)) {{asset('img/uploads/products/'.$productOrder->produto->imagens[0]->source)}} @else {{asset('img/uploads/products/produto_placeholder.jpg')}}@endif" alt="Produto"></td>
                                    <td>
                                        {{$productOrder->produto->nome}}
                                        @foreach ($productOrder->produto_combinado->atributos as $atributo)
                                            <small>
                                                @if (!blank($atributo->atributoValor && !blank($atributo->atributoValor->atributo && !blank($atributo->atributoValor->atributo->nome) && !blank($atributo->atributoValor->nome))))
                                                    {{ $atributo->atributoValor->atributo->nome . ': ' . $atributo->atributoValor->nome }}
                                                @endif
                                            </small>
                                        @endforeach
                                    </td>
                                    <td class="font-weight-bold">{{$productOrder->quantidade}}</td>
                                    <td class="font-weight-bold">{{formatPrice($productOrder->produto->preco)}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="order-aside-footer">
                <div class="order-footer-information">
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>SUB-TOTAL</strong>
                        <strong>{{formatPrice($order->preco_produtos)}}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between text-capitalize">
                        <p><span class="text-uppercase">FRETE</span>
                            {{config('translate.order.shipping.' . $order->opcao_frete) . ' ('.$order->previsao_entrega.' dias Úteis)'}}
                        </p>
                        <p>{{formatPrice($order->preco_frete)}}</p>
                    </div>
                </div>
                <div class="d-flex justify-content-between order-footer-price">
                    <p>TOTAL</p>
                    <p>{{formatPrice($order->preco_total)}}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
