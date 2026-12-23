@extends('layouts.master')
@section('title', 'Page introuvable')

@section('content')
    @include('includes.page-head', ['title' => 'Page introuvable', 'intro' => 'Cette page n’existe pas ou a été déplacée.'])
    <section class="block"><div class="wrap"><p><a class="btn" href="{{ route('home') }}">Aller à l’accueil</a> <a class="link" href="{{ route('news') }}">Lire les actualités</a></p></div></section>
@endsection
