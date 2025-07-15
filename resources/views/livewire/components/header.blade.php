<div class="header">
    <span class="loading_class" wire:loading.delay.longest>
        <i class="las la-spinner la-5x la-spin"></i>
    </span>

    <a href="{{ route('site.index') }}" class="logo">
        <img src="{{ asset('img/multigrama/header_logo.png') }}" alt="Multigrama">
    </a>

    <nav id="nav">
        <button aria-label="Abrir Menu" id="btn-mobile" aria-haspopup="true" aria-controls="menu" aria-expanded="false">
            <span id="hamburger"></span>
        </button>

        {{-- <ul class="content__list" id="menu">
            @foreach ($categories as $category)
                <li class="content__item">
                    <a href="{{ route('site.porcategoria', $category->id) }}">{{ mb_strtoupper($category->nome, 'UTF-8') }}
        </a>
        </li>
        @endforeach

        <li class="content__item">
            <a href="{{ route('site.contact') }}">
                CONTATO
            </a>
        </li>
        </ul> --}}
        <ul class="content__list dropdown" id="menu">
            @foreach ($categories as $category)
            @if ($category->parent_id === null)
            @php
            // Busca subcategorias deste category
            $subCategories = $categories->filter(function($sub) use ($category) {
            return $sub->parent_id === $category->id;
            });
            @endphp
            <li class="content__item">
                @if ($subCategories->count())
                <button type="button" class="dropdown-toggle" id="dropdownMenuButton-{{ $category->id }}"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ mb_strtoupper($category->nome, 'UTF-8') }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton-{{ $category->id }}">
                    @foreach ($subCategories->sortBy('ordem') as $subCategory)
                    <li>
                        <a href="{{ route('site.porcategoria', $subCategory->id) }}">
                            {{ mb_strtoupper($subCategory->nome, 'UTF-8') }}
                        </a>
                    </li>
                    @endforeach
                </ul>
                @else
                <a href="{{ route('site.porcategoria', $category->id) }}">
                    {{ mb_strtoupper($category->nome, 'UTF-8') }}
                </a>
                @endif
            </li>
            @endif
            @endforeach
            <li class="content__item">
                <a href="{{ route('site.contact') }}">CONTATO</a>
            </li>
        </ul>
    </nav>

    <form action="{{ route('site.product.list') }}" method="GET">
        <div class="header__input__wrapper">
            <input class="header__input" type="text" name="search" value="{{ request()->search ?? '' }}"
                placeholder="Buscar Produtos">
            <img class="header__input__icon" src="{{ asset('img/default-assets/menu_lupa_icn.svg') }}"
                alt="Ícone de lupa, para buscar por um produto">
        </div>
    </form>

    <div class="header__account">
        @if (Auth::check())
        <form action="{{ route('logout') }}" id='form-logout' method="POST">
            @csrf
            <div class="dropdown show">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="@if (filled(Auth::user()->imagem)) {{ asset('img/uploads/profile/' . Auth::user()->imagem) }} @else {{ asset('img/default-assets/profile_placeholder.jpg') }} @endif"
                        width="35" height="35" alt="">
                    {{ Auth::user()->firstName() }}
                </a>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                    @if (auth()->user()->isAdmin())
                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Painel
                        Administrativo</a>
                    @else
                    <a class="dropdown-item" href="{{ route('profile.data') }}">Minha
                        conta</a>
                    <a class="dropdown-item" href="{{ route('profile.orders') }}">Pedidos</a>
                    @endif
                    <a class="dropdown-item" href="javascript:{}"
                        onclick="document.getElementById('form-logout').submit();">Sair</a>
                </div>
            </div>
        </form>
        @else
        <i class="las la-user-circle"></i>
        <a href="{{ route('login') }}">Entrar</a>
        @endif
    </div>

    <a class="header__bag">
        <img src="{{ asset('img/default-assets/menu_sacola_icn.svg') }}"
            alt="Ícone de sacola, indicando a quantidade de itens a serem comprados">
        <span class="header__bag__counter">{{ $items_cart }}</span>
    </a>
</div>