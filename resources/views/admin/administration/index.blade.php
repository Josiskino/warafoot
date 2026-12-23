@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Administration</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Administration</li>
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
            <div class="d-flex justify-content-end">
                <a href="#!" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addAdministrationMemberModal">Ajouter un membre</a>
            </div>

            <div class="row justify-content-center my-4">
                @foreach ($members as $member)
                    <div class="col-12 col-md-6 col-xl-4 py-2 px-1 border border-transparent z-depth-1 mb-5 mx-3">
                        <img src="{{ asset('storage/app/public/'.$member->image) }}" alt="image de {{ $member->firstname . $member->lastname }}" class="img-responsive img-fluid rounded-circle">
                        <h5 class="text-center">{{ $member->firstname }} <span class="text-uppercase">{{ $member->lastname }}</span></h5>
                        <div class="d-flex justify-content-center">
                            @if ($member->facebook != null)
                                <a href="{{ $member->facebook }}" class="text-decoration-none rounded-circle border border-black py-2 px-2 z-depth-1">
                                    <span class="fa fa-facebook"></span>
                                </a>
                            @endif
                            @if ($member->twitter != null)
                                <a href="{{ $member->twitter }}" class="text-decoration-none rounded-circle border border-black py-2 px-2 z-depth-1">
                                    <span class="fa fa-twitter"></span>
                                </a>
                            @endif
                            
                            <a href="tel:+228{{ $member->mobile_phone }}" class="text-decoration-none rounded-circle border border-black py-2 px-2 z-depth-1">
                                <span class="fa fa-phone fa-1x"></span>
                            </a>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            <a href="{{ route('admin.editAdministrationMember', $member->id) }}" class="btn btn-sm btn-warning text-white">Modifier</a>
                            <a href="{{ route('admin.deleteAdministrationMember', $member->id) }}" class="btn btn-sm btn-danger ml-3 text-white" onclick="return confirm('Voulez-vous vraiment supprimer {{ $member->firstname . ' ' . $member->lastname }} de l\'administration ?')">Supprimer</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="modal fade" id="addAdministrationMemberModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Ajouter un membre</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="{{ route('admin.storeAdministrationMember') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="text" name="firstname" id="firstname" class="form-control" placeholder="Prénoms" value="{{ old('firstname') }}">
                            </div>
                            <div class="form-group">
                                <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Nom de famille" value="{{ old('lastname') }}">
                            </div>
                            <div class="form-group">
                                <input type="text" name="position" id="position" class="form-control" placeholder="Poste" value="{{ old('position') }}">
                            </div>
                            <div class="form-group">
                                <input type="file" name="image" id="image" class="form-control">
                            </div>
                            <div class="form-group">
                                <input type="url" name="facebook" id="facebook" class="form-control" placeholder="Lien profil facebook" value="{{ old('facebook') }}">
                            </div>
                            <div class="form-group">
                                <input type="url" name="twitter" id="twitter" class="form-control" placeholder="Lien profil twitter" value="{{ old('twitter') }}">
                            </div>
                            <div class="form-group">
                                <input type="text" name="mobilephone" id="mobilephone" class="form-control" placeholder="Numéro de téléphone" value="{{ old('mobilephone') }}">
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
        </div>
    </section>
@endsection