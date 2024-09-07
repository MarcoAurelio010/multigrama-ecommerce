<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('img/multigrama/favicon.jpg') }}" type="image/x-icon">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="title" content="{{ config('app.name', 'Laravel') }}">
    <meta name="description"
        content='Uma equipe voltada ao "mundo do café" e seus encantos. Direcionada à arte de
        preparar, beber e difundir o café em seus atraentes detalhes. Tanto aos "profissionais" quanto aos "iniciantes"
        . A oferecer-lhes produtos exclusivos, de alta qualidade e requinte.'>

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Multigrama" />
    <meta property="og:url" content="https://multigrama.com.br" />
    <meta property="og:image" content="{{ asset('img/multigrama/banner-principal.jpg') }}" />
    <meta property="og:description" content='Multigrama - Gramados Sintéticos' />
    {{-- <meta name="google-site-verification" content="0aD49HGKlyehNK-DEQfErpVxf1H_pkVQFqeOSwERO2Y" /> --}}

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://use.typekit.net/btn1tva.css">

    <!-- Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/mask.min.js') }}" defer></script>
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js" defer></script>
    <script src="{{ asset('js/site.js') }}" defer></script>

    {{-- LIB PagSeguro --}}
    <script src="https://assets.pagseguro.com.br/checkout-sdk-js/rc/dist/browser/pagseguro.min.js"></script>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/root.css') }}">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-responsive.css') }}">
    @livewireStyles

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-T3H2Q5C9BH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-T3H2Q5C9BH');
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-T3H2Q5C9BH&debug=true"></script>
</head>

<body>
    <a class="btn--whatsapp" href="https://api.whatsapp.com/send/?phone=5511981359366" target="_blank" rel="noopener noreferrer"><img
        src="{{ asset('img/default-assets/rodape_whatsapp_icn.svg') }}" alt="Whatsapp"></a>
        
    <header>
        @livewire('components.header', ['updateCart' => request()->updateCart ? true : false])
    </header>

    <aside>
        @livewire('components.aside-menu.menu-list', ['updateCart' => request()->updateCart ? true : false])
    </aside>

    <main>
        @yield ('content')
        @if (isset($slot))
            {{ $slot }}
        @endif
    </main>

    <footer>
        @livewire('components.footer')
    </footer>

    @livewireScripts

    @livewire('components.aside-menu.menu-modal')
</body>

</html>
