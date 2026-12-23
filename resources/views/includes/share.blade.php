{{-- What WhatsApp, Facebook, X or Telegram show when someone shares a link. --}}
@php
    $pages = [
        'about' => 'À propos du centre', 'objectives' => 'Valeurs et objectifs', 'beMember' => 'Devenir membre',
        'staff' => 'Le staff', 'administration' => 'L’administration', 'team' => 'Nos équipes',
        'gallery' => 'Galerie', 'news' => 'Actualités', 'my-shop' => 'Boutique',
    ];
    $article = request()->routeIs('news.show') ? request()->route('actuality') : null;
    $shareTitle = $article ? $article->title : ($pages[optional(request()->route())->getName()] ?? 'Jeunesse Wara Sporting Club');
    $shareText = $article ? $article->teaser(160) : 'Jeunesse Wara Sporting Club, centre de formation de football au Togo : équipes, actualités, matchs, galerie et boutique.';
    $shareImage = $article && $article->image ? route('photo.share', ['path' => $article->image]) : asset('assets/images/partage.jpg');
@endphp
<meta name="description" content="{{ $shareText }}">
    <meta property="og:type" content="{{ $article ? 'article' : 'website' }}">
    <meta property="og:site_name" content="Warafoot">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $shareTitle }}">
    <meta property="og:description" content="{{ $shareText }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
