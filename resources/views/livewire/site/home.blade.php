<div>
    <a class="btn--whatsapp" href="https://api.whatsapp.com/send?phone=5511953084151"><img
            src="{{ asset('img/default-assets/rodape_whatsapp_icn.svg') }}" alt="Whatsapp"></a>

    <section class="hero-banner-wrapper">
        <div class="pre-slider">
            @livewire('components.benefits-slider.benefits')
        </div>

        <div id="carouselBanner" class="carousel slide" data-ride="carousel">
            @livewire('components.carousel-banner.carousel-list')
        </div>
    </section>

    <section id="category">
        <h2 class="title container">Navegue por <span>categoria</span></h2>
        @livewire('components.categories.categories-list')
    </section>

    <section class="container product-releases separator">
        <h2 class="title">Confira nossos <span>lançamentos</span></h2>
        <livewire:components.products.home.product-list :realeses="'desc'" :limit="8" :key="'list_products_realeses'" />
    </section>

    <section class="parallax__separator"></section>

    <section class="container products-featured separator">
        <h2 class="title">Produtos <span>em destaque</span></h2>
        <livewire:components.products.home.product-list :relevance="'desc'" :limit="8" :key="'list_products_relevance'" />
    </section>

    <section class="news container" id="news">
        <h2 class="title"><span>Novidades</span></h2>
        @livewire('components.news.news-list', ['limit' => 3])
        <a class="btn btn__cta" href="{{ route('site.post.list') }}">Ver mais</a>
    </section>

    {{-- <section class="instagram container separator" id="instagram">
        <h2 class="title"><span>Siga-nos no instagram</span></h2>
        @livewire('components.instagram.instagram-posts')
    </section> --}}

    <hr class="separator">

    <script>
        window.addEventListener("load", (event) => {
            var message = '{{ isset(request()->error) ? request()->error : '' }}';
            if (message && message !== '') {
                window.alert(message);
            }
        });
    </script>
</div>
