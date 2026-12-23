@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">A Propos</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">A Propos</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            @if ($message = Session::get('success'))
                <div class="row justify-content-center my-3">
                    <div class="col-12">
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

            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="border border-transparent z-depth-1">
                        <p class="py-4 px-2">
                            {{ $about_text->texte }}
                        </p>
                        <div class="d-flex justify-content-center py-2">
                            <a href="#!" class="btn btn-outline-primary" data-toggle="modal" data-target="#changeAboutText">Modifier le texte</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                
                @foreach ($images as $image)
                    <div class="col-12 col-md-6 col-lg-4 mb-3 mt-5">
                        <img src="{{ asset('storage/app/public/'.$image->name) }}" alt="" class="img-responsive img-fluid img-thumbnail w-100">
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('admin.editAboutImage', $image->id) }}" class="btn btn-warning text-uppercase mt-3">Modifier</a>
                        </div>
                    </div>
                @endforeach

                {{-- <form action="{{ route('admin.storeAboutImage') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="col-8">
                            <input type="file" name="about_image" id="about_image" class="form-control">
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-success btn-sm">Enregistrer</button>
                        </div>
                    </div>
                </form> --}}

            </div>

            <div class="modal fade" id="changeAboutText">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Changer le texte</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.updateAboutText', $about_text->id) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="form-group">
                                <textarea name="about_text" id="about_text" rows="5" class="form-control">{{ $about_text->texte }}</textarea>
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