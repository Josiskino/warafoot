@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Administration - Edition</h1>
              <div style="border: 2px solid #f00; width: 6rem;" class="mt-2"></div>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Administration - Edition</li>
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

            <div class="row justify-content-center my-4">
                <div class="col-12 col-md-10 col-lg-8">
                    <form action="{{ route('admin.updateAdministrationMember', $administration->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <input type="text" name="firstname" id="firstname" class="form-control" value="{{ $administration->firstname }}">
                        </div>
                        <div class="form-group">
                            <input type="text" name="lastname" id="lastname" class="form-control" value="{{ $administration->lastname }}">
                        </div>
                        <div class="form-group">
                            <input type="text" name="position" id="position" class="form-control" value="{{ $administration->poste }}">
                        </div>
                        <div class="form-group">
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                        <div class="form-group">
                            <input type="url" name="facebook" id="facebook" class="form-control" value="{{ $administration->facebook }}">
                        </div>
                        <div class="form-group">
                            <input type="url" name="twitter" id="twitter" class="form-control" value="{{ $administration->twitter }}">
                        </div>
                        <div class="form-group">
                            <input type="text" name="mobilephone" id="mobilephone" class="form-control" value="{{ $administration->mobile_phone }}">
                        </div>
                        <div class="modal-footer justify-content-between">
                          <button type="button" class="btn btn-default" data-dismiss="modal">FERMER</button>
                          <button type="submit" class="btn btn-success">MODIFIER</button>
                        </div>
                    </form>
                </div>
            </div>
            

            {{-- <div class="modal fade" id="addStaffMemberModal">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title">Ajouter un membre</h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form action="" method="post">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <div class="form-group">
                                <input type="text" name="firstname" id="firstname" class="form-control" placeholder="Prénoms">
                            </div>
                            <div class="form-group">
                                <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Nom de famille">
                            </div>
                            <div class="form-group">
                                <input type="text" name="position" id="position" class="form-control" placeholder="Poste">
                            </div>
                            <div class="form-group">
                                <input type="file" name="image" id="image" class="form-control">
                            </div>
                            <div class="form-group">
                                <input type="url" name="facebook" id="facebook" class="form-control" placeholder="Lien profil facebook">
                            </div>
                            <div class="form-group">
                                <input type="url" name="twitter" id="twitter" class="form-control" placeholder="Lien profil twitter">
                            </div>
                            <div class="form-group">
                                <input type="text" name="mobilephone" id="mobilephone" class="form-control" placeholder="Numéro de téléphone">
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
            </div> --}}
        </div>
    </section>
@endsection