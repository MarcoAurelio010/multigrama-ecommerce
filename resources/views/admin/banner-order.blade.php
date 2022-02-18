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
    <div class="owl-carousel owl-carousel--banners">
        @foreach ($variations as $variation)
            <div class="item">   
                <img src="{{asset('img/demo-project/Banner_Calcado_img.jpg')}}" class="carousel__banner" alt="Imagem do produto">
                <div class="carousel__wrapper variation{{$variation}}">
                    <h1 class="carousel__title">Variedade em
                        <strong>Tênis e sapatos</strong>
                    </h1>
                    <form action="{{route('admin.banners.update.variation')}}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{$id ?? null}}">
                        <input type="hidden" name="variation" value="{{$variation ?? null}}">
                        <button class="btn btn__banner" >Clique para escolher</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection