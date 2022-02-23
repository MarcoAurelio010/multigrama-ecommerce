<div class="header">
    <a href="{{route('site.index')}}" class="logo"><img src="{{asset('img/kfezinho/logo_colorido_2.svg')}}" alt="Kfezinho, icon"></a>

    <nav id="nav">
        <button aria-label="Abrir Menu" id="btn-mobile" aria-haspopup="true" aria-controls="menu" aria-expanded="false">
            <span id="hamburger"></span>
        </button>

        <ul class="content__list" id="menu">
            @foreach ($categories as $category)
                <li class="content__item"><a href="{{route('site.porcategoria',$category->id)}}">{{mb_strtoupper($category->nome,'UTF-8')}}</a></li>
            @endforeach
        </ul>
    </nav>

    <form action="{{route('site.product.list')}}" method="GET">
        <div class="header__input__wrapper">
            <input class="header__input" type="text" name="search" value="{{request()->search ?? ""}}" placeholder="Buscar Produtos">
            <img class="header__input__icon" src="{{asset('img/default-assets/menu_lupa_icn.svg')}}" alt="Ícone de lupa, para buscar por um produto">
        </div>
    </form>

    <div class="header__account">
        {{-- QUANDO O USUARIO LOGAR, TROCAR O CAMPO "ENTRAR" POR "MINHA CONTA" --}}
        {{-- <i class="las la-user-circle"></i> --}}
        <img src="{{asset('img/default-assets/profile_placeholder.jpg')}}" width="35" height="35" alt="">
        <a href="{{route('login')}}">Entrar</a>
    </div>

    <a class="header__bag">
        <img src="{{asset('img/default-assets/menu_sacola_icn.svg')}}" alt="Ícone de sacola, indicando a quantidade de itens a serem comprados">
        <span class="header__bag__counter">{{$items_cart}}</span>
    </a>
</div>