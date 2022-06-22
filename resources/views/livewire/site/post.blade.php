<div>
    <div class="section__header">
        <img src="{{ asset(!empty($post) && !blank($post->imagem) ? 'img/uploads/posts/' . $post->imagem : 'img/uploads/posts/novidade_placeholder.jpg') }}"
            alt="" class="products__section">
        <h1 class="section__title">novidades</h1>
    
        <a href="{{ route('site.post.list') }}" class="section__arrow">
            <img src="{{ asset('img/default-assets/categoria_setavoltar_icn.svg') }}" alt="Seta apontando para a esquerda">
        </a>
    </div>
    <div class="container">
        <div class="post__wrapper">
            <h1 class="post-title">{{ $post->titulo }}</h1>
            {!! $post->conteudo !!}
        </div>
        @livewire('components.news.news-list', ['limit' => 3, 'idPostInView' => $post->id])
    
        <a class="btn btn__cta" href="{{ route('site.post.list') }}">Ver mais</a>
    
    </div>
    <hr class="separator">
</div>
