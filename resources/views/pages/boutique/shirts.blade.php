@extends('layouts.master')
@section('title', 'Boutique')

@section('content')
    @include('includes.page-head', ['title' => 'Boutique', 'intro' => 'Choisissez un maillot, puis passez commande sur WhatsApp ou par téléphone.'])

    <section class="block">
        <div class="wrap">
            <div class="shirts">
                @forelse ($shirts as $product)
                    @include('includes.product')
                @empty
                    <p>Aucun maillot en vente pour le moment.</p>
                @endforelse
            </div>
            {{ $shirts->links('includes.pagination') }}
        </div>
    </section>

    @include('includes.partners')
@endsection
