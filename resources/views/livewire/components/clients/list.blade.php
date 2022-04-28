<div>
    <header class="admin__header mb-0">
        <div class="d-flex justify-content-between align-items-center w-100 px-4">
            <div class="admin__header__block">
                <h1 class="admin__header__title">CLIENTES</h1>
            </div>
            <div class="admin__header__flex">
                <div class="search-box">
                    <div>
                        <img src="{{asset('img/default-assets/busca_icn.svg')}}" width="25" height="25">
                        <input type="text" class="search_input" placeholder="Busque por cliente..."  wire:model.debounce.500ms="search">
                    </div>
                </div>
            </div>
        </div>
    </header>

    @if(session()->has('message'))
        <div class="alert alert-danger" role="alert">
            {{session()->get('message')}}
        </div>
    @endif

    <table id="custom-table">
        <tr>
            <th class="pl-4">NOME</th>
            <th>E-MAIL</th>
            <th>TELEFONE</th>
            <th>PEDIDOS</th>
            <th>VALOR TOTAL</th>
        </tr>
        @if(count($clientes) === 0)
            <tr>
                <td colspan="5" class="text-center pt-3">
                    Não há clientes cadastrados no momento.
                </td>
            </tr>
        @endif
        @foreach($clientes as $cliente)
        <tr wire:click="toClientePage({{$cliente->id}})">
            <td class="pl-4">{{ $cliente->nome }}</td>
            <td>{{ $cliente->email }}</td>
            <td>{{ $cliente->telefone }}</td>
            <td>{{ $cliente->pedidos->count() }}</td>
            <td>{{ formatPrice($cliente->pedidos->sum('preco_total')) }}</td>
        </tr>
        @endforeach
    </table>

    {{ $clientes->links() }}
</div>