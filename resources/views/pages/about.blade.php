@extends('layouts.master')
@section('title', 'À propos du centre')

@section('content')
    @include('includes.page-head', ['title' => 'À propos du centre'])

    <section class="block">
        <div class="wrap duo">
            <div class="prose">
                <h2>Bienvenue au JWSC</h2>
                <p class="lead">{{ $about_text->texte }}</p>
                <p><a class="btn" href="{{ route('objectives') }}">Nos valeurs et objectifs</a> <a class="link" href="{{ route('staff') }}">Rencontrer le staff</a></p>
            </div>
            <div class="stack">
                @foreach ($images as $image)
                    <img src="{{ \App\Photo::url($image->name, 900) }}" alt="Vie du centre, photo {{ $loop->iteration }}" loading="lazy">
                @endforeach
            </div>
        </div>
    </section>

    @if ($historicals->isNotEmpty())
        <section class="block block-sky">
            <div class="wrap">
                <h2>Historique du centre</h2>
                @unless (\Illuminate\Support\Str::contains($historical_text->texte ?? '', 'Ici sera renseigné'))
                    <p class="lead">{{ $historical_text->texte ?? '' }}</p>
                @endunless
                <div class="history">
                    @foreach ($historicals as $historical)
                        <article>
                            <img src="{{ \App\Photo::url($historical->image, 900) }}" alt="{{ $historical->title }}" loading="lazy">
                            <div>
                                <p class="history-year">{{ substr($historical->date_historique, 6) }}</p>
                                <h3>{{ $historical->title }}</h3>
                                <p>{{ $historical->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('includes.partners')
@endsection
