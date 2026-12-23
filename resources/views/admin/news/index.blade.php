@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Les actualités</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">Les actualités</li>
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
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.create.news') }}" class="btn btn-primary rounded">POSTER UNE NOUVELLE ACTUALITE</a>
            </div>
            <div class="row mt-3">
                @foreach ($actualities as $actuality)
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="card">
                            <div style="position: relative;">
                                <img src="{{ asset('storage/app/public/'.$actuality->image) }}" alt="image-actualite" class="card-img-top">
                                <div style="position: absolute; bottom:0; left: 10px; background-color: #000; color: #fff; border: 1px solid transparent; padding: 5px 10px;">
                                    {{ \Carbon\Carbon::parse($actuality->created_at)->format('d M, Y') }}
                                </div>
                            </div>
                            <div class="card-body" style="background-color: #fff;">
                                <p class="card-text">
                                    {!! \Illuminate\Support\Str::substr($actuality->content, 0, 150) . '...' !!}
                                </p>
                                <a href="{{ route('admin.show.news', $actuality) }}" class="btn btn-primary rounded btn-sm px-4">Lire Plus <span class="fas fa-plus-circle"></span></a>
                                <a href="{{ route('admin.destroy.news', $actuality) }}" class="btn btn-danger rounded btn-sm px-4" onclick="return confirm('Voulez-vous vraiment cette actualité ?')">Supprimer <span class="fas fa-trash"></span></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center">
                {{ $actualities->links() }}
            </div>
        </div>
    </section>
    
@endsection