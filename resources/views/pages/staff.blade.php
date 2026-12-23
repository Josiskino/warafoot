@extends('layouts.master')
@section('title', 'Staff')

@section('content')
    @include('includes.page-head', ['title' => 'Le staff'])

    <section class="block">
        <div class="wrap people">
            @foreach ($staff_members as $member)
                @include('includes.person', ['person' => $member, 'role' => $member->position])
            @endforeach
        </div>
    </section>

    @include('includes.partners')
@endsection
