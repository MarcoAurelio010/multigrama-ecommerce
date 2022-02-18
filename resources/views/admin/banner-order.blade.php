@extends('layouts.admin', ['hide_menu' => true])

@section('content')

<header class="admin__header">
    <div class="container-fluid">
        <div class="admin__header__block">
            <a href="{{ route('admin.banners.index') }}" class="btn__admin__return">
                <img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}" alt="Seta apontando para esquerda">
                <h1 class="admin__header__title">banner principal</h1>
            </a>
        </div>
    </div>
</header>    

<div class="container-fluid banner-preview">
    <div class="banner-preview-grid">
        @foreach ($variations as $variation)
            <form action="{{route('admin.banners.update.variation')}}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{$banner->id}}">
                <input type="hidden" name="variation" value="{{$variation ?? null}}">
                <button type="submit" class="banner-preview-item">
                    <div class="item">   
                        <img src="@if (!blank($banner->imagem)) {{asset('img/uploads/banners/'.$banner->imagem)}} @else {{asset('img/uploads/banners/banner_placeholder.jpg')}} @endif" class="carousel__banner" alt="Imagem do produto">
                        <div class="carousel__wrapper variation{{$variation}}">
                            <h1 class="carousel__title">
                                {!!$banner->texto!!}
                                <p>{{$banner->sub_texto}}</p>
                            </h1>
                            @if($banner->botao)
                                <a class="btn btn__banner" href="{{$banner->link_botao}}">{{$banner->texto_botao}}</a>
                            @endif
                        </div>
                    </div>
                </button>
            </form>
        @endforeach
    </div>
</div>

@endsection