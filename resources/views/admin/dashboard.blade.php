@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Tableau de bord</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Tableau de bord</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
      <!-- /.content-header -->
  
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="col-lg-3 col-6">
                <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ count($actualities) }}</h3>

                            <p>{{ count($actualities) > 1 ? 'Actualités' : 'Actualité' }}</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <a href="{{ route('admin.news') }}" class="small-box-footer">Voir les actualités <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                {{-- <div class="col-lg-3 col-6">
                <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><sup style="font-size: 20px"></sup>100</h3>
            
                            <p>Matchs joués</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-ios-football"></i>
                        </div>
                        <a href="#" class="small-box-footer">Voir Plus <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div> --}}
                <!-- ./col -->
                {{-- <div class="col-lg-3 col-6">
                <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>44</h3>
            
                            <p>Débats ouverts</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-ios-paper"></i>
                        </div>
                        <a href="#" class="small-box-footer">Voir Plus <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div> --}}
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $users }}</h3>
            
                            <p>{{ $users > 1 ? 'Membres' : 'Membre' }}</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="{{ route('admin.users') }}" class="small-box-footer">Voir les membres <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <!-- /.row -->
            <!-- Main row -->
            <div class="row">
                <div class="col-12 col-md-12 col-xl-6 mt-4">
                    @if ($next_match != null)
                        <?php
                            $heure = '';

                            if (\Illuminate\Support\Str::substr($next_match->hour_match, -1, 2) == 'AM') {
                                if (\Illuminate\Support\Str::length($next_match->hour_match) == 7) {
                                    $heure = \Illuminate\Support\Str::substr($next_match->hour_match, 0, 4);
                                } else {
                                    $heure = \Illuminate\Support\Str::substr($next_match->hour_match, 0, 5);
                                }
                            } else {
                                if (\Illuminate\Support\Str::length($next_match->hour_match) == 7) {
                                    $heure = \Illuminate\Support\Str::substr($next_match->hour_match, 0, 1);
                                    $heure = intval($heure) + 12;
                                    $heure = strval($heure) . \Illuminate\Support\Str::substr($next_match->hour_match, 1, 3);
                                } else {
                                    $heure = \Illuminate\Support\Str::substr($next_match->hour_match, 0, 2);
                                    $heure = intval($heure) + 12;
                                    $heure = strval($heure) . \Illuminate\Support\Str::substr($next_match->hour_match, 2, 3);
                                }
                            }
                        ?>
                        <h3 class="mb-2 mt-3"><span class="fas fa-arrow-alt-circle-right"></span> MATCH A VENIR</h3>
                        <div class="card">
                            <div class="card-body">
                                <p class="font-weight-bolder text-center d-block d-md-none mb-1 mb-md-0">
                                    {{ $next_match->competition_id == null ? 'MATCH SIMPLE' : $next_match->competition->name }}
                                </p>
                                <p class="mb-1 mb-md-0 text-center d-block d-md-none">
                                    {{ $next_match->location }}
                                </p>
                                <h6 class="d-block d-md-none text-center mb-1 mb-md-0">{{ $heure }}</h6>
                                <div class="row justify-content-center">
                                    <div class="col-3 col-md-3 col-xl-4 matchCardImage">
                                        <img src="{{ asset('storage/app/public/'.$next_match->teamone_image) }}" alt="{{ $next_match->teamone }} LOGO">
                                        <p class="text-center text-lg-left pl-lg-5 font-weight-bold">{{ $next_match->teamone }}</p>
                                    </div>
                                    <div class="col-12 col-md-6 col-xl-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <p class="font-weight-bolder d-none d-md-block" style="font-size: 0.75rem">
                                                {{ $next_match->competition_id == null ? 'MATCH SIMPLE' : $next_match->competition->name }}
                                            </p>
                                            <h2 class="text-danger py-3">VS</h2>
                                            <p class="mb-1 d-none d-md-block">
                                                {{ $next_match->location }}
                                            </p>
                                            <h6 class="d-none d-md-block">{{ $heure }}</h6>
                                        </div>
                                    </div>
                                    <div class="col-3 col-md-3 col-xl-4 matchCardImage">
                                        <img src="{{ asset('storage/app/public/'.$next_match->teamtwo_image) }}" alt="{{ $next_match->teamtwo }} LOGO">
                                        <p class="text-center text-lg-left pl-lg-4 font-weight-bold">{{ $next_match->teamtwo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($matchInProgress != null)
                        <h3 class="h3-responsive font-weight-bold font-italic mb-2 mt-3"><span class="fas fa-arrow-alt-circle-right"></span> Match en cours</h3>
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
                    @elseif($matchFinished != null)
                        <h3 class="h3-responsive font-weight-bold font-italic mb-2 mt-3"><span class="fas fa-arrow-alt-circle-right"></span> Match terminé</h3>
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
                    @else
                        
                    @endif
                </div>
                <div class="col-xl-6 mt-0 mb-5 mt-xl-5 mb-xl-0">
                    <div class="mt-3"></div>
                    <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('assets/images/admin/carousel/1.jpg') }}" class="d-block w-100 img-responsive img-thumbnail" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('assets/images/admin/carousel/2.jpg') }}" class="d-block w-100 img-responsive img-thumbnail" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('assets/images/admin/carousel/3.jpg') }}" class="d-block w-100 img-responsive img-thumbnail" alt="...">
                        </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actualités -->
            @if (count($actualities) > 0)
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-2 mt-3 h3-responsive d-none d-md-block"><span class="fas fa-newspaper"></span> LES DERNIERES ACTUALITES</h3>
                    <h3 class="mb-2 mt-3 h3-responsive text-sm d-block d-md-none"><span class="fas fa-newspaper"></span> LES DERNIERES ACTUALITES</h3>
                    <a href="{{ route('admin.news') }}" class="btn btn-info btn-sm py-lg-2 px-lg-5 mb-2 mt-3 px-4">PLUS D'ACTU <span class="fas fa-chevron-right"></span></a>
                </div>
            @endif
            <div class="row">
                @foreach ($actualities as $actuality)
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="card">
                            <div style="position: relative;">
                                <img src="{{ asset('storage/app/public/'.$actuality->image) }}" alt="image-actualite" class="card-img-top">
                                <div style="position: absolute; bottom:0; left: 10px; background-color: #000; color: #fff; border: 1px solid transparent; padding: 5px 10px;">
                                    {{ \Carbon\Carbon::parse($actuality->created_at)->format('d M, Y') }}
                                </div>
                            </div>
                            <div class="card-body" style="background-color: #fff;">
                                <p class="card-text">
                                    {!! \Illuminate\Support\Str::substr($actuality->content, 0, 150) . '...' !!}
                                </p>
                                <a href="{{ route('admin.show.news', $actuality) }}" class="btn btn-primary rounded btn-sm px-4">Lire Plus <span class="fas fa-plus-circle"></span></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center"></div>
            <!-- /.row (main row) -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection