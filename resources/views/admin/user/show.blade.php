@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Utlisateur - {{ $user->name . ' ' . $user->firstname }}</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Voir utilisateur</li>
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
            @if ($message = Session::get('error'))
                <div class="row justify-content-center my-4">
                    <div class="col-10 col-md-8">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
            @if ($message = Session::get('success'))
                <div class="row justify-content-center my-4">
                    <div class="col-10 col-md-8">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
            <div class="row my-4">
                <div class="col-12 col-md-4">
                    @if ($user->image == null)
                        <img src="{{ asset('assets/images/avatar-administrateur.png') }}" alt="image de {{ $user->name . ' ' . $user->firstname }}" class="img-fluid img-responsive img-thumbnail">
                    @else
                        <img src="{{ asset('storage/app/public/'.$user->image) }}" alt="image de {{ $user->name . ' ' . $user->firstname }}" class="img-fluid img-responsive img-thumbnail">
                    @endif
                </div>
                <div class="col-12 col-md-8 col-xl-6">
                    <form action="{{ route('admin.updateUser', $user->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <select name="role" id="role" class="form-control" {{ session()->get('id') == $user->id ? '' : 'disabled' }}>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ $role->id == $user->role_id ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="firstname">Prénoms</label>
                                <input type="text" name="firstname" id="firstname" class="form-control" value="{{ $user->firstname }}" {{ session()->get('id') == $user->id ? '' : 'readonly' }}>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="lastname">Nom</label>
                                <input type="text" name="lastname" id="lastname" class="form-control" value="{{ $user->name }}" {{ session()->get('id') == $user->id ? '' : 'readonly' }}>
                            </div>                 
                        </div>
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" {{ session()->get('id') == $user->id ? '' : 'readonly' }}>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="image">Profil</label>
                                <input type="file" name="image" id="image" class="form-control" {{ session()->get('id') == $user->id ? '' : 'readonly' }}>
                            </div>
                        </div>
                        <a href="{{ route('admin.users') }}" class="btn btn-default">RETOUR</a>
                        @if (session()->get('id') == $user->id)
                            <button type="submit" class="btn btn-success">MODIFIER</button>
                            <a href="#!" data-toggle="modal" data-target="#update-password" class="btn btn-warning text-uppercase ml-3 text-white">Modifier le mot de passe</a>
                        @endif
                    </form>
                </div>
                <div class="modal fade show" id="update-password" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Modifier mot de passe</h4>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="{{ route('admin.updatePassword', $user) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="old_password">Ancien:</label>
                                        <input type="password" name="old_password" id="old_password" class="form-control" placeholder="Ancien mot de passe">
                                    </div>
                                    <div class="form-group">
                                        <label for="new_password">Nouveau:</label>
                                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Nouveau mot de passe">
                                    </div>
                                    <div class="form-group">
                                        <label for="new_password_confirmation">Confirmation:</label>
                                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" placeholder="Comfirmer le nouveau mot de passe">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Valider</button>
                                    <button type="button" data-dismiss="modal" class="btn btn-secondary">Annuler</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection