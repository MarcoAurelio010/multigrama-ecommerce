<div class="swiper categorySwiper" style="--swiper-navigation-color: #000; --swiper-pagination-color: #000; --swiper-navigation-size: 22px">
    <div class="swiper-wrapper">
        @foreach ($categories as $category)
        @if($category->parent_id !== null)
            <livewire:components.categories.categories-item :category="$category" :key="$category->id" />
        @endif

        @endforeach
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
