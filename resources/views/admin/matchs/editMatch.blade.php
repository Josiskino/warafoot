@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Modifier un match</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.matchs') }}">Les matchs</a></li>
                <li class="breadcrumb-item active">Modifier un match</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">

        <div class="container-fluid">
            @if ($errors->any())
                <div class="row justify-content-center my-4">
                    <div class="col-10">
                        <ul class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </ul>
                    </div>
                </div>
            @endif
            <div class="row justify-content-center mt-5">
                <div class="col-12 col-md-10 col-lg-8 z-depth-1" style="border: 1px solid transparent; padding: 3rem 2.5rem 1.5rem;">
                    <form action="{{ route('admin.updateMatch', $matche->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <select name="competition" id="competition" class="form-control">
                                <option value="" {{ $matche->competition_id == null ? 'selected' : '' }}>Match simple</option>
                                @foreach ($competitions as $competition)
                                    <option value="{{ $competition->id }}" {{ $matche->competition_id == $competition->id ? 'selected' : ''}} >{{ $competition->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6">
                                <input type="text" name="teamone" value="{{ $matche->teamone }}" id="teamone" placeholder="Equipe 1" class="form-control">
                            </div>
                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                <input type="file" name="teamone_image" id="teamone_image" placeholder="veuilez choisir votre fichier" class="form-control">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6">
                                <input type="text" name="teamtwo" value="{{ $matche->teamtwo }}" id="teamtwo" placeholder="Equpie 2..." class="form-control">
                            </div>
                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                <input type="file" name="teamtwo_image" id="teamtwo_image" placeholder="veuilez choisir votre fichier" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-12 col-md-6">
                                <div class="input-group date" id="reservationdate" data-target-input="nearest">
                                    <input type="text" name="date_match" value="{{ $matche->date_match }}" class="form-control datetimepicker-input" data-target="#reservationdate" placeholder="Date du match"/>
                                    <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                <div class="input-group date" id="timepicker" data-target-input="nearest">
                                    <input type="text" name="heure_match" value="{{ $matche->hour_match }}" class="form-control datetimepicker-input" data-target="#timepicker" placeholder="Heure du match"/>
                                    <div class="input-group-append" data-target="#timepicker" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="far fa-clock"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group"></div>
                        <div class="form-row">
                            <div class="col-12 col-md-6">
                                <input type="text" name="location" value="{{ $matche->location }}" id="location" class="form-control" placeholder="Lieu du match">
                            </div>
                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                <input type="text" name="price" value="{{ $matche->price }}" id="price" class="form-control" placeholder="Prix du ticket">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-success btn-md">MODIFIER LE MATCH</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection