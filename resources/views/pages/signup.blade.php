@extends('layouts.master')

@section('content')
    <div class="section singlepage">
        <div class="container">
            <div class="row" style="margin-top: 4rem;">
                <div class="col-sm-12 col-md-12">
					<div class="page-title" style="margin-bottom: 1.5rem;">
						<h2 class="lead">INSCRIPTION</h2>
						<div class="border-style"></div>
					</div>
				</div>
            </div>
            <div class="row" style="margin-top: 1rem;">
                <div class="col-12 col-md-3"></div>
                <div class="col-sm-12 col-md-6">
                    <form action="" method="post">
                        @csrf
                        <div class="form-row" style="margin-bottom: 1rem;">
                            <div class="col-12 col-md-6" style="margin-bottom: 1rem;">
                                <input type="text" name="visitor_firstname" id="visitor_firstname" class="form-control" placeholder="Prénoms" value="{{ old('visitor_firstname') }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <input type="text" name="visitor_lastname" id="visitor_lastname" class="form-control" placeholder="Nom de famille" value="{{ old('visitor_lastname') }}">
                            </div>
                        </div>
                        <div class="form-row" style="margin-bottom: 1rem;">
                            <div class="col-12 col-md-6" style="margin-bottom: 1rem;">
                                <input type="email" name="visitor_email" id="visitor_email" class="form-control" placeholder="Email" value="{{ old('visitor_email') }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <input type="file" name="visitor_avatar" id="visitor_avatar" class="form-control">
                            </div>                            
                        </div>
                        <div class="form-row" style="margin-bottom: 1rem;">
                            <div class="col-12 col-md-6" style="margin-bottom: 1rem;">
                                <input type="password" name="visitor_password" id="v" class="form-control" placeholder="Mot de passe">
                            </div>
                            <div class="col-12 col-md-6">
                                <input type="password" name="visitor_password_confirmation" id="visitor_password_confirmation" placeholder="Confirmer mot de passe" class="form-control">
                            </div>                            
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">S'INSCRIRE</button>
                        </div>
                    </form>
                    <p>vous avez déja un compte ? <a href="{{ route('signInForm') }}" class="text-decoration-none" style="color: lightseagreen;">se connecter</a></p>
                </div>
                <div class="col-12 col-md-3"></div>
            </div>
        </div>
    </div>
@endsection