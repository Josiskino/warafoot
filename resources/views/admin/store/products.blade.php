@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">La boutique</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item active">La boutique</li>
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

            <div class="d-flex justify-content-end mb-3">
                <a href="#!" class="btn btn-primary btn-sm mx-2" data-toggle="modal" data-target="#storeProductTypeModal">Ajouter un type de produit</a>
            </div>
            <div class="modal fade" id="storeProductTypeModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Ajouter un type de produit</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.storeProductType') }}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="text" name="product_type" id="product_type" class="form-control" placeholder="Nom de type de produit" value="{{ old('product_type') }}">
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                          <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                          <button type="submit" class="btn btn-success">AJOUTER</button>
                        </div>
                    </form>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <div class="row">
                @if (count($product_types) > 0)
                    @foreach ($product_types as $product_type)
                        <div class="col-12">
                            <div class="d-flex mt-3">
                                <p class="text-white border border-white bg-danger py-2 px-5"><span class="fa fa-tshirt"></span> {{ $product_type->name }}</p>
                            </div>
                        </div>
                        @if (count($products) > 0)
                            @foreach ($products as $product)
                                @if ($product->product_type_id == $product_type->id)
                                    <div class="col-6 col-md-4 col-lg-3 mb-3">
                                        <div class="text-black" style="background-color: rgb(242, 250, 242); border: 1px solid rgb(230, 230, 230);">
                                            <img src="{{ asset('storage/app/public/'.$product->image) }}" alt="" class="img-responsive w-100">
                                            <div class="pt-3 pb-2">
                                                <div class="text-center text-uppercase mb-1">
                                                    {{ $product->name }}
                                                </div>
                                                <div class="ml-2 text-success">
                                                    {{ $product->price . ' FCFA' }}
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('admin.showProduct', $product->id) }}" class="mb-3 btn btn-warning btn-sm text-white"> MODIFIER</a>
                                                <a href="{{ route('admin.deleteProduct', $product->id) }}" class="mb-3 ml-1 btn btn-danger btn-sm text-white" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')"> SUPPRIMER</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection