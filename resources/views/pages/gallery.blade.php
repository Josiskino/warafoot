@extends('layouts.master')

@section('content')
    <div class="section subbanner">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <div class="caption">GALERIE</div>
                </div>
            </div>
        </div>
    </div>

    <!-- GALLERY SECTION -->
	<div class="section singlepage" >
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title">
						<h2 class="lead">PHOTOS</h2>
						<div class="border-style"></div>
						{{-- <div class="page-description">
							<p><strong>FC JWSC</strong> Ici sera renseigné un texte à propos du club. Une description du club. Parler du club genre. Ici sera renseigné un texte à propos du club. Une description du club. Parler du club genre. Ici sera renseigné un texte à propos du club. Une description du club. Parler du club genre. Ici sera renseigné un texte à propos du club. Une description du club. Parler du club genre. Ici sera renseigné un texte à propos du club. Une description du club. Parler du club genre. Ici sera renseigné un texte à propos du club. Une description du club. Parler du club genre.</p>
						</div> --}}
					</div>
				</div>
			</div>
			<div class="row popup-gallery">
				@foreach ($galerie_photos as $galerie_photo)
					<div class="col-xs-4 col-sm-3 col-md-3">
						<div class="w-item">
							<a href="{{ asset('storage/app/public/'.$galerie_photo->name) }}" title="Gallery #1">
								<img src="{{ asset('storage/app/public/'.$galerie_photo->name) }}" alt="" class="img-responsive" />
								<div class="project-info">
									<div class="project-icon">
										<span class="fa fa-search"></span>
									</div>
								</div>
							</a>
						</div>
					</div>
				@endforeach		
			</div>		
		</div>
    </div>
    
    @include('includes.partners')

@endsection