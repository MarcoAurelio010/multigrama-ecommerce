@extends('layouts.admin')

@section('content')

    <header class="admin__header flex space">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin__header__block">
                    <h1 class="admin__header__title">Variáveis</h1>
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
                <th style="width:120px">Prévia</th>
                <th style="width:20%">Nome</th>
                <th style="width:50%">Hexadecimal/Textura</th>
                <th></th>
                <th style="width:23px"></th>
                <th style="width:23px"></th>
            </tr>
            @foreach ($attribute->values as $value)
                <tr class="variables-table-row">
                    <form action="{{route('admin.attribute-values.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="type" value="{{App\Models\Atributos::TYPE_COLOR}}">
                        <input type="hidden" name="imagem_attr" value="{{$value->imagem}}">
                        <input type="hidden" name="id" value="{{$value->id}}">
                        <td>
                            <div class="table-color-selected" @if(filled($value->imagem)) style="background-image: url({{asset($value::DIR_UPLOADS_IMAGES.'/'.$value->imagem)}})" @elseif(blank($value->imagem) && filled($value->cor_hexa)) style="background-color: #{{$value->cor_hexa}}" @endif>
                            </div>
                        </td>
                        <td>
                            <input class="form-control" type="text" name="nome" value="{{$value->nome}}">
                        </td>
                        @if(!empty($value->cor_hexa))
                            <td>
                                <div class="input-group flex-nowrap" style="width:130px">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text" id="hexadecimal-value">#</span>
                                    </div>
                                    <input class="form-control text-center px-1 hexadecimal" type="text" name="cor_hexa" value="{{$value->cor_hexa}}" aria-label="Username" aria-describedby="hexadecimal-value">
                                </div>
                            </td>
                        @else
                            <td>
                                <div class="input-group">
                                    <div class="custom-file">
                                    <input type="file" class="custom-file-input choose-file color-texture form-control" name="imagem" id="imageUpload" aria-describedby="imageUpload">
                                    @if(!empty($value->imagem))
                                        <label class="custom-file-label" for="imageUpload">{{$value->imagem}}</label>
                                    @else
                                        <label class="custom-file-label" for="imageUpload">Selecione arquivo .jpg ou png. com tamanho de 64x64px...</label>
                                    @endif
                                    </div>
                                </div>
                            </td>
                        @endif
                        <td>

                        </td>
                        <td>
                            <button type="submit" class="variables-table-delete" title="Salvar">
                                <i class="las la-save"></i>
                            </button>
                        </td>
                    </form>
                    <td class="text-right">
                        <form action="{{route('admin.attribute-values.destroy',['attribute_value' => $value->id])}}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button type="submit" class="variables-table-delete" title="Excluir">
                                <i class="las la-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            <form action="{{route('admin.attribute-values.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_atributo" value="{{$attribute->id}}">
                <input type="hidden" name="type" value="{{\App\Models\Atributos::TYPE_COLOR}}">
                <tr class="variables-table-row d-none">
                    <td>
                        <select id="color_type">
                            <option value="cor">Cor</option>
                            <option value="textura">Textura</option>
                        </select>
                    </td>
                    <td>
                        <input class="form-control" type="text" name="nome">
                    </td>
                    <td id="add_hexa">
                        <div class="input-group flex-nowrap" style="width:130px">
                            <div class="input-group-prepend">
                            <span class="input-group-text" id="hexadecimal-value">#</span>
                            </div>
                            <input class="form-control text-center px-1 hexadecimal" type="text" name="cor_hexa" aria-label="Username" aria-describedby="hexadecimal-value">
                        </div>
                    </td>
                    <td id="add_textura" class="d-none">
                        <div class="input-group">
                            <div class="custom-file">
                            <input type="file" class="custom-file-input choose-file color-texture form-control" name="imagem" id="imageUpload" aria-describedby="imageUpload">
                            <label class="custom-file-label" for="imageUpload">Selecione arquivo .jpg ou png. com tamanho de 64x64px...</label>
                            </div>
                        </div>
                    </td>
                    <td>
                    </td>
                    <td class="text-right">
                        <button type="submit" class="variables-table-delete" title="Salvar">
                            <i class="las la-save"></i>
                        </button>
                    </td>
                    <td class="text-right">
                    </td>
                </tr>
            </form>
        </table>
        <button class="variables-btn">Adicionar variável {{$attribute->nome}} <img class="ml-2" src="{{asset('img/default-assets/add_icn.svg')}}" width="15" alt="Mais"></button>
    </div>

@endsection