<div class="swiper bannerSwiper" style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff">
    <div class="swiper-wrapper">
        @foreach ($banners as $banner)
            <livewire:components.carousel-banner.carousel-item :banner="$banner" :key="$banner->id" />
        @endforeach
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>

    <div class="banner-text-footer">
        <p class="font-bold">
            A MULTI GRAMA É LÍDER EM VENDA DE GRAMA SINTÉTICA NO BRASIL
        </p>
        <p>
            Escolha e compre agora com conforto, segurança e comodidade.
        </p>
        <a href="#category">
            <img src="{{ asset('img/multigrama/angle-double-down-solid.svg') }}" alt="">
        </a>
    </div>
</div>