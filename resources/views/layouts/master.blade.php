<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | Warafoot @else Warafoot, Jeunesse Wara Sporting Club @endif</title>
    <meta name="theme-color" content="#10204b">
    @include('includes.share')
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
