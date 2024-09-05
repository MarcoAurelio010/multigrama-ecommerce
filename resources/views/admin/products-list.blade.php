@extends('layouts.admin')

@section('content')
    <header class="admin__header mb-0">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin__header__block">
                    <h1 class="admin__header__title">PRODUTOS</h1>
                </div>
                <div class="d-flex align-items-center">
                    {{-- <a href="#" class="mr-5">
                    <img src="{{asset('img/default-assets/icone1.svg')}}" width="20" height="20">
                </a>
                <a href="#">
                    <img src="{{asset('img/default-assets/icone2.svg')}}" width="20" height="20">
                </a> --}}
                    <div class="search-box ml-5 mr-5">
                        <div>
                            <form action="{{ route('admin.products.index') }}" method="GET">
                                <input type="text" class="search_input" name="search" placeholder="Busque por produto..."
                                    value="{{ request()->search ?? '' }}">
                                <button type="submit">
                                    <img src="{{ asset('img/default-assets/busca_icn.svg') }}" width="25"
                                        height="25">
                                </button>
                            </form>
                        </div>
                    </div>
                    <a href="{{ route('admin.products.create') }}" class="admin__header__cta-btn">
                        CRIAR PRODUTO
                    </a>
                </div>
            </div>
        </div>
    </header>

    <table id="custom-table">
        <tr class="table-beneath-header">
            <th style="width:150px">DATA ADIÇÃO</th>
            <th>NOME</th>
            <th>DESCRIÇÃO</th>
            <th class="text-center">CATEGORIA</th>
            <th>STATUS</th>
        </tr>
        @if (count($products) === 0)
            <tr>
                <td colspan="5" class="pt-3 text-center">Nenhum produto cadastrado no momento.</td>
            </tr>
        @endif
        @foreach ($products as $product)
            <tr class="table_row_link"
                onClick="location.href='{{ route('admin.products.edit', ['product' => $product->id]) }}';">
                <td>{{ formatDateWithoutTime($product->created_at) }}</td>
                <td>{{ $product->nome }}</td>
                <td>{!! shortString($product->detalhes) !!}</td>
                <td class="text-center">
                    @if (!empty($product->categorias->first()))
                        {{ $product->categorias->first()->nome }}
                    @endif
                </td>
                <td>{{ $product->status === \App\Models\Produtos::STATUS_ACTIVE ? __('Ativo') : __('Inativo') }}</td>
            </tr>
        @endforeach
    </table>
@endsection
