<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | Warafoot @else Warafoot, Jeunesse Wara Sporting Club @endif</title>
    <meta name="description" content="@yield('description', 'Jeunesse Wara Sporting Club, centre de formation de football au Togo : équipes, actualités, matchs, galerie et boutique.')">
    <meta name="theme-color" content="#10204b">
    <meta property="og:site_name" content="Warafoot">
    <meta property="og:title" content="@yield('title', 'Jeunesse Wara Sporting Club')">
    <meta property="og:description" content="@yield('description', 'Centre de formation de football au Togo.')">
    <meta property="og:image" content="@yield('image', asset('assets/logos/JWSC LOGO 2-1.png'))">
    <link rel="icon" href="{{ asset('assets/logos/JWSC LOGO 2-1.png') }}">
    <link rel="preload" href="{{ asset('assets/fonts/sofia-sans-extra-condensed.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/wara.css') }}?v={{ @filemtime(base_path('css/wara.css')) }}">
</head>
<body>
    <a class="skip" href="#contenu">Aller au contenu</a>

    @include('includes.navbar')

    <main id="contenu">
        @yield('content')
    </main>

    @include('includes.footer')

    <script src="{{ asset('js/wara.js') }}?v={{ @filemtime(base_path('js/wara.js')) }}" defer></script>
    @yield('extra-js')
</body>
</html>
