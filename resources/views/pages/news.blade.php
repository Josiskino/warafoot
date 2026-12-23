@extends('layouts.master')
@section('title', 'Actualités')

@section('content')
    @include('includes.page-head', ['title' => 'Actualités'])

    <section class="block">
        <div class="wrap">
            <div class="news-grid">
                @forelse ($actualities as $actuality)
                    <article class="news">
                        <img src="{{ \App\Photo::url($actuality->image, 480) }}" alt="" loading="lazy">
                        <div>
                            <time datetime="{{ $actuality->created_at->toDateString() }}">{{ $actuality->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time>
                            <h2><a href="{{ route('news.show', $actuality->id) }}">{{ $actuality->title }}</a></h2>
                            <p>{{ $actuality->teaser(150) }}</p>
                            @include('includes.share-button', ['compact' => true])
                        </div>
                    </article>
                @empty
                    <p>Aucune actualité pour le moment.</p>
                @endforelse
            </div>
            {{ $actualities->links('includes.pagination') }}
        </div>
    </section>

    @if ($products->isNotEmpty())
        <section class="block block-sky">
            <div class="wrap">
                <div class="block-head"><h2>Boutique</h2><a class="link" href="{{ route('my-shop') }}">Tous les maillots</a></div>
                <div class="shirts shirts-row">
                    @foreach ($products as $product) @include('includes.product') @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
