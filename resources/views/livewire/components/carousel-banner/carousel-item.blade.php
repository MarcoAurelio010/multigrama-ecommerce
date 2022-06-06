<div class="swiper-slide">
    <img src="{{asset(!blank($banner->imagem)?'img/uploads/banners/'.$banner->imagem:'img/uploads/banners/banner_placeholder.jpg')}}" class="carousel__banner" alt="">
    <div class="carousel__wrapper variation{{$banner->modelo}}" >
        <div class="carousel__title">
            <h1>{!!$banner->texto!!}</h1>
            <p>{{$banner->sub_texto}}</p>
        </div>
        @if($banner->botao)
            <a class="btn btn__banner" href="{{$banner->link_botao}}">{{$banner->texto_botao}}</a>
        @endif
    </div>
</div>