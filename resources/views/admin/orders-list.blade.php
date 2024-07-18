@extends('layouts.admin')

@section('content')
    <header class="admin__header mb-0">
        <div class="d-flex justify-content-between align-items-center w-100 container-fluid px-4">
            <h1 class="admin__header__title">PEDIDOS</h1>
            <div class="search-box ml-5 mr-5">
                <div>
                    <form action="{{ route('admin.orders.index') }}" method="GET">
                        <input type="text" class="search_input" name="search" placeholder="Busque por pedido..."
                            value="{{ request()->search ?? '' }}">
                        <button type="submit">
                            <img src="{{ asset('img/default-assets/busca_icn.svg') }}" width="25" height="25">
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <table id="custom-table">
        <tr>
            <th class="pl-4">PEDIDO</th>
            <th>DATA</th>
            <th>HORÁRIO</th>
            <th>NOME</th>
            <th>STATUS</th>
            <th>VALOR TOTAL</th>
        </tr>
        @if (count($orders) === 0)
            <tr>
                <td colspan="6" class="pt-3 text-center">Nenhum pedido no momento.</td>
            </tr>
        @endif
        @foreach ($orders as $order)
            <tr class="table_row_link" onClick="location.href='{{ route('admin.orders.edit', ['order' => $order->id]) }}';">
                <td class="pl-4">#{{ $order->id }}</td>
                <td>{{ formatDateWithoutTime($order->created_at) }}</td>
                <td>{{ formatHours($order->created_at) }}</td>
                <td>{{ $order->cliente->nome }}</td>
                <td>{{ config('translate.order.status.' . $order->status) }}</td>
                <td>{{ formatPrice($order->preco_total) }}</td>
            </tr>
        @endforeach
    </table>
@endsection
