@php($page = $page ?? '')
<header class="top">
    <div class="wrap top-in">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/logos/JWSC LOGO 2-1.png') }}" alt="" width="84" height="84">
            <span><b>Warafoot</b> Jeunesse Wara Sporting Club</span>
        </a>

        <button class="burger" type="button" aria-expanded="false" aria-controls="menu">
            <span class="burger-bars" aria-hidden="true"></span>
            <span class="burger-label">Menu</span>
        </button>

        <nav class="menu" id="menu" aria-label="Menu principal">
            <ul>
                <li><a href="{{ route('home') }}" @if($page == 'home') aria-current="page" @endif>Accueil</a></li>
                <li class="has-sub">
                    <button type="button" class="sub-open {{ $page == 'about' ? 'is-here' : '' }}" aria-expanded="false" aria-controls="menu-academie">Académie</button>
                    <ul class="sub" id="menu-academie">
                        <li><a href="{{ route('about') }}">À propos</a></li>
                        <li><a href="{{ route('objectives') }}">Valeurs et objectifs</a></li>
                        <li><a href="{{ route('staff') }}">Staff</a></li>
                        <li><a href="{{ route('administration') }}">Administration</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('team') }}" @if($page == 'team') aria-current="page" @endif>Équipes</a></li>
                <li><a href="{{ route('gallery') }}" @if($page == 'gallery') aria-current="page" @endif>Galerie</a></li>
                <li><a href="{{ route('news') }}" @if($page == 'actuality') aria-current="page" @endif>Actualités</a></li>
                <li><a href="{{ route('my-shop') }}" @if($page == 'my_store') aria-current="page" @endif>Boutique</a></li>
                <li class="menu-cta"><a class="btn" href="{{ route('beMember') }}">Devenir membre</a></li>
            </ul>
        </nav>
    </div>
</header>
