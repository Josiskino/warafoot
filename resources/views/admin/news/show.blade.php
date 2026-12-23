@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Modifier/Voir actualité</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item"><a href="#">Les actualités</a></li>
                <li class="breadcrumb-item active">Modifier/Voir actualité</li>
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
            <div class="row mt-5">
                <div class="col-12">
                    <form action="{{ route('admin.update.news', $actuality) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-row mb-3">
                            <div class="col-12 col-md-6 mb-3 mb-md-0">
                                <label for="title">Titre:</label>
                                <input type="text" name="title" id="title" value="{{ $actuality->title }}" placeholder="Le titre de votre actualité" class="form-control">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="news_image">Image:</label>
                                <input type="file" name="news_image" id="news_image" class="form-control ">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="content">Contenu:</label>
                            <textarea name="content" id="content" rows="10" class="form-control editor">{!! $actuality->content !!}</textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-warning text-white">MODIFIER L'ACTUALITE</button>
                            <a href="{{ route('admin.news') }}" class="btn btn-default">RETOUR</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('admin-js')
  <script>

    ClassicEditor.create(document.querySelector( '.editor' ), {
        
        toolbar: {
            items: [
                'heading',
                '|',
                'bold',
                'italic',
                'link',
                'blockQuote',
                'bulletedList',
                'numberedList',
                '|',
                'indent',
                'outdent',
                '|',
                'mediaEmbed',
                'undo',
                'redo'
            ]
        },
        
        language: 'fr',
        table: {
            contentToolbar: [
                'tableColumn',
                'tableRow',
                'mergeTableCells'
            ]
        },
        licenseKey: '',
        
    } )
    .then( editor => {
        window.editor = editor;   
    })
    .catch( error => {
        console.error( 'Oops, something went wrong!' );
        console.error( 'Please, report the following error on https://github.com/ckeditor/ckeditor5/issues with the build id and the error stack trace:' );
        console.warn( 'Build id: 81pdx4uyymuu-yjjhldw3a7cz' );
        console.error( error );
    } );
  </script>
@endsection