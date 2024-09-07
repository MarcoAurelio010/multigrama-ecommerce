<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="{{ asset('img/multigrama/favicon.jpg') }}" type="image/x-icon">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/mask.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}" defer></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/root.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

    @livewireStyles
</head>

<body>
    @if (empty($hide_menu))
        <nav class="admin__navbar">
            <ul class="admin__navbar__list">
                <div>
                    <li class="admin__navbar__item d-flex align-items-center li__admin__logo">
                        <img src="{{ asset('img/multigrama/footer_logo_white.png') }}" class="admin__logo" alt="Logo">
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin')) active @endif"
                        id="home_lateral_menu">
                        <a href="{{ route('admin.dashboard') }}">
                            <img src="{{ asset('img/default-assets/house_icn.svg') }}" width="16" height="16"
                                alt="Casa">
                            Home
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/banners*')) active @endif"
                        id="banners_lateral_menu">
                        <a href="{{ route('admin.banners.index') }}">
                            <img src="{{ asset('img/default-assets/menu_banner_icn.svg') }}" width="16"
                                height="16" alt="Paisagem">
                            Banner Principal
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/posts*')) active @endif"
                        id="posts_lateral_menu">
                        <a href="{{ route('admin.posts.index') }}">
                            <img src="{{ asset('img/default-assets/menu_blog_icn.svg') }}" width="16"
                                height="16" alt="Revista">
                            Blog
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/products*')) active @endif"
                        id="products_lateral_menu">
                        <a href="{{ route('admin.products.index') }}">
                            <img src="{{ asset('img/default-assets/menu_produtos_icn.svg') }}" width="16"
                                height="16" alt="Caixa com um produto">
                            Produtos
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/attributes*')) active @endif"
                        id="attributes_lateral_menu">
                        <a href="{{ route('admin.attributes.edit', 1) }}">
                            <img src="{{ asset('img/default-assets/cabecalho_idaevolta_icn.svg') }}" width="16"
                                height="16" alt="Setas formando quadrado">
                            Variáveis
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/categories*')) active @endif"
                        id="categories_lateral_menu">
                        <a href="{{ route('admin.categories.index') }}">
                            <img src="{{ asset('img/default-assets/menu_categorias_icn.svg') }}" width="16"
                                height="16" alt="Objetos separados">
                            Categorias
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/orders*')) active @endif"
                        id="orders_lateral_menu">
                        <a href="{{ route('admin.orders.index') }}">
                            <img src="{{ asset('img/default-assets/menu_pedidos_icn.svg') }}" width="13"
                                height="16" alt="Sofa">
                            Pedidos
                        </a>
                    </li>
                    <li class="admin__navbar__item @if (Request::is('admin/clients*')) active @endif"
                        id="clients_lateral_menu">
                        <a href="{{ route('admin.clients.index') }}">
                            <img src="{{ asset('img/default-assets/menu_clientes_icn.svg') }}" width="16"
                                height="16" alt="Sofa">
                            Clientes
                        </a>
                    </li>
                </div>
                <div>
                    <li class="admin__navbar__item navbar__item__admin" id="profile_lateral_menu">
                        <a href="{{ route('admin.profile.edit', ['user' => \Auth::user()->id]) }}">
                            <img src="@if (filled(\Auth::user()) && filled(\Auth::user()->imagem)) {{ asset('img/uploads/profile/' . \Auth::user()->imagem) }} @else {{ asset('img/uploads/profile/profile_placeholder.jpg') }} @endif"
                                width="40" height="40" alt="Foto do administrador">
                            {{ \Auth::user()->firstName() }}
                        </a>
                    </li>
                    <li class="admin__navbar__item" id="store_lateral_menu">
                        <a href="{{ route('site.index') }}">
                            <img src="{{ asset('img/default-assets/seta_esq.svg') }}" width="16" alt="">
                            Voltar para Loja
                        </a>
                    </li>
                    <li class="admin__navbar__item">
                        <a href="#" data-toggle="modal" data-target="#confirmExit">
                            <img src="{{ asset('img/default-assets/sair_icn.svg') }}" width="16" height="16"
                                alt="Seta apontando para a direita">
                            Sair
                        </a>
                    </li>
                </div>
            </ul>
        </nav>
    @endif

    <main class="{{ empty($hide_menu) ? 'admin-container' : '' }}">
        {{ isset($slot) ? $slot : '' }}
        @yield('content')
    </main>

    <!-- Modal -->
    <form action="{{ route('logout.admin') }}" class="d-flex" method="POST">
        @csrf
        <div class="modal fade" id="confirmExit" tabindex="-1" role="dialog" aria-labelledby="confirmExitLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="btn__modal-close" data-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('img/default-assets/times-solid.svg') }}" alt="Fechar menu">
                        </button>
                    </div>
                    <div class="modal-body">
                        Você tem certeza que deseja <strong>SAIR</strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn__hollow--dark">Sair</button>
                        <button type="button" class="btn btn__primary" data-dismiss="modal">Voltar</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @if (session()->has('success'))
        <div id="successModal" class="modal feedback-modal success-modal" tabindex="-1" open>
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <i class="las la-check-circle success-modal__icon"></i>
                        <h5 class="modal-title">Success!</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ session()->get('success') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-primary">Confirm</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $('#successModal').modal('show')
        </script>
    @endif

    @if (session()->has('error'))
        <div id="failModal" class="modal feedback-modal fail-modal" tabindex="-1" open>
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <i class="las la-times-circle fail-modal__icon"></i>
                        <h5 class="modal-title">Error!</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ session()->get('error') }}</p>

                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-primary">Confirm</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $('#failModal').modal('show')
        </script>
    @endif
    @livewireScripts
</body>

</html>
