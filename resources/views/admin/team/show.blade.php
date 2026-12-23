@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">JOUEUR - {{ $player->lastname . ' ' . $player->firstname }}</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Voir joueur</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="row justify-content-center my-4">
                    <div class="col-10 col-md-8">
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
            <div class="row my-4">
                <div class="col-12 col-md-4">
                    <img src="{{ asset('storage/app/public/'.$player->image) }}" alt="image de {{ $player->lastname . ' ' . $player->firstname }}" class="img-fluid img-responsive img-thumbnail">
                </div>
                <div class="col-12 col-md-8 col-xl-6">
                    <form action="{{ route('admin.updatePlayer', $player->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <select name="team" id="team" class="form-control">
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ $team->id == $player->team_id ? 'selected' : '' }}>{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="firstname">Prénoms</label>
                                <input type="text" name="firstname" id="firstname" class="form-control" value="{{ $player->firstname }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="lastname">Nom</label>
                                <input type="text" name="lastname" id="lastname" class="form-control" value="{{ $player->lastname }}">
                            </div>                 
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-8 mb-3">
                                <label for="position">Position</label>
                                <input type="text" name="position" id="position" class="form-control" value="{{ $player->position }}">
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="bib">Dossard</label>
                                <input type="text" name="bib" id="bib" class="form-control" value="{{ $player->bib }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="birth_date">Date de naissance</label>                                
                                <input type="text" name="birth_date" value="{{ $player->birth_date }}" class="form-control" placeholder="Plage d'âge"/>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="nationality">Nationalité</label>
                                <input type="text" name="nationality" id="nationality" class="form-control text-capitalize" value="{{ $player->nationality }}">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="taille">Taille</label>
                                <input type="text" name="taille" id="taille" class="form-control" value="{{ $player->taille }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="poids">Poids</label>
                                <input type="text" name="poids" id="poids" class="form-control" value="{{ $player->poids }}">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="matchs_played">Matchs joués</label>
                                <input type="text" name="matchs_played" id="matchs_played" class="form-control" value="{{ $player->matchs_played == null ? '0' : $player->matchs_played }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="goals">Buts</label>
                                <input type="text" name="goals" id="goals" class="form-control" value="{{ $player->goals == null ? '0' : $player->goals }}">
                            </div>                 
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="red_card">Carton rouge</label>
                                <input type="text" name="red_card" id="red_card" class="form-control" value="{{ $player->red_card == null ? '0' : $player->red_card }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="yellow_card">Carton jaune</label>
                                <input type="text" name="yellow_card" id="yellow_card" class="form-control" value="{{ $player->yellow_card == null ? '0' : $player->yellow_card }}">
                            </div>                 
                        </div>
                        <div class="form-group">
                            <label for="information">Information</label>
                            <textarea name="information" id="information" class="form-control" rows="5">{{ $player->information }}</textarea>
                        </div>
                        <a href="{{ route('admin.players') }}" class="btn btn-default">RETOUR</a>
                        <button type="submit" class="btn btn-success">MODIFIER</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection