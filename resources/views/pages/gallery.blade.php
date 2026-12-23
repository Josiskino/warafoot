@extends('layouts.master')
@section('title', 'Galerie')

@section('content')
    @include('includes.page-head', ['title' => 'Galerie'])

    <section class="block">
        <div class="wrap">
            <div class="wall" data-gallery>
                @forelse ($galerie_photos as $photo)
                    <a href="{{ \App\Photo::url($photo->name, 1800) }}"><img src="{{ \App\Photo::url($photo->name, 480) }}" alt="Photo {{ $loop->iteration }} de la galerie" loading="lazy"></a>
                @empty
                    <p>Aucune photo pour le moment.</p>
                @endforelse
            </div>
        </div>
    </section>

    @include('includes.partners')
@endsection
