<div class="swiper bannerSwiper" style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff">
    <div class="swiper-wrapper">
        @foreach ($banners as $banner)
            <livewire:components.carousel-banner.carousel-item :banner="$banner" :key="$banner->id" />
        @endforeach
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
</div>