<div class="swiper-slide">
    <a class="category__link" href="{{route('site.porcategoria',['categoryId'=>$category->id])}}">
        <figure class="category__item">
            <img class="category__img" src="{{asset(!blank($category->imagem_thumb)?'img/uploads/categories/'.$category->imagem_thumb:'img/uploads/categories/categoria_thumb_placeholder.jpg')}}" alt="">
            <figcaption class="category__name">
                    {{$category->nome}}
            </figcaption>
        </figure>
    </a>
</div>