@extends('layouts.admin')

@section('content')


<header class="admin__header mb-0">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="admin__header__title">CATEGORIAS</h1>
            <div class="d-flex align-items-center">
                <div class="search-box ml-5 mr-5">
                    <div>
                        <form action="{{route('admin.categories.index')}}" method="GET">
                            <div>
                                <input type="text" class="search_input" name="search" placeholder="Busque por categoria..." value="{{array_key_exists('search',request()->all()) ? request()->search : null}}">
                                <button type="submit">
                                    <img src="{{asset('img/default-assets/busca_icn.svg')}}" width="25" height="25">
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <a href="{{route('admin.categories.create')}}" class="admin__header__cta-btn">
                    CRIAR CATEGORIA
                </a>
            </div>
        </div>
    </div>
</header>

<form action="{{route('admin.categories.multiple.destroy')}}" method="POST">
    @csrf
    @method('DELETE')
    <table id="custom-table">
        <tr class="table-beneath-header">
            <th title="Selecionar tudo" style="width:40px">
                <input class="input-check-all" type="checkbox" id="checknoticias">
            </th>
            <th class="text-center" style="width:200px">DATA CRIAÇÃO</th>
            <th>NOME</th>
            <th class="text-center" style="width:600px">SUB-CATEGORIAS</th>
            <th class="text-right pr-4" title="Excluir" style="width:100px">
                <button type="submit"><img src="{{asset('img/default-assets/lixeira_icn.svg')}}" width="15" alt="Lixeira"></button>
            </th>
        </tr>
        @if(count($categories) === 0)
            <tr>
                <td colspan="4" class="text-center pt-3">Nenhuma categoria cadastrado no momento.</td>
            </tr>
        @endif
        @foreach ($categories as $category)
            <tr>
                <td title="Selecionar">
                    <input type="checkbox" name="ids[]" value="{{$category->id}}">
                </td>
                <td class="text-center">{{formatDateWithoutTime($category->created_at)}}</td>
                <td onClick="location.href='{{route('admin.categories.edit',['category' => $category->id])}}';">
                    {{$category->nome}}
                </td>
                <td class="text-center">{{$category->sub_categorias_count}}</td>
                <td></td>
            </tr>
    @endforeach
    </table>
</form>
@endsection
