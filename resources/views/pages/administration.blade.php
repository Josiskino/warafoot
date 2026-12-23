@extends('layouts.master')
@section('title', 'Administration')

@section('content')
    @include('includes.page-head', ['title' => 'L’administration'])

    <section class="block">
        <div class="wrap people">
            @foreach ($administration_members as $member)
                @include('includes.person', ['person' => $member, 'role' => $member->poste])
            @endforeach
        </div>
    </section>

    @include('includes.partners')
@endsection
