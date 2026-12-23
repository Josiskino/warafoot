@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">EQUIPE</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Equipe</li>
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

            @if ($message = Session::get('success'))
                <div class="row justify-content-center my-3">
                    <div class="col-12 col-md-8">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="d-flex justify-content-end mb-3">
                <a href="#!" class="btn btn-primary btn-sm mx-2" data-toggle="modal" data-target="#storeTeamModal">Créer une équipe</a>
                <a href="#!" class="btn btn-success text-white btn-sm mx-2" data-toggle="modal" data-target="#list_team">Liste des équipes</a>
                <a href="{{ route('admin.createPlayer') }}" class="btn btn-info btn-sm ml-1">Ajouter un joueur</a>
            </div>

            <div class="row justify-content-center my-5">
                <div class="col-12">
                    <div class="border border-transparent z-depth-1">
                        <p class="py-4 px-2">
                            {{ $teamText->texte }}
                        </p>
                        <div class="d-flex justify-content-center py-2">
                            <a href="#!" class="btn btn-outline-primary" data-toggle="modal" data-target="#changeTeamText">Modifier le texte</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @if (count($teams) > 0)
                    @foreach ($teams as $team)
                        @if (count($players) > 0)
                            <div class="col-12 mb-5">
                                <h5 class="text-center mb-3">{{ $team->name }}</h5>
                                <div class="table-responsive table-responsive-md text-nowrap">
                                    <table class="table table-striped table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th width="20">N°</th>
                                                <th>Nom et prénoms</th>
                                                <th>Position</th>
                                                <th>Nationalité</th>
                                                <th class="text-center" colspan="2" width="100">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($players as $player)
                                                @if ($player->team_id == $team->id)
                                                    <tr>
                                                        <td>{{ $player->bib }}</td>
                                                        <td>{{ $player->lastname . ' ' . $player->firstname }}</td>
                                                        <td>{{ $player->position }}</td>
                                                        <td class="text-uppercase">{{ $player->nationality }}</td>
                                                        <td class="text-center">
                                                            <form action="{{ route('admin.deletePlayer', $player->id) }}" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer le joueur {{ $player->lastname . ' ' . $player->firstname }} ?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="{{ route('admin.showPlayer', $player->id) }}" class="btn btn-sm btn-info" title="voir le joueur"><span class="fa fa-eye"></span></a>
                                                                <button type="submit" class="btn btn-sm btn-danger my-0"><span class="fa fa-trash"></span></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <div class="modal fade" id="list_team">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Liste des équipes</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="false" style="font-size: 0.8rem">Fermer</span>
                      </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive-sm table-responsive-md text-nowrap">
                            <table class="table table-striped table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th width="100" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($teams as $team)
                                        <tr>
                                            <td>{{ $team->name }}</td>
                                            <td colspan="2">
                                                <a href="#!" class="btn btn-info btn-sm" data-target="#update_team{{ $team->id }}" data-toggle="modal"><i class="fa fa-edit"></i></a>
                                                <a href="{{ route('admin.deleteTeam', $team) }}" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette équipe ? Tous les joueurs étant dans cette équipe seront immédiatement supprimés également.')"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="update_team{{ $team->id }}">
                                            <div class="modal-dialog">
                                              <div class="modal-content">
                                                <div class="modal-header">
                                                  <h4 class="modal-title">Liste des équipes</h4>
                                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="false" style="font-size: 0.8rem">Fermer</span>
                                                  </button>
                                                </div>
                                                <form action="{{ route('admin.updateTeam', $team) }}" method="post">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <input type="text" name="team_name" id="team_name" class="form-control" value="{{ $team->name }}">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer justify-content-between">
                                                      <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                                                      <button type="submit" class="btn btn-success">MODIFIER</button>
                                                    </div>
                                                </form>
                                              </div>
                                              </div>
                                              <!-- /.modal-content -->
                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            <div class="modal fade" id="storeTeamModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Créer une équipe</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.storeTeam') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="text" name="team_name" id="team_name" class="form-control" placeholder="Nom de l'équipe" value="{{ old('team_name') }}">
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                          <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                          <button type="submit" class="btn btn-success">AJOUTER</button>
                        </div>
                    </form>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>

            <div class="modal fade" id="changeTeamText">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Modifier le texte</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.updateTeamText', $teamText->id) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="form-group">
                                <textarea name="team_text" id="team_text" rows="5" class="form-control">{{ $teamText->texte }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                          <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                          <button type="submit" class="btn btn-primary">Modifier</button>
                        </div>
                    </form>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            
        </div>
    </section>
@endsection