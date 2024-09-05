@extends('layouts.admin', ['hide_menu' => true])

@section('content')
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="banner_imagem" value="{{ isset($banner) ? $banner->imagem : null }}">
        <input type="hidden" name="id" value="{{ isset($banner) ? $banner->id : null }}">
        <header class="admin__header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="admin__header__block">
                        <a href="{{ route('admin.banners.index') }}" class="btn__admin__return" title="Voltar">
                            <img src="{{ asset('img/default-assets/banner_setaesq_icn.svg') }}"
                                alt="Seta apontando para esquerda">
                            <h1 class="admin__header__title">Banner Principal</h1>
                        </a>
                    </div>
                    <button type="submit" title="Salvar">
                        <img src="{{ asset('img/default-assets/disket_banner_icn.svg') }}" alt="Disquete">
                    </button>
                </div>
            </div>
        </header>

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="file-upload-16-9 p-0">
                        <div class="drag-image">
                            @if (isset($banner) && filled($banner->imagem))
                                <div class="img-preview" style="display: block; border: none;">
                                    <img class="img-thumb-already-preview rounded-0"
                                        src="{{ asset($banner::DIR_UPLOADS_IMAGES . '/' . $banner->imagem) }}"
                                        alt="">
                                </div>
                            @else
                                <div class="img-preview">
                                    <label for="banner-categoria"
                                        class="d-flex flex-column align-items-center justify-content-center">
                                        <i class="las la-upload"></i>
                                        <div>Arraste um arquivo ou clique para inserir</div>
                                    </label>
                                </div>
                            @endif
                            <input type='file' name="imagem" class="choose-file drag-image-input" />
                        </div>
                    </div>
                    <small class="input__information mt-1">
                        *Tamanho do banner: 1920x1080 / Formatos de arquivo aceitos: .Jpeg .png
                    </small>
                </div>

                <div class="col-md-6">
                    <div class="form-group form-title-wrapper">
                        <label for=" fonte_black_editar" class="mb-2">Título</label>
                        <input class="form-control" name="texto" placeholder="Título..." id="bannerTitle"
                            value="{{ isset($banner) ? $banner->texto : null }} " name="text" />
                        <small class="input__information mt-1">
                            *Tamanho do título: <strong>45</strong> Caracteres
                        </small>
                    </div>
                    <div class="form-group">
                        <label for=" fonte_black_editar">Título Destaque</label>
                        <input type="text" name="sub_texto" value="{{ isset($banner) ? $banner->sub_texto : null }}"
                            class="form-control mt-1" aria-describedby="emailHelp" placeholder="Sub-Título...">
                        <small class="input__information mt-1">
                            *Tamanho do sub-título: <strong>60</strong> Caracteres
                        </small>
                    </div>
                    <div class="form-group">
                        <label for=" fonte_black_editar">Botão</label>
                        <input type="text" name="texto_botao" value="{{ isset($banner) ? $banner->texto_botao : null }}"
                            class="form-control mt-1" aria-describedby="emailHelp" placeholder="Texto...">
                        <small class="input__information mt-1">
                            *Tamanho do botão: <strong>30</strong> Caracteres
                        </small>
                    </div>
                    <div class="form-group">
                        <label for=" fonte_black_editar">Link do botão</label>
                        <input type="text" name="link_botao" value="{{ isset($banner) ? $banner->link_botao : null }}"
                            class="form-control mt-1" aria-describedby="emailHelp" placeholder="Link...">
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- <script>
    $('#bannerTitle').summernote({
        placeholder: 'Título...',
        tabsize: 1,
        maxHeight: 41,
        dialogsInBody: false,
        tooltip: false,
        toolbar: [
        ['font', ['bold', 'italic', 'underline']],
        ]
    });
</script> --}}
@endsection
