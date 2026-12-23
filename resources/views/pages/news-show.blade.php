@extends('layouts.master')
@section('title', $actuality->title)
@section('description', $actuality->teaser(150))
@section('image', asset('storage/app/public/'.$actuality->image))

@php
    $comments = $actuality->actcomments->load('actcomments.user', 'user');
    $total = $comments->count() + $comments->sum(function ($comment) { return $comment->actcomments->count(); });
@endphp

@section('content')
    <article class="story">
        <header class="wrap story-head">
            <p><a class="link" href="{{ route('news') }}">Toutes les actualités</a></p>
            <h1>{{ $actuality->title }}</h1>
            <p class="story-by">Par Eric ADONTUI, le <time datetime="{{ $actuality->created_at->toDateString() }}">{{ $actuality->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time></p>
        </header>
        <div class="wrap story-body">
            <img src="{{ \App\Photo::url($actuality->image, 900) }}" alt="">
            <div class="prose">{!! $actuality->content !!}</div>
        </div>
    </article>

    <section class="block block-sky" id="commentaires">
        <div class="wrap duo duo-top">
            <div>
                <h2>{{ $total === 0 ? 'Aucun commentaire' : $total.' commentaire'.($total > 1 ? 's' : '') }}</h2>
                @foreach ($comments as $comment)
                    @if ($loop->index === 10)
                        <details class="more"><summary class="btn btn-line">Voir les commentaires plus anciens</summary>
                    @endif
                    @include('includes.comment')
                    <div class="note-replies">
                        @foreach ($comment->actcomments as $reply)
                            @include('includes.comment', ['comment' => $reply])
                        @endforeach
                        <details>
                            <summary class="link">Répondre</summary>
                            @include('includes.comment-form', ['action' => route('news.commentsReply.store', $comment), 'field' => 'actcommentReply', 'submit' => 'Répondre'])
                        </details>
                    </div>
                    @if ($loop->last && $loop->count > 10)
                        </details>
                    @endif
                @endforeach
            </div>
            <div class="sticky">
                <h2>Laisser un commentaire</h2>
                @if ($errors->any())
                    <ul class="alert" role="alert">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                @include('includes.comment-form', ['action' => route('news.comments.store', $actuality), 'field' => 'actcomment', 'submit' => 'Publier le commentaire'])
            </div>
        </div>
    </section>

    @if ($products->isNotEmpty())
        <section class="block">
            <div class="wrap">
                <div class="block-head"><h2>Boutique</h2><a class="link" href="{{ route('my-shop') }}">Tous les maillots</a></div>
                <div class="shirts shirts-row">
                    @foreach ($products as $product) @include('includes.product') @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
