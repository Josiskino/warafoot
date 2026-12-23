@extends('layouts.master')

@section('content')
    <!-- BANNER -->
	<div class="section subbanner">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="caption">A PROPOS DU CENTRE</div>
				</div>
			</div>
		</div>
    </div>
    
    <!-- ABOUT SECTION -->
	<div class="section singlepage">
		<div class="container">
			
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title">
						<h2 class="lead">A PROPOS DU CENTRE</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			
			<div class="row">
				
				<div class="col-sm-12 col-md-6">
					
					<div class="welcome">
						<div class="title-block">BIENVENUE AU JWSC</div>
						<p>{{ $about_text->texte }}</p>
					</div>
					
				</div>
				
				<div class="col-sm-12 col-md-6">
					
					<div id="about-caro" class="owl-carousel owl-theme">
						@foreach ($images as $image)
							<div class="item">
								<img src="{{ asset('storage/app/public/'.$image->name) }}" alt="" class="img-responsive" />
							</div>
						@endforeach
					</div>	
				</div>
			</div>
		</div>
    </div>

    <!-- CLUB HISTORY SECTION -->
	<div class="section history">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title">
						<h2 class="lead">HISTORIQUE DU CENTRE</h2>
						<div class="border-style"></div>
						<div class="page-description">
							<p>{{ $historical_text->texte }}</p>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">
			
				<div class="col-sm-12 col-md-12">
					<div class="nav-history">
						
					</div>
					
					<div id="history-caro" class="history-caro owl-carousel owl-theme">
				
						@foreach ($historicals as $historical)
							<div class="item history-item">
								<div class="gambar">
									<img src="{{ asset('storage/app/public/'.$historical->image) }}" alt="" class="img-responsive">
								</div>
								<div class="item-body">
									<div class="title" data-year="{{ \Illuminate\Support\Str::substr($historical->date_historique, 6) }}">
										{{ $historical->title }}
									</div>
									<p>{{ $historical->description }}</p>
								</div>
							</div>
						@endforeach						
					</div>	
				</div>
			</div>
		</div>
    </div>
    
    <!-- PARTNERS SECTION -->
    @include('includes.partners')
@endsection