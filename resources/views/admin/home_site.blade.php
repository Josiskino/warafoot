@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Accueil du site</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Accueil du site</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
      <!-- /.content-header -->

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    {{-- <form action="{{ route('admin.storeHomeImage') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="col-8">
                                <input type="file" name="home_image" id="home_image" class="form-control">
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn btn-success btn-sm">Enregistrer</button>
                            </div>
                        </div>
                    </form> --}}
                </div>
            </div>
            <div class="row">
                @foreach ($images as $image)
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <img src="{{ asset('storage/app/public/'.$image->name) }}" alt="" class="img-responsive img-fluid img-thumbnail w-100">
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('admin.editHomeImage', $image->id) }}" class="btn btn-warning text-uppercase mt-3 text-white">Modifier</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection