@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Entrainement</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Entrainement</li>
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
                <a href="{{ route('admin.createTrainingProgram') }}" class="btn btn-info btn-sm ml-1">Ajouter un programme d'entrainement</a>
            </div>

            <div class="row">
                <div class="col-12 mb-5">
                    <div class="table-responsive table-responsive-md text-nowrap">
                        <table class="table table-striped table-sm table-bordered">
                            <tbody>
                                @foreach ($programs as $program)
                                    <tr>
                                        <td>{{ $program->day }}</td>
                                        <td>{{ $program->hour }}</td>
                                        <td>{{ $program->name }}</td>
                                        <td class="text-uppercase text-center w-25">
                                            <a href="#!" class="btn btn-sm btn-warning text-white" data-toggle="modal" data-target="#updateProgram">Modifier</a>
                                            <a href="{{ route('admin.deleteTraining', $program->id) }}" class="btn btn-sm btn-danger text-white ml-2" onclick="return confirm('Voulez-vous vraiment supprimer l\'entraînement {{ $program->name }} ?')">Supprimer</a>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="updateProgram">
                                        <div class="modal-dialog">
                                          <div class="modal-content">
                                            <div class="modal-header">
                                              <h4 class="modal-title">Modifier le programme</h4>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                              </button>
                                            </div>
                                            <form action="{{ route('admin.updateTrainingProgram', $program->id) }}" method="post">
                                                @csrf
                                                @method('PATCH')
                                                <div class="modal-body">
                                                    <div class="form-group mb-3">
                                                        <input type="text" name="name" id="name" class="form-control" placeholder="Nom de l'exercice" value="{{ $program->name }}">
                                                    </div>
                                                    <div class="form-row mb-3">
                                                        <div class="col-12 col-md-8 mb-3">
                                                            <select name="jour_id" id="jour_id" class="form-control">
                                                                <option value="1" {{ $program->day_id == 1 ? 'selected' : '' }}>Lundi</option>
                                                                <option value="2" {{ $program->day_id == 2 ? 'selected' : '' }}>Mardi</option>
                                                                <option value="3" {{ $program->day_id == 3 ? 'selected' : '' }}>Mercredi</option>
                                                                <option value="4" {{ $program->day_id == 4 ? 'selected' : '' }}>Jeudi</option>
                                                                <option value="5" {{ $program->day_id == 5 ? 'selected' : '' }}>Vendredi</option>
                                                                <option value="6" {{ $program->day_id == 6 ? 'selected' : '' }}>Samedi</option>
                                                                <option value="7" {{ $program->day_id == 7 ? 'selected' : '' }}>Dimanche</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <input type="text" name="hour" id="hour" class="form-control" placeholder="Heure" value="{{ $program->hour }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                  <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                                                  <button type="submit" class="btn btn-success">MODIFIER</button>
                                                </div>
                                            </form>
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
        </div>
    </section>
@endsection