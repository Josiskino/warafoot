@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Galerie</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Galerie</li>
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
            <div class="row justify-content-center mt-3 mb-4">
                <div class="col-12 col-md-10 col-xl-8">
                    <form action="{{ route('admin.galeriePhotos.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-12 col-md-8 mb-3 mb-md-0">
                                <input type="file" name="galerie_photo" id="galerie_photo" class="form-control">
                            </div>
                            <div class="col-12 col-md-4">
                                <button type="submit" class="btn btn-success">ENREGISTRER</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                @foreach ($images as $image)
                    <div class="col-12 col-md-4 col-lg-3 mb-3">
                        <img src="{{ asset('storage/app/public/'.$image->name) }}" alt="galerie_photos" class="img-fluid img-responsive img-thumbnail">
                        <div class="d-flex justify-content-center mt-1">
                            <a href="#!" class="btn btn-sm btn-warning text-white px-4" data-toggle="modal" data-target="#image{{ $image->id }}"><span class="fas fa-edit"></span></a>
                            <a href="{{ route('admin.delete.galerie', $image->id) }}" class="btn btn-sm btn-danger px-4 ml-1" onclick="return confirm('Voulez-vous vraiment retirer cette image de la galerie ?')"><span class="fas fa-trash-alt"></span></a>
                        </div>
                    </div>
                    <div class="modal fade show" id="image{{ $image->id }}" role="dialog">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Modification</h4>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.update.galerie', $image->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="image{{ $image->id }}">Image:</label>
                                            <input type="file" name="galerie_photo" id="image{{ $image->id }}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-sm btn-success">VALIDER</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection