@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Utilisateurs</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Utlisateurs</li>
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
                <!-- <a href="#!" class="btn btn-primary btn-sm mx-2" data-toggle="modal" data-target="#storeRoleModal">Créer un rôle</a> -->
                <a href="{{ route('admin.createUser') }}" class="btn btn-info btn-sm ml-1">Ajouter un utlisateur</a>
            </div>

            <div class="row">
                @if (count($roles) > 0)
                    @foreach ($roles as $role)
                        @if (count($users) > 0)
                            <div class="col-12 mb-5">
                                <center><h5 class="text-center d-inline-flex mb-3 border border-transparent z-depth-1 py-2 px-5">{{ $role->name }}</h5></center>
                                <div class="table-responsive table-responsive-md text-nowrap">
                                    <table class="table table-striped table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Nom et prénoms</th>
                                                <th>Email</th>
                                                <th class="text-center" colspan="2" width="100">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $user)
                                                @if ($user->role_id == $role->id)
                                                    <tr>
                                                        <td>{{ $user->name . ' ' . $user->firstname }}</td>
                                                        <td>{{ $user->email }}</td>
                                                        <td class="text-center">
                                                            <form action="{{ route('admin.deleteUser',$user->id) }}" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer l\'utilisateur {{ $user->name . ' ' . $user->firstname }} ?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="{{ route('admin.showUser', $user->id) }}" class="btn btn-sm btn-info" title="voir l'utilisateur"><span class="fa fa-eye"></span></a>
                                                                <button type="submit" class="btn btn-sm btn-danger my-0" title="supprimer l'utilisateur"><span class="fa fa-trash"></span></button>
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

            <div class="modal fade" id="storeRoleModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Créer un rôle</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.storeRole') }}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="text" name="role_name" id="role_name" class="form-control" placeholder="Nom du rôle" value="{{ old('role_name') }}">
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
        </div>
    </section>
@endsection