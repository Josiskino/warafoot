@extends('layouts.master')

@section('content')
    <div class="section singlepage">
        <div class="container">
            <div class="row" style="margin-top: 5rem;">
                <div class="col-sm-12 col-md-12">
					<div class="page-title" style="margin-bottom: 1.5rem;">
						<h2 class="lead">CONNEXION</h2>
						<div class="border-style"></div>
					</div>
				</div>
            </div>
            <div class="row" style="margin-top: 1rem;">
                <div class="col-12 col-md-3"></div>
                <div class="col-sm-12 col-md-6">
                    <form action="" method="post">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="visitor_email" id="visitor_email" class="form-control" placeholder="Email" value="{{ old('visitor_email') }}">
                        </div>
                        <div class="form-group">
                            <input type="password" name="visitor_password" id="v" class="form-control" placeholder="Mot de passe" value="{{ old('visitor_password') }}">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">SE CONNECTER</button>
                        </div>
                    </form>
                    <p>vous n'avez pas encore de compte? <a href="{{ route('signUpForm') }}" class="text-decoration-none" style="color: lightseagreen;">s'inscrire</a></p>
                </div>
                <div class="col-12 col-md-3"></div>
            </div>
        </div>
    </div>
@endsection