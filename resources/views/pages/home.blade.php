@extends('layouts.master')

@php
    // The squad picture opens the slideshow, the other uploads follow.
    $slides = $images->sortBy(function ($image) { return $image->id == 3 ? 0 : $image->id; })->values();
    $squads = $teams->map(function ($team) use ($players) {
        $team->squad = $players->where('team_id', $team->id)->sortBy('id')->values();
        return $team;
    });
    // Portraits are JPEG files, PNG uploads are often logos standing in for a missing portrait.
    $cover = function ($team) {
        return $team->squad->first(function ($player) { return preg_match('/\.jpe?g$/i', $player->image); }) ?? $team->squad->first();
    };
    $shop = $products->sortBy(function ($product) { return stripos($product->name, 'wara') === false; });
    $fullSquads = $squads->filter(function ($team) { return $team->squad->isNotEmpty(); })->values();
    $otherSquads = $squads->filter(function ($team) { return $team->squad->isEmpty(); });
    $fixtures = $all_matches->filter(function ($match) { return $match->kickoff && $match->kickoff->isFuture(); })->sortBy('kickoff');
    $rankings = $tourneys->filter(function ($tourney) { return $tourney->crews->isNotEmpty(); });
    $clips = $videos->filter(function ($video) { return $video->youtube_id; })->values();
@endphp

