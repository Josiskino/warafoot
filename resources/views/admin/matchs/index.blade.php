@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Les matchs</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Les matchs</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            @if ($message = Session::get('success'))
                <div class="row justify-content-center my-3">
                    <div class="col-12">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            @if ($message = Session::get('error'))
            <div class="row justify-content-center my-3">
                <div class="col-12">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $message }}
                        <button type="button" class="close" aria-label="close" data-dismiss="alert">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
            <div class="row mt-2 mb-4 justify-content-center">
                @if ($next_match != null)
                    <div class="col-12 col-lg-6">
                        <h3 class="h3-responsive font-weight-bold font-italic">Prochain match</h3>
                        <div class="card border border-success">
                            <div class="card-body">
                                <p class="font-weight-bolder text-sm text-center d-block d-lg-none">
                                    {{ $next_match->competition_id == null ? 'MATCH SIMPLE' : $next_match->competition->name }}
                                </p>
                                <div class="row justify-content-center">
                                    <div class="col-4 col-md-4 col-xl-4">
                                        <img src="{{ asset('storage/app/public/'.$next_match->teamone_image) }}" alt="{{ $next_match->teamone }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $next_match->teamone }}</p>
                                    </div>
                                    <div class="col-4 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-lg-block" style="font-size: 0.75rem">
                                                {{ $next_match->competition_id == null ? 'MATCH SIMPLE' : $next_match->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-lg-3 py-4">VS</h2>
                                            <p class="mb-lg-1 d-none d-lg-block text-center">{{ $next_match->location }}</p>
                                            <p class="mb-1 mb-lg-0 d-block d-md-none text-sm">{{ $next_match->location }}</p>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-4 col-xl-4">
                                        <img src="{{ asset('storage/app/public/'.$next_match->teamtwo_image) }}" alt="{{ $next_match->teamtwo }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $next_match->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a href="#" class="btn btn-sm btn-success" onclick="event.preventDefault(); document.getElementById('matchInProgressForm').submit();">Définir comme match en cours</a>
                            <form id="matchInProgressForm" action="{{ route('admin.defineMatchInProgress', $next_match->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                            </form>
                        </div>
                    </div>
                @elseif($matchInProgress != null)
                    <div class="col-12 col-lg-6">
                        <h3 class="h3-responsive font-weight-bold font-italic">Match en cours</h3>
                        <div class="card border border-success">
                            <div class="card-body">
                                <p class="font-weight-bolder text-sm text-center d-block d-lg-none">
                                    {{ $matchInProgress->competition_id == null ? 'MATCH SIMPLE' : $matchInProgress->competition->name }}
                                </p>
                                <?php
                                    $but_teamone = $matchInProgress->score->teamone;
                                    $but_teamtwo = $matchInProgress->score->teamtwo;
                                    $but_teamone = intval($but_teamone);
                                    $but_teamtwo = intval($but_teamtwo);
                                ?>
                                <div class="row justify-content-center">
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchInProgress->teamone_image) }}" alt="{{ $matchInProgress->teamone }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchInProgress->teamone }}</p>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamone > $but_teamtwo ? 'text-green' : '' }}">{{ $but_teamone }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-4 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-lg-block" style="font-size: 0.75rem">
                                                {{ $matchInProgress->competition_id == null ? 'MATCH SIMPLE' : $matchInProgress->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-lg-3 py-4">VS</h2>
                                            <p class="mb-lg-1 d-none d-lg-block text-center">{{ $matchInProgress->location }}</p>
                                            <p class="mb-1 mb-lg-0 d-block d-md-none text-sm">{{ $matchInProgress->location }}</p>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamtwo > $but_teamone ? 'text-green' : '' }}">{{ $but_teamtwo }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchInProgress->teamtwo_image) }}" alt="{{ $matchInProgress->teamtwo }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchInProgress->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a href="#!" class="btn btn-sm btn-success mr-2" data-toggle="modal" data-target="#updateMatchScore">Mettre à jour le score</a>
                            <a href="#" class="btn btn-sm btn-warning" onclick="event.preventDefault(); document.getElementById('MatchFinishedForm').submit();">Définir le match terminé</a>
                            <form id="MatchFinishedForm" action="{{ route('admin.defineMatchFinished', $matchInProgress->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                            </form>
                        </div>
                    </div>


                    <div class="modal fade" id="updateMatchScore">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Mettre à jour le score</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="{{ route('admin.updateScore', $matchInProgress->score->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <div class="modal-body">
                                    @if ($matchInProgress != null)
                                        <div class="form-row mb-3">
                                            <div class="col-10">
                                                {{ $matchInProgress->teamone }}
                                            </div>
                                            <div class="col-2">
                                                <input type="text" name="but_teamone" id="but_teamone" class="form-control" value="{{ $matchInProgress->score->teamone }}">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-10">
                                                {{ $matchInProgress->teamtwo }}
                                            </div>
                                            <div class="col-2">
                                                <input type="text" name="but_teamtwo" id="but_teamtwo" class="form-control" value="{{ $matchInProgress->score->teamtwo }}">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer justify-content-between">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                                  <button type="submit" class="btn btn-primary">APLLIQUER</button>
                                </div>
                            </form>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>
                @elseif($matchFinished != null)
                    <div class="col-12 col-lg-6">
                        <h3 class="h3-responsive font-weight-bold font-italic">Match terminé</h3>
                        <div class="card border border-success">
                            <div class="card-body">
                                <p class="font-weight-bolder text-sm text-center d-block d-lg-none">
                                    {{ $matchFinished->competition_id == null ? 'MATCH SIMPLE' : $matchFinished->competition->name }}
                                </p>
                                <?php
                                    $but_teamone = $matchFinished->score->teamone;
                                    $but_teamtwo = $matchFinished->score->teamtwo;
                                    $but_teamone = intval($but_teamone);
                                    $but_teamtwo = intval($but_teamtwo);
                                ?>
                                <div class="row justify-content-center">
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchFinished->teamone_image) }}" alt="{{ $matchFinished->teamone }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchFinished->teamone }}</p>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamone > $but_teamtwo ? 'text-green' : '' }}">{{ $but_teamone }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-4 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-lg-block" style="font-size: 0.75rem">
                                                {{ $matchFinished->competition_id == null ? 'MATCH SIMPLE' : $matchFinished->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-lg-3 py-4">VS</h2>
                                            <p class="mb-lg-1 d-none d-lg-block text-center">{{ $matchFinished->location }}</p>
                                            <p class="mb-1 mb-lg-0 d-block d-md-none text-sm">{{ $matchFinished->location }}</p>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamtwo > $but_teamone ? 'text-green' : '' }}">{{ $but_teamtwo }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchFinished->teamtwo_image) }}" alt="{{ $matchFinished->teamtwo }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchFinished->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                {{-- @if($matchFinished != null)
                    <div class="col-12 col-lg-6">
                        <h3 class="h3-responsive font-weight-bold font-italic">Match terminé</h3>
                        <div class="card border border-success">
                            <div class="card-body">
                                <p class="font-weight-bolder text-sm text-center d-block d-lg-none">
                                    {{ $matchFinished->competition_id == null ? 'MATCH SIMPLE' : $matchFinished->competition->name }}
                                </p>
                                <php
                                    $but_teamone = $matchFinished->score->teamone;
                                    $but_teamtwo = $matchFinished->score->teamtwo;
                                    $but_teamone = intval($but_teamone);
                                    $but_teamtwo = intval($but_teamtwo);
                                ?>
                                <div class="row justify-content-center">
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchFinished->teamone_image) }}" alt="{{ $matchFinished->teamone }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchFinished->teamone }}</p>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamone > $but_teamtwo ? 'text-green' : '' }}">{{ $but_teamone }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-4 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-lg-block" style="font-size: 0.75rem">
                                                {{ $matchFinished->competition_id == null ? 'MATCH SIMPLE' : $matchFinished->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-lg-3 py-4">VS</h2>
                                            <p class="mb-lg-1 d-none d-lg-block text-center">{{ $matchFinished->location }}</p>
                                            <p class="mb-1 mb-lg-0 d-block d-md-none text-sm">{{ $matchFinished->location }}</p>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamtwo > $but_teamone ? 'text-green' : '' }}">{{ $but_teamtwo }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchFinished->teamtwo_image) }}" alt="{{ $matchFinished->teamtwo }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchFinished->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($matchInProgress != null)
                    <div class="col-12 col-lg-6">
                        <h3 class="h3-responsive font-weight-bold font-italic">Match en cours</h3>
                        <div class="card border border-success">
                            <div class="card-body">
                                <p class="font-weight-bolder text-sm text-center d-block d-lg-none">
                                    {{ $matchInProgress->competition_id == null ? 'MATCH SIMPLE' : $matchInProgress->competition->name }}
                                </p>
                                <php
                                    $but_teamone = $matchInProgress->score->teamone;
                                    $but_teamtwo = $matchInProgress->score->teamtwo;
                                    $but_teamone = intval($but_teamone);
                                    $but_teamtwo = intval($but_teamtwo);
                                ?>
                                <div class="row justify-content-center">
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchInProgress->teamone_image) }}" alt="{{ $matchInProgress->teamone }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchInProgress->teamone }}</p>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamone > $but_teamtwo ? 'text-green' : '' }}">{{ $but_teamone }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-4 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-lg-block" style="font-size: 0.75rem">
                                                {{ $matchInProgress->competition_id == null ? 'MATCH SIMPLE' : $matchInProgress->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-lg-3 py-4">VS</h2>
                                            <p class="mb-lg-1 d-none d-lg-block text-center">{{ $matchInProgress->location }}</p>
                                            <p class="mb-1 mb-lg-0 d-block d-md-none text-sm">{{ $matchInProgress->location }}</p>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="d-flex flex-column align-items-center">
                                            <h2 class="my-lg-5 my-4 {{ $but_teamtwo > $but_teamone ? 'text-green' : '' }}">{{ $but_teamtwo }}</h2>
                                        </div>
                                    </div>
                                    <div class="col-3 col-md-3 col-xl-3">
                                        <img src="{{ asset('storage/app/public/'.$matchInProgress->teamtwo_image) }}" alt="{{ $matchInProgress->teamtwo }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $matchInProgress->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a href="#!" class="btn btn-sm btn-success mr-2" data-toggle="modal" data-target="#updateMatchScore">Mettre à jour le score</a>
                            <a href="#" class="btn btn-sm btn-warning" onclick="event.preventDefault(); document.getElementById('MatchFinishedForm').submit();">Définir le match terminé</a>
                            <form id="MatchFinishedForm" action="{{ route('admin.defineMatchFinished', $matchInProgress->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                            </form>
                        </div>
                    </div>


                    <div class="modal fade" id="updateMatchScore">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Mettre à jour le score</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="{{ route('admin.updateScore', $matchInProgress->score->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <div class="modal-body">
                                    @if ($matchInProgress != null)
                                        <div class="form-row mb-3">
                                            <div class="col-10">
                                                {{ $matchInProgress->teamone }}
                                            </div>
                                            <div class="col-2">
                                                <input type="text" name="but_teamone" id="but_teamone" class="form-control" value="{{ $matchInProgress->score->teamone }}">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-10">
                                                {{ $matchInProgress->teamtwo }}
                                            </div>
                                            <div class="col-2">
                                                <input type="text" name="but_teamtwo" id="but_teamtwo" class="form-control" value="{{ $matchInProgress->score->teamtwo }}">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer justify-content-between">
                                  <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                                  <button type="submit" class="btn btn-primary">APLLIQUER</button>
                                </div>
                            </form>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>
                @elseif ($next_match != null)
                    <div class="col-12 col-lg-6">
                        <h3 class="h3-responsive font-weight-bold font-italic">Prochain match</h3>
                        <div class="card border border-success">
                            <div class="card-body">
                                <p class="font-weight-bolder text-sm text-center d-block d-lg-none">
                                    {{ $next_match->competition_id == null ? 'MATCH SIMPLE' : $next_match->competition->name }}
                                </p>
                                <div class="row justify-content-center">
                                    <div class="col-4 col-md-4 col-xl-4">
                                        <img src="{{ asset('storage/app/public/'.$next_match->teamone_image) }}" alt="{{ $next_match->teamone }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $next_match->teamone }}</p>
                                    </div>
                                    <div class="col-4 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-lg-block" style="font-size: 0.75rem">
                                                {{ $next_match->competition_id == null ? 'MATCH SIMPLE' : $next_match->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-lg-3 py-4">VS</h2>
                                            <p class="mb-lg-1 d-none d-lg-block text-center">{{ $next_match->location }}</p>
                                            <p class="mb-1 mb-lg-0 d-block d-md-none text-sm">{{ $next_match->location }}</p>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-4 col-xl-4">
                                        <img src="{{ asset('storage/app/public/'.$next_match->teamtwo_image) }}" alt="{{ $next_match->teamtwo }} LOGO" class="w-100 img-responsive">
                                        <p class="text-md-center font-weight-bold">{{ $next_match->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a href="#" class="btn btn-sm btn-success" onclick="event.preventDefault(); document.getElementById('matchInProgressForm').submit();">Définir comme match en cours</a>
                            <form id="matchInProgressForm" action="{{ route('admin.defineMatchInProgress', $next_match->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                            </form>
                        </div>
                    </div>
                @endif --}}
            </div>
            <!-- prochains matchs -->
            <h3 class="h3-responsive mt-5 mb-1">LES MATCHS A VENIR</h3>
            <div style="border: 2px solid #f00; width: 8rem;" class="mb-4"></div>
            <div class="row mb-5">
                <div class="col-12">
                    <div class="table-responsive-sm table-responsive-md text-nowrap">
                        <table class="table table-striped table-md">
                            <tbody>
                                @forelse ($matches as $matche)
                                    <?php
                                        $month = \Illuminate\Support\Str::substr($matche->date_match, 0, 2);

                                        $month = intval($month);
                                    ?>
                                    <tr class="text-center">
                                        <td width="40%" class="text-left font-italic text-black-50">
                                            {{ \Illuminate\Support\Str::substr($matche->date_match, 3, 2) . ' '}} 
                                            @switch($month)
                                                @case(01)
                                                    Janvier
                                                    @break
                                                @case(02)
                                                    Fevrier
                                                    @break
                                                @case(03)
                                                    Mars
                                                    @break
                                                @case(04)
                                                    Avril
                                                    @break
                                                @case(05)
                                                    Mai
                                                    @break
                                                @case(06)
                                                    Juin
                                                    @break
                                                @case(07)
                                                    Juillet
                                                    @break
                                                @case(8)
                                                    Août
                                                    @break
                                                @case(9)
                                                    Septembre
                                                    @break
                                                @case(10)
                                                    Octobre
                                                    @break
                                                @case(11)
                                                    Novembre
                                                    @break
                                                @case(12)
                                                    Décembre
                                                    @break
                                                @default
                                                    ....
                                            @endswitch
                                            {{ ' ' . \Illuminate\Support\Str::substr($matche->date_match, 6) }}
                                            {{ ' ' }}
                                            @if (\Illuminate\Support\Str::substr($matche->hour_match, -1, 2) == 'AM')
                                                @if (\Illuminate\Support\Str::length($matche->hour_match) == 7)
                                                    {{ \Illuminate\Support\Str::substr($matche->hour_match, 0, 4) }}
                                                @else
                                                    {{ \Illuminate\Support\Str::substr($matche->hour_match, 0, 5) }}
                                                @endif
                                            @else
                                                @if (\Illuminate\Support\Str::length($matche->hour_match) == 7)
                                                    <?php 
                                                        $h = \Illuminate\Support\Str::substr($matche->hour_match, 0, 1);
                                                        $h = intval($h) + 12;
                                                    ?>
                                                    {{ $h . \Illuminate\Support\Str::substr($matche->hour_match, 1, 3) }}
                                                @else
                                                    <?php 
                                                        $h = \Illuminate\Support\Str::substr($matche->hour_match, 0, 2);
                                                        $h = intval($h) + 12;
                                                    ?>
                                                    {{ $h . \Illuminate\Support\Str::substr($matche->hour_match, 2, 3) }}
                                                @endif
                                            @endif
                                        </td>
                                        <td width="25%" class="font-weight-bold text-black">{{ $matche->teamone }}</td>
                                        <td width="10%" class="text-black-50">VS</td>
                                        <td width="25%" class="text-danger font-weight-bold">{{ $matche->teamtwo }}</td>
                                        <td width="20%">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle dropdown-hover dropdown-icon" data-toggle="dropdown">
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                    Action
                                                </button>
                                                <div class="dropdown-menu" role="menu">
                                                    <a class="dropdown-item {{ $next_match != null ? 'disabled' : '' }}" href="#" onclick="event.preventDefault(); document.getElementById('defineCPM').submit();">Définir CPM</a>
                                                    <a class="dropdown-item" href="{{ route('admin.edit_match', $matche->id) }}">Modifier</a>
                                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('deleteMatch').submit();">Supprimer</a>
                                                    <form id="defineCPM" action="{{ route('admin.defineNextMatch', $matche->id) }}" method="post" style="display-none">
                                                        @csrf
                                                        @method('PATCH')
                                                    </form>
                                                    <form id="deleteMatch" action="{{ route('admin.delete_match', $matche->id) }}" method="post" style="display-none">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </div>
                                              </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">Aucun match en attente</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection