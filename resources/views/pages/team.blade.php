@extends('layouts.master')
@section('title', 'Équipes')

@php
    $first = $teams->first(function ($team) use ($players) { return $players->where('team_id', $team->id)->isNotEmpty(); }) ?? $teams->first();
@endphp

@section('content')
    @include('includes.page-head', ['title' => 'Nos équipes', 'intro' => trim(preg_replace('/\s+/', ' ', $team_text->texte))])

    <section class="block" data-tabs>
        <div class="wrap">
            <div class="tabs" role="tablist" aria-label="Catégories">
                @foreach ($teams as $team)
                    <button type="button" role="tab" id="onglet-{{ $team->id }}" aria-controls="equipe-{{ $team->id }}" aria-selected="{{ $team->is($first) ? 'true' : 'false' }}" @unless($team->is($first)) tabindex="-1" @endunless>{{ $team->label }}</button>
                @endforeach
            </div>

            @foreach ($teams as $team)
                @php($squad = $players->where('team_id', $team->id))
                <div role="tabpanel" id="equipe-{{ $team->id }}" aria-labelledby="onglet-{{ $team->id }}" @unless($team->is($first)) hidden @endunless>
                    <div class="squad-grid">
                        @forelse ($squad as $player)
                            <button type="button" class="player" data-open="joueur-{{ $player->id }}">
                                <img src="{{ \App\Photo::url($player->image, 480) }}" alt="" loading="lazy">
                                <span class="player-bib">{{ $player->bib }}</span>
                                <span class="player-name">{{ $player->lastname }} {{ $player->firstname }}</span>
                                <span class="player-pos">{{ $player->role }}</span>
                            </button>
                        @empty
                            <p class="lead">L’effectif de cette équipe n’est pas encore publié.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @foreach ($players as $player)
        <dialog class="card" id="joueur-{{ $player->id }}" aria-labelledby="nom-{{ $player->id }}">
            <img data-src="{{ \App\Photo::url($player->image, 900) }}" alt="">
            <div class="card-in">
                <p class="card-bib">{{ $player->bib }}</p>
                <h2 id="nom-{{ $player->id }}">{{ $player->lastname }} {{ $player->firstname }}</h2>
                <dl>
                    <div><dt>Poste</dt><dd>{{ $player->role }}</dd></div>
                    <div><dt>Nationalité</dt><dd>{{ mb_convert_case($player->nationality, MB_CASE_TITLE) }}</dd></div>
                    @if ($player->born)<div><dt>Naissance</dt><dd>{{ $player->born }}</dd></div>@endif
                    @if ($player->taille)<div><dt>Taille</dt><dd>{{ $player->taille }} cm</dd></div>@endif
                    @if ($player->poids)<div><dt>Poids</dt><dd>{{ $player->poids }} kg</dd></div>@endif
                    <div><dt>Matchs joués</dt><dd>{{ $player->matchs_played ?? 0 }}</dd></div>
                    <div><dt>{{ $player->role === 'Gardien' ? 'Buts encaissés' : 'Buts' }}</dt><dd>{{ $player->goals ?? 0 }}</dd></div>
                    <div><dt>Cartons jaunes</dt><dd>{{ $player->yellow_card ?? 0 }}</dd></div>
                    <div><dt>Cartons rouges</dt><dd>{{ $player->red_card ?? 0 }}</dd></div>
                </dl>
                @if (mb_strlen(trim($player->information)) > 3)<p>{{ $player->information }}</p>@endif
                <form method="dialog"><button class="btn btn-line">Fermer</button></form>
            </div>
        </dialog>
    @endforeach

    @include('includes.partners')
@endsection
