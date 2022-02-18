@extends('layouts.admin', ['hide_menu' => true])

@section('content')

<form action="{{route('admin.posts.store')}}" method="POST" id="post-form" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="post_imagem" value="{{isset($post) ? $post->imagem : null}}">
    <input type="hidden" name="id" value="{{isset($post) ? $post->id : null}}">
    <header class="admin__header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin__header__block">
                    <a href="{{route('admin.posts.index')}}" class="btn__admin__return" title="Voltar">
                        <img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}" alt="Seta apontando para esquerda">
                        <h1 class="admin__header__title">Blog</h1>
                    </a>
                </div>
                <div>
                    <button type="submit" id="btn-save" title="Salvar">
                        <img src="{{asset('img/default-assets/disket_banner_icn.svg')}}" alt="Disquete">
                    </button>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container mb-3">
        <div class="row">
            <div class="w-100">
                <div class="file-upload-1920-400 p-0">
                    <div class="drag-image">
                        @if(isset($post) && filled($post->imagem)) 
                            <div class="img-preview" style="display: block; border: none;">
                                <img class="img-thumb-already-preview rounded-0" src="{{asset($post::DIR_UPLOADS_IMAGES.'/'.$post->imagem)}}" alt=""> 
                            </div>
                        @else
                            <div class="img-preview">
                                <label for="banner-categoria" class="d-flex flex-column align-items-center justify-content-center">
                                    <i class="las la-upload"></i>
                                    <div>Arraste um arquivo ou clique para inserir</div>
                                </label>
                            </div>
                        @endif
                        <input type='file' name="imagem" class="choose-file drag-image-input" />
                    </div>
                </div>
                <small class="d-block text-right mt-2">*Tamanho das imagens: <strong>1920x400</strong> / Formatos de arquivo aceitos: .Jpeg .png</small>
            </div>
    
            <div class="w-100 mt-5">
                <div class="form-group mb-5">
                    <label for=" fonte_black_editar">Título*</label>
                    <input type="text" name="titulo" class="form-control mt-1" aria-describedby="emailHelp" value="{{ isset($post) ? $post->titulo : null }}" placeholder="Título..." required>
                    <small class="input__information mt-1">
                        *Tamanho do título: <strong>100</strong> Caracteres
                    </small>
                </div>
                <div class="form-group">
                    <label for="fonte_black_editar" class="mb-2">Texto*</label>
                    <span class="error_field_required" data-valmsg-for="required-text"></span>
                    <textarea type="text" id="summernote" name="conteudo" class="form-control mt-1 summernote__text" aria-describedby="emailHelp">{{ isset($post) ? $post->conteudo : null}}</textarea>
                </div>
            </div>
    
            <script>
                $('#summernote').summernote({
                    placeholder: 'Texto...',
                    tabsize: 1,
                    height: 475,
                    dialogsInBody: false,
                    tooltip: false,
                    toolbar: [
                    ['font', ['bold', 'italic', 'underline', 'fontsize', 'forecolor']],
                    ['para', ['style', 'paragraph', 'ul', 'ol']],
                    ['insert', ['link', 'picture', 'video']],
                    ]
                });

                $('#post-form').on('submit', function(e) {
                    if($('#summernote').summernote('isEmpty')) {
                        $('span[data-valmsg-for="required-text"]').text(" - Preenchimento obrigatório!");
                        e.preventDefault();
                    } else {
                        $('#post-form').submit();
                    }
                })
            </script>
    
        </div>
    </div>
</form>

@endsection
