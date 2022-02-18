<div class="swiper-slide">
    <img src="{{asset(!blank($banner->imagem)?'img/uploads/banners/'.$banner->imagem:'img/uploads/banners/banner_placeholder.jpg')}}" class="carousel__banner" alt="">
    <div class="carousel__wrapper variation{{$banner->modelo}}" >
        <h1 class="carousel__title">
            {!!$banner->texto!!}
            <p>{{$banner->sub_texto}}</p>
        </h1>
        @if($banner->botao)
            <a class="btn btn__banner" href="{{$banner->link_botao}}">{{$banner->texto_botao}}</a>
        @endif
    </div>
</div>