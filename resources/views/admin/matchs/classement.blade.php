@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Classement des matchs</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item"><a href="#">Les matchs</a></li>
                <li class="breadcrumb-item active">Classement des matchs</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    
    <section class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="row justify-content-center my-3">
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

            @if ($message = Session::get('success'))
                <div class="row justify-content-center my-3">
                    <div class="col-10">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="d-flex">
                <a href="#!" class="btn btn-success btn-sm mr-3" data-toggle="modal" data-target="#modal-addTournoi">
                    Ajouter un tournoi
                </a>
                <a href="#!" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-classementAddTeam">
                    Ajouter une équipe
                </a>
            </div>

            <div class="modal fade" id="modal-addTournoi">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Ajouter un tournoi</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.store_tourney') }}" method="post">
                        <div class="modal-body">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="tournoi" id="tournoi" class="form-control" placeholder="Nom du tournoi...">
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-primary">Valider</button>
                        </div>
                    </form>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        
            @foreach ($tourneys as $tourney)
                <div class="row justify-content-center my-4">
                    <div class="col-12">
                        <h5 class="text-center text-uppercase"><strong>{{ $tourney->name }}</strong></h5>
                        <div class="float-right">
                            <a href="#!" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#edit_tournoi{{ $tourney->id }}"><span class="fas fa-edit"></span> Editer le tournoi</a>
                            <a href="{{ route('admin.destroy_tourney', $tourney) }}" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce tournoi ? Tous les classements concernant seront également supprimés.')" title="supprimer le tournoi"><span class="fa fa-trash"></span> Supprimer le tournoi</a>
                        </div>
                    </div>
                </div>
               
                <div class="modal fade" id="edit_tournoi{{ $tourney->id }}">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title">Modifier un tournoi</h4>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <form action="{{ route('admin.update_tourney', $tourney) }}" method="post">
                            <div class="modal-body">
                                @csrf
                                @method('PATCH')
                                <div class="form-group">
                                    <input type="text" name="tournoi" id="tournoi" class="form-control" value="{{ $tourney->name }}">
                                </div>
                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                                <button type="submit" class="btn btn-primary">Valider</button>
                            </div>
                        </form>
                      </div>
                      <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>EQUIPE</th>
                                <th width="150">POINT</th>
                                <th width="150" class="text-center">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rang = 0 ?>
                            @foreach ($tourney->crews()->orderByDesc('point')->get() as $crew)
                                <?php $rang = $rang + 1; ?>
                                <tr class="{{ count($tourney->crews) == $rang ? 'text-danger' : '' }}">
                                    <td>{{ $rang . '. ' . $crew->name }}</td>
                                    <td>{{ $crew->point }}</td>
                                    <td colspan="2" class="text-center">
                                        <a href="#!" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#edit_crew{{ $crew->id }}"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('admin.destroy_crew', [$crew, $tourney]) }}" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette équipe du tournoi ?')"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                                
                                <div class="modal fade" id="edit_crew{{ $crew->id }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Modifier une équipe</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span aria-hidden="true" style="font-size: 0.8rem">Fermer</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('admin.update_crew', $crew) }}" method="post">
                                                <div class="modal-body">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="form-group">
                                                        <select name="tourney_id" id="tourney_id" class="form-control">
                                                            @foreach(\App\Tourney::all() as $item)                                                                                                                         
                                                                <option value="{{ $item->id }}" {{ $item->id == \App\CrewTourney::where([['tourney_id', $item->id], ['crew_id', $crew->id]])->value('tourney_id') ? 'selected' : '' }}>{{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" name="team" id="team" class="form-control" value="{{ $crew->name }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" name="point" id="point" class="form-control" value="{{ $crew->point }}">
                                                    </div>

                                                    <div class="form-group">
                                                        <button type="submit" class="btn btn-sm btn-success">Valider</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach

            <div class="modal fade" id="modal-classementAddTeam">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Ajouter une équipe</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.store_crew') }}" method="post">
                        <div class="modal-body">
                            @csrf
                            <div class="form-group">
                                <select name="tourney_id" id="tourney_id" class="form-control">
                                    @foreach ($tourneys as $tourney)
                                        <option value="{{ $tourney->id }}">{{ $tourney->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" name="team" id="team" class="form-control" placeholder="Nom de l'équipe...">
                            </div>
                            <div class="form-group">
                                <input type="text" name="point" id="point" class="form-control" placeholder="Point...">
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-primary">Valider</button>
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