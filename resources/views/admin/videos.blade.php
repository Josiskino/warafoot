@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Videos</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Videos</li>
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
                    <form action="{{ route('admin.store_video') }}" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="col-12 col-md-6 mb-3 mb-md-0">
                                <label for="video_title">Titre:</label>
                                <input type="text" name="video_title" id="video_title" class="form-control" placeholder="Titre de la vidéo">
                            </div>
                            
                            <div class="col-12 col-md-6">
                                <label for="video_link">URL:</label>
                                <input type="url" name="video_link" id="video_link" class="form-control" placeholder="Exemple: https://youtu.be/1PdCDEpUx3s">
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-success">ENREGISTRER</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                @if (count($videos))
                   @foreach ($videos as $video)
                        <div class="col-12 col-md-4 col-lg-3 mb-3">
                            <iframe src="https://www.youtube.com/embed/{{ $video->link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" class="w-100" allowfullscreen></iframe>
                            <div class="d-flex justify-content-center mt-1">
                                <a href="#!" class="btn btn-sm btn-warning text-white px-4" data-toggle="modal" data-target="#video{{ $video->id }}"><span class="fas fa-edit"></span></a>
                                <a href="{{ route('admin.delete_video', $video->id) }}" class="btn btn-sm btn-danger px-4 ml-1" onclick="return confirm('Voulez-vous vraiment retirer cette vidéo ?')"><span class="fas fa-trash-alt"></span></a>
                            </div>
                        </div>
                        <div class="modal fade show" id="video{{ $video->id }}" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Modification</h4>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.update_video', $video->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="title{{ $video->id }}">Titre:</label>
                                                <input type="text" name="video_title" id="title{{ $video->id }}" class="form-control" value="{{ $video->title }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="url{{ $video->id }}">video:</label>
                                                <input type="url" name="video_link" id="url{{ $video->id }}" class="form-control" value="{{ 'https://youtu.be/' . $video->link }}">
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
                @endif
            </div>
        </div>
    </section>
@endsection