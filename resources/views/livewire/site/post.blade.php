<div class="container">
    <div class="post-breadcrumb container">
        <a href="{{route('site.post.list')}}">
            <img class="post-breadcrumb-arrow" src="{{asset('img/default-assets/pag_setaesq_icn.svg')}}" alt="Seta apontando para a esquerda">Novidades
        </a>
    </div>

    <div class="post__wrapper">
        <img class="post__wrapper__image" src="{{asset(!empty($post) && !blank($post->imagem)?'img/uploads/posts/'.$post->imagem:'img/uploads/posts/novidade_placeholder.jpg')}}" alt="Banner do post">
        <h1 class="post-title">{{$post->titulo}}</h1>
        {!!$post->conteudo!!}
    </div>
    
    @livewire('components.news.news-list',['limit' => 3, 'idPostInView' => $post->id])

    <a class="btn btn__cta" href="{{route('site.post.list')}}">Ver mais</a>

    <hr class="separator">
</div>