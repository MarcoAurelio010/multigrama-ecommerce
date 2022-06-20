<div>
    <div class="section__header blog__section">
        <h1 class="section__title">Novidades</h1>

        <a class="section__arrow" href="{{ route('site.post.list') }}">
            <img class="section__arrow__new" src="{{ asset('img/default-assets/categoria_setavoltar_icn.svg') }}"
                alt="Seta apontando para a esquerda">
        </a>
    </div>

    <div class="container">
        @livewire('components.news.news-list', ['paginatePosts' => true])
    </div>

    <hr class="separator">
</div>