@section('content')
    <section class="hero">
        <div class="slides" data-slides>
            @foreach ($slides as $image)
                <img class="{{ $loop->first ? 'on' : '' }}"
                     @if ($loop->first) src="{{ \App\Photo::url($image->name, 1800) }}" srcset="{{ \App\Photo::srcset($image->name, [900, 1800]) }}" fetchpriority="high"
                     @else data-src="{{ \App\Photo::url($image->name, 1800) }}" data-srcset="{{ \App\Photo::srcset($image->name, [900, 1800]) }}" @endif
                     sizes="100vw" alt="{{ $loop->first ? 'Les joueurs et le staff du JWSC réunis au stade' : '' }}">
            @endforeach
            @if ($slides->count() > 1)
                <button type="button" class="slides-stop" aria-label="Pause du diaporama">Pause</button>
            @endif
        </div>
        <div class="wrap hero-in">
            <h1>Le ballon<br>et l’école</h1>
            <div class="hero-side">
                <p>Jeunesse Wara Sporting Club est un centre de football à but non lucratif, au Togo. Chaque jeune y apprend le jeu et poursuit sa scolarité.</p>
                <p class="hero-go">
                    <a class="btn" href="{{ route('beMember') }}">Devenir membre</a>
                    <a class="link" href="{{ route('team') }}">Voir les équipes</a>
                </p>
            </div>
        </div>
    </section>

    <div id="loadStateMatch" data-url="{{ route('loadStateMatchs') }}">
        @include('pages.stateMatch')
    </div>

    @if ($actualities->isNotEmpty())
        <section class="block">
            <div class="wrap">
                <div class="block-head">
                    <h2>Actualités</h2>
                    <a class="link" href="{{ route('news') }}">Toutes les actualités</a>
                </div>
                <div class="news-lead">
                    @foreach ($actualities as $actuality)
                        <article class="news {{ $loop->first ? 'news-big' : '' }}">
                            <img src="{{ \App\Photo::url($actuality->image, $loop->first ? 900 : 480) }}" alt="" loading="lazy">
                            <div>
                                <time datetime="{{ $actuality->created_at->toDateString() }}">{{ $actuality->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time>
                                <h3><a href="{{ route('news.show', $actuality->id) }}">{{ $actuality->title }}</a></h3>
                                @if ($loop->first)
                                    <p>{{ $actuality->teaser(210) }}</p>
                                @endif
                                @include('includes.share-button', ['compact' => true])
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($teams->isNotEmpty())
        <section class="block block-sky">
            <div class="wrap">
                <div class="block-head">
                    <h2>Nos équipes</h2>
                    <a class="link" href="{{ route('team') }}">Tous les joueurs</a>
                </div>
                <div class="squads">
                    @foreach ($fullSquads as $team)
                        <a class="squad" href="{{ route('team') }}#equipe-{{ $team->id }}">
                            <img src="{{ \App\Photo::url($cover($team)->image, 480) }}" alt="" loading="lazy">
                            <span class="squad-name">{{ $team->label }}</span>
                            <span class="squad-count">{{ $team->squad->count() }} joueurs</span>
                        </a>
                    @endforeach
                </div>
                @if ($otherSquads->isNotEmpty())
                    <p class="squads-more">Le centre compte aussi les équipes {{ $otherSquads->pluck('label')->join(', ', ' et ') }}.</p>
                @endif
            </div>
        </section>
    @endif

    <section class="block">
        <div class="wrap deal">
            <div>
                <h2>Ici, l’école compte autant que le terrain</h2>
                <p class="lead">Pour rejoindre le centre, un joueur doit remplir trois conditions.</p>
                <ul class="deal-list">
                    <li>Être sportif.</li>
                    <li>Être inscrit par un parent ou un tuteur.</li>
                    <li>Avoir l’esprit sportif et réussir à l’école.</li>
                </ul>
                <p>En cas d’échec scolaire, le joueur est mis à l’écart du groupe.</p>
                <p class="deal-go"><a class="btn" href="{{ route('beMember') }}">Devenir membre</a> <a class="link" href="{{ route('objectives') }}">Nos valeurs et objectifs</a></p>
            </div>
            @if ($training_programs->isNotEmpty())
                <div class="week">
                    <h3>La semaine d’entraînement</h3>
                    <ol>
                        @foreach ($training_programs as $program)
                            @php($rest = \Illuminate\Support\Str::contains(mb_strtoupper($program->name), "PAS D'ACTIVIT"))
                            <li class="{{ $rest ? 'is-rest' : '' }}">
                                <b>{{ $program->day }}</b>
                                <span>{{ $program->name }}</span>
                                <time>{{ $rest ? 'Repos' : str_replace(' - ', ' à ', $program->hour) }}</time>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>
    </section>

    @if ($fixtures->isNotEmpty() || $rankings->isNotEmpty())
        <section class="block block-sky">
            <div class="wrap">
                @if ($fixtures->isNotEmpty())
                    <h2>Prochains matchs</h2>
                    <ul class="fixtures">
                        @foreach ($fixtures as $match)
                            <li>
                                <time datetime="{{ $match->kickoff->toIso8601String() }}">{{ $match->kickoff->isoFormat('D MMMM, HH[h]mm') }}</time>
                                <b>{{ $match->teamone }} – {{ $match->teamtwo }}</b>
                                <span>{{ optional($match->competition)->name ?? 'Match simple' }}, {{ $match->location }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @foreach ($rankings as $tourney)
                    <h2>Classement</h2>
                    <table class="rank">
                        <caption>{{ $tourney->name }}</caption>
                        <thead><tr><th scope="col">Équipe</th><th scope="col">Points</th></tr></thead>
                        <tbody>
                            @foreach ($tourney->crews->sortByDesc(function ($crew) { return (int) $crew->point; }) as $crew)
                                <tr><td>{{ $loop->iteration }}. {{ $crew->name }}</td><td>{{ $crew->point }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            </div>
        </section>
    @endif

    @if ($galerie_photos->isNotEmpty())
        <section class="block block-flush">
            <div class="wrap block-head">
                <h2>Sur le terrain</h2>
                <a class="link" href="{{ route('gallery') }}">Toute la galerie</a>
            </div>
            <div class="mosaic" data-gallery tabindex="0" role="region" aria-label="Photos de la galerie">
                @foreach ($galerie_photos as $photo)
                    <a href="{{ \App\Photo::url($photo->name, 1800) }}"><img src="{{ \App\Photo::url($photo->name, 900) }}" alt="Photo {{ $loop->iteration }} de la galerie" loading="lazy"></a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($clips->isNotEmpty())
        <section class="block" data-clips hidden>
            <div class="wrap">
                <h2>En vidéo</h2>
                <div class="clips">
                    @foreach ($clips as $video)
                        <article class="clip" hidden>
                            <button type="button" data-video="{{ $video->youtube_id }}" aria-label="Lire la vidéo : {{ $video->title }}">
                                <img src="https://i.ytimg.com/vi/{{ $video->youtube_id }}/hqdefault.jpg" alt="">
                                <span aria-hidden="true"></span>
                            </button>
                            <h3>{{ $video->title }}</h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="block block-sky">
            <div class="wrap">
                <div class="block-head">
                    <h2>Boutique</h2>
                    <a class="link" href="{{ route('my-shop') }}">Tous les maillots</a>
                </div>
                <div class="shirts shirts-row">
                    @foreach ($shop as $product)
                        @include('includes.product')
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('includes.partners')
@endsection
