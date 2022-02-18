@extends('layouts.admin')

@section('content')

    <header class="admin__header flex space mb-0">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="admin__header__title">Blog</h1>
                <div class="d-flex">
                    <div href="#" class="news__cta">
                        <a class="blog-cta-col active" href="#" title="Visualizar em colunas"><img
                                src="{{ asset('img/default-assets/coluna2_icn.svg') }}" alt="Visualização em colunas"></a>
                        <a class="blog-cta-row" href="#" title="Visualizar em linhas"><img
                                src="{{ asset('img/default-assets/linha_icn.svg') }}" alt="Visualização em colunas"></a>
                    </div>
                    <a href="{{ route('admin.posts.create') }}" class="admin__header__cta-btn ml-3">Criar matéria</a>
                </div>
            </div>
        </div>
    </header>

    <table id="custom-table" class="admin__blog__row">
        <tr class="table-beneath-header">
            <th class="admin__blog__row__content" style="width:160px">Data Criação</th>
            <th class="admin__blog__row__content" style="width:180px">Imagem</th>
            <th class="admin__blog__row__content" style="width:400px">Título</th>
            <th class="admin__blog__row__content">Texto</th>
            <th class="admin__blog__row__content"></th>
            <th class="admin__blog__row__content"></th>
        </tr>
        @if(count($posts) === 0)
            <tr>
                <td colspan="6" class="text-center pt-3">Nenhum blog cadastrado no momento.</td>
            </tr>
        @endif
        @foreach ($posts as $post)
            <tr>
                <td class="admin__blog__row__content">
                    <time pubdate>{{ formatDateWithoutTime($post->created_at) }}</time>
                </td>
                <td class="admin__blog__row__content">
                    <img src="{{ asset(!blank($post->imagem) ? 'img/uploads/posts/' . $post->imagem : 'img/uploads/posts/novidade_placeholder.jpg') }}"
                        alt="Imagem da postagem do blog">
                </td>
                <td class="admin__blog__row__content">
                    <h1>{{ $post->titulo }}</h1>
                </td>
                <td class="admin__blog__row__content">
                    <p>{!! shortString($post->conteudo) !!}</p>
                </td>
                <td class="admin__blog__row__content">
                    <a href="{{ route('admin.posts.edit', ['post' => $post]) }}" title="Editar">
                        <i class="las la-pencil-alt"></i>
                    </a>
                </td>
                <td class="admin__blog__row__content">
                    <form action="{{ route('admin.posts.destroy', ['post' => $post->id]) }}" id="delete-post-{{$post->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <a href="#" class="show-modal-delete-post" title="Excluir" data-post="{{$post->id}}">
                            <i class="las la-trash-alt"></i>
                        </a>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <div class="container-fluid mt-4">
        <div class="admin__news__list">
            @foreach ($posts as $post)
                <label for="adminNewsCheckbox" class="position-relative">
                    <article class="news__item">
                        <div class="news__img__wrapper"><img class="news__img"
                                src="{{ asset(!blank($post->imagem) ? 'img/uploads/posts/' . $post->imagem : 'img/uploads/posts/novidade_placeholder.jpg') }}"
                                alt="Imagem da postagem do blog"></div>
                        <div class="news__description">
                            <h1 class="news__title">{{ $post->titulo }}</h1>
                            <p class="news__text">{!! shortString($post->conteudo) !!}</p>
                            <time class="news__date" pubdate>{{ formatDateWithoutTime($post->created_at) }}</time>
                        </div>
                    </article>

                    <div class="banner-preview-options">
                        <a href="{{ route('admin.posts.edit', ['post' => $post]) }}" title="Editar">
                            <i class="las la-pencil-alt"></i>
                        </a>
                        <form action="{{ route('admin.posts.destroy', ['post' => $post->id]) }}" id="delete-post-{{$post->id}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="show-modal-delete-post" title="Excluir" data-post="{{$post->id}}">
                                <i class="las la-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    
    <!-- Modal -->
    <div class="modal fade" id="deletePostModal" tabindex="-1" role="dialog" aria-labelledby="deletePostModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn__modal-close" data-dismiss="modal" aria-label="Close">
                        <img src="{{asset('img/default-assets/times-solid.svg')}}" alt="Fechar menu">
                    </button>
                </div>
                <div class="modal-body">
                    Você tem certeza que deseja <br><strong>excluir a publicação</strong>?
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="postId" value="">
                    <button type="button" class="btn btn__hollow--dark confirm-delete-post" >Excluir</button>
                    <button type="button" class="btn btn__primary" data-dismiss="modal">Voltar</button>
                </div>
            </div>
        </div>
    </div>

<script>
    $(document).on('click','.show-modal-delete-post',function(){
        var postId = $(this).attr('data-post');
        $('#postId').val(postId);
        $('#deletePostModal').modal('show'); 
    });
    $(document).on('click','.confirm-delete-post',function(){
        var id = $('#postId').val();
        $('#delete-post-'+id).submit();
    });
</script>
@endsection
