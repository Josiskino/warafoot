@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Historique</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Historique</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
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
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('admin.historicalCreate') }}" class="btn btn-primary btn-sm">Ajouter un historique</a>
            </div>

            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="border border-transparent z-depth-1">
                        <p class="py-4 px-2">
                            {{ $historicalText->texte }}
                        </p>
                        <div class="d-flex justify-content-center py-2">
                            <a href="#!" class="btn btn-outline-primary" data-toggle="modal" data-target="#changeHistoricalText">Modifier le texte</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center my-4">
                @foreach ($historicals as $historical)
                    <div class="col-12 col-md-6 col-xl-4 py-2 px-1 border border-transparent z-depth-1 mb-3 mx-3">
                        <img src="{{ asset('public/storage/'.$historical->image) }}" alt="{{ $historical->title }} - image" class="img-responsive img-fluid img-thumbnail">
                        <h6 class="mt-3 tet-center">{{ $historical->title }}</h6>

                        <div class="d-flex justify-content-center">
                            <a href="#!" class="btn btn-primary btn-sm mx-2" data-toggle="modal" data-target="#ReadMore">Lire plus</a>
                            <a href="{{ route('admin.historicalEdition', $historical->id) }}" class="btn btn-warning btn-sm">Modifier l'historique</a>
                        </div>
                    </div>
                    <div class="modal fade" id="ReadMore">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">{{ $historical->title }}</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                                <img src="{{ asset('storage/app/public/'.$historical->image) }}" alt="{{ $historical->title }} - image" class="img-responsive img-fluid img-thumbnail">
                                <p class="mt-4">
                                    {{ $historical->description }}
                                </p>
                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                            </div>
                          </div>
                          <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>
                @endforeach
            </div>

            <div class="modal fade" id="changeHistoricalText">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Modifier le texte</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.updateHistoricalText', $historicalText->id) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="form-group">
                                <textarea name="about_text" id="about_text" rows="5" class="form-control">{{ $historicalText->texte }}</textarea>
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