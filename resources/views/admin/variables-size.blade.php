@extends('layouts.admin', ['hide_menu' => true])

@section('content')

<header class="admin__header flex space">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="admin__header__block">
                <a href="{{route('admin.products.index')}}" class="btn__admin__return" title="Voltar">
                    <img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}" alt="Seta apontando para esquerda">
                    <h1 class="admin__header__title">Variáveis</h1>
                </a>
            </div>
        </div>
    </div>
</header>
    
<div class="container-fluid">
    <ul class="variables-tab">     
        @foreach ($attributes as $key => $attr)
            <li class="variables-tab-item @if($attribute->id === $attr->id) active @endif">
                <a href="{{route('admin.attributes.edit',['attribute' => $attr->id])}}">{{$attr->nome}}</a>
            </li>
        @endforeach
    </ul>
    
    <table class="variables-table w-100">
        <tr>
            <th style="width:96px">Tamanho</th>
            <th style="width:20%">Nome</th>
            <th style="width:23px"></th>
            <th class="width:23px"></th>
        </tr>
        @foreach ($attribute->values as $value)
            <tr class="variables-table-row">
                <form action="{{route('admin.attribute-values.store')}}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="{{App\Models\Atributos::TYPE_SIZE}}">
                    <input type="hidden" name="id" value="{{$value->id}}">
                    <td style="width:96px">
                        <div id="img-preview" class="table-color-selected text-center">{{$value->nome}}</div>
                    </td>
                    <td style="width:20%">
                        <input class="form-control" type="text"  name="nome" value="{{$value->nome}}" required>
                    </td>
                    <td>
                        <button type="submit" class="variables-table-delete" title="Salvar">
                            <i class="las la-save"></i>
                        </button>
                    </td>
                </form>
                <td>
                    <form action="{{route('admin.attribute-values.destroy',['attribute_value' => $value->id])}}" method="POST">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="variables-table-delete">
                            <i class="las la-trash-alt"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        <form action="{{route('admin.attribute-values.store')}}" method="POST">
            @csrf
            <input type="hidden" name="id_atributo" value="{{$attribute->id}}">
            <input type="hidden" name="type" value="{{\App\Models\Atributos::TYPE_SIZE}}">
            <tr class="variables-table-row d-none">
                <td style="width:96px">
                    <div id="img-preview" class="table-color-selected"></div>
                </td>
                <td style="width:20%">
                    <input class="form-control" name="nome" type="text">
                </td>
                <td>
                    <button type="submit" class="variables-table-delete" title="Salvar">
                        <i class="las la-save"></i>
                    </button>
                </td>
                <td></td>
            </tr>
        </form>
    </table>
    <button class="variables-btn">Adicionar variável {{$attribute->nome}} <img class="ml-2" src="{{asset('img/default-assets/add_icn.svg')}}" width="15" alt="Mais"></button>
</div>

@endsection
