@extends('layouts.master')
@section('title', 'Devenir membre')

@section('content')
    @include('includes.page-head', ['title' => 'Devenir membre'])

    <section class="block">
        <div class="wrap duo duo-top">
            <h2>Les conditions du centre</h2>
            <div class="prose">
                <p class="lead">Tout joueur admis au centre de formation doit :</p>
                <ul>
                    <li>Être sportif.</li>
                    <li>Être inscrit par un parent ou un tuteur.</li>
                    <li>Avoir l’esprit sportif et réussir à l’école.</li>
                </ul>
                <p>En cas d’échec à l’école, le joueur est mis à l’écart des autres joueurs.</p>
                <p><a class="btn" href="tel:+22890145565">Appeler le centre</a> <a class="link" href="https://wa.me/22890145565?text={{ rawurlencode("Bonjour, j'aimerais inscrire un enfant au centre.") }}">Écrire sur WhatsApp</a></p>
            </div>
        </div>
    </section>
@endsection
