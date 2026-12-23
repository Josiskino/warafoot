@extends('layouts.app')

@section('content')
     <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Compétitions</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Compétitions</li>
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
            <div class="row justify-content-center mb-5">
                <div class="col-12 col-md-10 col-lg-8">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    <form action="{{ route('admin.storeCompetition') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="col-8">
                                <input type="text" name="competition_name" id="competition_name" class="form-control" placeholder="titre de la compétition...">
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn btn-success">VALIDER</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="table-responsive-sm table-responsive-md text-nowrap">
                        <table class="table table-striped table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Matchs</th>
                                    <th>Matchs en attente</th>
                                    <th>Matchs joués</th>
                                    <th width="100">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($competitions as $competition)
                                    <tr>
                                        <td>{{ $competition->name }}</td>
                                        <td>{{ $competition->matches()->count() }}</td>
                                        <td>{{ $competition->matches()->where('status', 'program')->count() }}</td>
                                        <td>{{ $competition->matches()->where('status', 'Finished')->count() }}</td>
                                        <td class="text-center">
                                            <a href="#!" class="btn btn-sm btn-warning text-white" data-toggle="modal" data-target="#competition{{ $competition->id }}"><i class="fas fa-edit"></i></a>
                                            <a href="#!" class="btn btn-sm btn-danger" onclick="deleteCompetition({{ $competition->id }})"><i class="fas fa-trash-alt"></i></a>
                                            <form action="{{ route('admin.delete_competition', $competition->id) }}" id="deleteCompetition{{ $competition->id }}" style="display: none;" method="POST">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <div class="modal fade show" role="dialog" id="competition{{ $competition->id }}">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Modifier {{ $competition->name }}</h4>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <form action="{{ route('admin.update_competition', $competition->id) }}" method="post">
                                                            <div class="modal-body">
                                                                @csrf
                                                                @method('PATCH')
                                                                <div class="form-group">
                                                                    <input type="text" name="name" id="name" class="form-control" value="{{ $competition->name }}">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-sm btn-success">Valider</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">Aucune compétition n'a été enregistrée</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>   
                </div>
            </div>
        </div>
    </section>
@endsection

@section('admin-js')
    <script>
        function deleteCompetition(id) {
            let result = confirm("Voulez-vous vraiment supprimer cette compétition ?");

            if (result == true) {
                document.getElementById('deleteCompetition' + id).submit();
            }
        }
    </script>
@endsection