@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Ajouter un produit</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.store') }}">La boutique</a></li>
                <li class="breadcrumb-item active">Ajouter un produit</li>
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
            <form action="{{ route('admin.storeProduct') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="product_type">Categorie *:</label>
                    <select name="product_type" id="product_type" class="form-control">
                        @foreach ($product_types as $product_type)
                            <option value="{{ $product_type->id }}">{{ $product_type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="image_product">Image *:</label>
                    <input type="file" name="image_product" id="image_product" class="form-control">
                </div>
                <div class="form-row">
                    <div class="col-12 col-md-7 mb-3 mb-md-0">
                        <label for="name_product">Nom du produit *:</label>
                        <input type="text" name="name_product" id="name_product" class="form-control">
                    </div>
                    <div class="col-12 col-md-5 mb-3 mb-md-0">
                        <label for="price_product">Prix du produit *:</label>
                        <input type="text" name="price_product" id="price_product" class="form-control">
                    </div>
                </div>
                {{-- <div class="form-group">
                    <label for="description_product">Description du produit *:</label>
                    <textarea name="description_product" id="description_product" rows="4" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label for="sizes_product">Tailles du produit *:</label>
                    <select name="sizes_product[]" multiple="multiple" data-placeholder="Sélectionner les tailles" id="sizes_product" style="width: 100%;" class="select2">
                        <option value="XS">XS</option>
                        <option value="SM">SM</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                    </select>
                </div> --}}
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-success">Ajouter le produit</button>
                </div>
            </form>
        </div>
    </section>
@endsection