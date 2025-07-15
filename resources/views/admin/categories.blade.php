@extends('layouts.admin', ['hide_menu' => true])

@section('content')

    <form action="{{ route('admin.categories.store', ['id' => isset($category) ? $category->id : null]) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="category_imagem" value="{{ isset($category) ? $category->imagem : null }}">
        <input type="hidden" name="category_imagem_thumb" value="{{ isset($category) ? $category->imagem_thumb : null }}">
        <header class="admin__header space flex">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="admin__header__block">
                        <a href="{{ route('admin.categories.index') }}" class="btn__admin__return" title="Voltar">
                            <img src="{{ asset('img/default-assets/banner_setaesq_icn.svg') }}"
                                alt="Seta apontando para esquerda">
                            <h1 class="admin__header__title">CATEGORIAS</h1>
                        </a>
                    </div>
                    <button type="submit" title="Salvar">
                        <img src="{{ asset('img/default-assets/disket_banner_icn.svg') }}" alt="Disquete">
                    </button>
                </div>
            </div>
        </header>

        <div class="container">
            <div class="d-flex align-items-start category-input-wrapper" style="gap: 32px;">
                <div class="category-input-name" style="min-width: 300px;">
                    <label for="nome">Nome da Categoria</label>
                    <input name="nome" class="form-control mb-2" type="text" placeholder="Nome..."
                        value="{{ isset($category) ? $category->nome : null }}">
                    <small style="margin-top:2px; display:block;">*Tamanho do nome: <strong>20</strong> Caracteres</small>
                </div>
                <div class="category-input-google-category-id" style="min-width: 300px; margin-top: 2px;">
                    <label for="google_category_id" style="margin-bottom: 7px;">Categoria Google</label>
                    <select name="google_category_id" class="form-control" required>
                        <option value="3405" {{ (isset($category) && $category->google_category_id == 3405) ? 'selected' : '' }}>Grama (padrão)
                        </option>
                        <option value="1043" {{ (isset($category) && $category->google_category_id == 1043) ? 'selected' : '' }}>Grama para Golf
                        </option>
                        <option value="1111" {{ (isset($category) && $category->google_category_id == 1111) ? 'selected' : '' }}>
                            Grama para Futebol</option>
                        <option value="1065" {{ (isset($category) && $category->google_category_id == 1065) ? 'selected' : '' }}>
                            Grama para Tênis</option>
                        <option value="703" {{ (isset($category) && $category->google_category_id == 703) ? 'selected' : '' }}>
                            Grama Decorativa/Jardim</option>
                        <option value="6348" {{ (isset($category) && $category->google_category_id == 6348) ? 'selected' : '' }}>
                            Grama para Clubes/Condomínios</option>
                            <option value="2826" {{ (isset($category) && $category->google_category_id == 2826) ? 'selected' : '' }}>
                                Pisos e carpetes
                            </option>
                    </select>
                </div>
                <div class="d-flex flex-column align-items-center" style="min-width: 220px;">
                    <label for="imagem_thumb">Imagem da Categoria:</label>
                    <div class="category-input-image">
                        <div class="drag-image">
                            @if (isset($category) && filled($category->imagem_thumb))
                                <div class="img-preview" style="display: block; border: none;">
                                    <img class="img-thumb-already-preview"
                                        src="{{ asset($category::DIR_UPLOADS_IMAGES . '/' . $category->imagem_thumb) }}"
                                        alt="">
                                </div>
                            @else
                                <div class="img-preview">
                                    <i class="las la-upload"></i>
                                </div>
                            @endif
                            <input type='file' name="imagem_thumb" class="choose-file drag-image-input" required />
                        </div>
                    </div>
                    <small class="align-self-end">*Tamanho da imagem: <strong>150x150</strong></small>
                </div>
            </div>

            <div class="file-upload-1920-400 p-0">
                <div class="drag-image">
                    @if (isset($category) && filled($category->imagem))
                        <div class="img-preview img-preview-category-banner"style="display: block; border: none;">
                            <img class="img-already-preview rounded-0"
                                src="{{ asset($category::DIR_UPLOADS_IMAGES . '/' . $category->imagem) }}" alt="">
                        </div>
                    @else
                        <div class="img-preview img-preview-category-banner">
                            <label for="imagem" class="d-flex flex-column align-items-center justify-content-center">
                                <i class="las la-upload"></i>
                                <div>Arraste um arquivo ou clique para inserir</div>
                            </label>
                        </div>
                    @endif
                    <input type='file' name="imagem" class="choose-file drag-image-input" required />
                </div>
            </div>
            <small class="d-block mt-2 text-right">*Tamanho das imagens: <strong>1920x300</strong> / Formatos de arquivo
                aceitos: .Jpeg .png</small>
        </div>
    </form>
    @if (isset($category))
        <div class="sub-category">
            <form action="{{ route('admin.sub-categories.store') }}" id="form_create_subcategory" method="POST">
                @csrf
                <input type="hidden" name="categoryId" value="{{ $category->id }}">
                <div class="sub-category-header d-flex justify-content-between">
                    <p>sub-categoria</p>
                    <div class="d-flex align-items-center">
                        <input type="text" class="form-control search-category-name mr-4" name="nome"
                            placeholder="Adicionar sub-categoria">
                        <a href="javascript:{}" onclick="document.getElementById('form_create_subcategory').submit();"><i
                                class="las la-plus-square"></i></a>
                    </div>
                </div>
            </form>
            <table id="custom-table">
                <tr class="sub-category-row-fixed">
                    <th style="width: 10%">DATA ADIÇÃO</th>
                    <th style="width: 10%">FOTO PRINCIPAL</th>
                    <th style="width: 10%">FOTO DE FUNDO</th>
                    <th style="width: 5%">ORDEM</th>
                    <th>NOME</th>
                    <th style="width:50px"></th>
                    <th style="width:50px"></th>
                </tr>
                @if (isset($category) && !blank($category->sub_categorias))
                    @foreach ($category->sub_categorias as $subCategory)
                        <tr>
                            <td>{{ formatDateWithoutTime($subCategory->created_at) }}</td>
                            <form action="{{ route('admin.sub-categories.store', ['id' => $subCategory->id]) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="categoryId" value="{{ $category->id }}">
                                <td id="imagem-sub-categoria">
                                    <div class="category-input-image">
                                        <div class="drag-image">
                                            @if (isset($subCategory) && filled($subCategory->imagem_thumb))
                                                <div class="img-preview" style="display: block; border: none;">
                                                    <img class="img-thumb-already-preview"
                                                        src="{{ asset($subCategory::DIR_UPLOADS_IMAGES . '/' . $subCategory->imagem_thumb) }}"
                                                        alt="">
                                                </div>
                                            @else
                                                <div class="img-preview">
                                                    <i class="las la-upload"></i>
                                                </div>
                                            @endif
                                            <input type='file' name="imagem_thumb" class="choose-file drag-image-input" />
                                        </div>
                                    </div>
                                </td>
                                <td id="imagem-de-fundo-subcategoria">
                                    <div class="category-input-image">
                                        <div class="drag-image">
                                            @if (isset($subCategory) && filled($subCategory->imagem))
                                                <div class="img-preview" style="display: block; border: none;">
                                                    <img class="img-thumb-already-preview"
                                                        src="{{ asset($subCategory::DIR_UPLOADS_IMAGES . '/' . $subCategory->imagem) }}"
                                                        alt="">
                                                </div>
                                            @else
                                                <div class="img-preview">
                                                    <i class="las la-upload"></i>
                                                </div>
                                            @endif
                                            <input type='file' name="imagem" class="choose-file drag-image-input" />
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="number" name="ordem" class="form-control" value="{{ $subCategory->ordem }}" min="1">
                                </td>
                                <td>
                                    <input type="text" class="form-control add-category-name" name="nome"
                                        value="{{ $subCategory->nome }}">
                                </td>
                                <td>
                                    <button type="submit"><i class="las la-save"></i></button>
                                </td>
                            </form>
                            <td>
                                <form
                                    action="{{ route('admin.sub-categories.destroy', ['subCategory' => $subCategory->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="categoryId" value="{{ $category->id }}">
                                    <button type="submit"><i class="las la-trash-alt"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </table>
        </div>
    @endif
@endsection
