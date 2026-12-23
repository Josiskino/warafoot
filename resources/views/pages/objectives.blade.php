@extends('layouts.master')
@section('title', 'Valeurs et objectifs')

@section('content')
    @include('includes.page-head', ['title' => 'Valeurs et objectifs'])

    <section class="block">
        <div class="wrap duo duo-top">
            <h2>Nos valeurs</h2>
            <div class="prose">
                <p class="lead">Le centre veut construire des adultes responsables. Ses pensionnaires doivent :</p>
                <ul>
                    <li>Apprendre la vie en groupe, respecter les règles du jeu, les éducateurs, les partenaires, les adversaires, les dirigeants et l’arbitre.</li>
                    <li>Apprendre les valeurs humaines : le respect, l’effort, la fidélité, la solidarité et la discipline.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="block block-sky">
        <div class="wrap duo duo-top">
            <h2>Nos objectifs</h2>
            <div class="prose">
                <p class="lead">Le football de haut niveau est très exigeant et ne retient que les meilleurs. Ce niveau technique se développe dans des centres de formation conçus pour cela. Le centre JWSC vise à :</p>
                <ul>
                    <li>Accueillir et former les enfants en suivant les programmes d’enseignement général de l’État, avec un accent particulier sur les pratiques professionnelles du football.</li>
                    <li>Contribuer à la professionnalisation du football au Togo et à la réussite des enfants, en leur offrant un cadre moderne d’apprentissage pour leur ascension et leur intégration sociale.</li>
                </ul>
                <p><a class="btn" href="{{ route('beMember') }}">Devenir membre</a></p>
            </div>
        </div>
    </section>
@endsection
