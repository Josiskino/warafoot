@extends('layouts.app')

@section('content')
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
                <li class="breadcrumb-item active">Entrainement - Ajout</li>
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

        <div class="row justify-content-center my-4">
            <div class="col-12 col-md-10 col-lg-8">
                <form action="{{ route('admin.storeTrainingProgram') }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <input type="text" name="name" id="name" class="form-control" placeholder="Nom de l'exercice" value="{{ old('name') }}">
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-12 col-md-8 mb-3">
                            <select name="jour_id" id="jour_id" class="form-control">
                                <option value="1">Lundi</option>
                                <option value="2">Mardi</option>
                                <option value="3">Mercredi</option>
                                <option value="4">Jeudi</option>
                                <option value="5">Vendredi</option>
                                <option value="6">Samedi</option>
                                <option value="7">Dimanche</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <input type="text" name="hour" id="hour" class="form-control" placeholder="Heure" value="{{ old('hour') }}">
                        </div>
                    </div>
                    <a href="{{ route('admin.trainingPrograms') }}" class="btn btn-default">RETOUR</a>
                    <button type="submit" class="btn btn-success">AJOUTER</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection