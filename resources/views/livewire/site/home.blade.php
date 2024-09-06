<div>
    <a class="btn--whatsapp" href="https://api.whatsapp.com/send/?phone=5511981359366" target="_blank" rel="noopener noreferrer"><img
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
        <h2 class="title-alternative">
            <div class="title-background">
                <div class="container">
                    Encontre sua grama por <span>categoria</span>
                </div>
            </div>
        </h2>
        @livewire('components.categories.categories-list')
    </section>

    {{-- <section class="product-releases separator container">
        <h2 class="title">Confira nossos <span>lançamentos</span></h2>
        <livewire:components.products.home.product-list :realeses="'desc'" :limit="8" :key="'list_products_realeses'" />
    </section> --}}

    <section class="products-featured separator">
        <h2 class="title-alternative">
            <div class="title-background">
                <div class="container">
                    Confira nossos <span>destaques</span>
                </div>
            </div>
        </h2>
        <div class="container">
            <livewire:components.products.home.product-list :relevance="'desc'" :limit="8" :key="'list_products_relevance'" />
        </div>
    </section>

    {{-- <section class="news container" id="news">
        <h2 class="title"><span>Novidades</span></h2>
        @livewire('components.news.news-list', ['limit' => 3])
        <a class="btn btn__cta" href="{{ route('site.post.list') }}">Ver mais</a>
    </section> --}}

    {{-- <section class="instagram container separator" id="instagram">
        <h2 class="title"><span>Siga-nos no instagram</span></h2>
        @livewire('components.instagram.instagram-posts')
    </section> --}}

    {{-- <hr class="separator">  --}}

    <section id="apaixonados" aria-labelledby="apaixonados-por-esporte">
        <div class="container">
            <h2 class="title" id="apaixonados-por-esporte">
                APAIXONADOS POR <span>ESPORTES</span>
            </h2>

            <p>
                Gramados sintéticos são perfeitos para esportes e jogos, pois possuem grande consistência e maciez em sua superfície comparada a grama convencional. 
            </p>

            <p>
                Adicionalmente, quando bem instalada, a superfície provida pela Grama Sintética pode agir na diminuição de machucados para atletas de todos os tipos.
            </p>

            <h3 class="title">
                SIGA-NOS E <span>SAIBA MAIS</span>
            </h3>

            <div class="social-media-wrapper">
                <a href="https://www.instagram.com/multigramasintetica/" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('img/multigrama/socialmedia_insta.svg') }}" alt="">
                </a>

                <a href="https://www.facebook.com/multigramasintetica/" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('img/multigrama/socialmedia_face.svg') }}" alt="">
                </a>

                <a href="https://www.youtube.com/watch?v=mRC78MogErc" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('img/multigrama/socialmedia_youtube.svg') }}" alt="">
                </a>
            </div>
        </div>
    </section>

    <script>
        window.addEventListener("load", (event) => {
            var message = '{{ isset(request()->error) ? request()->error : '' }}';
            if (message && message !== '') {
                window.alert(message);
            }
        });
    </script>
</div>
