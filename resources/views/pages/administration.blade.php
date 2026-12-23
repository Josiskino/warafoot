@extends('layouts.master')

@section('content')
    <!-- BANNER -->
	<div class="section subbanner">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="caption">ADMINISTRATION</div>
				</div>
			</div>
		</div>
    </div>

    <!-- COACH SECTION -->
	<div class="section coach">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title">
						<h2 class="lead">RENCONTRER NOTRE ADMINISTRATION</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			<div class="row">
				@foreach ($administration_members as $administration_member)
					<div class="col-sm-12 col-md-4">
						<div class="coach-item">
							<div class="gambar">
								<center><img src="{{ asset('storage/app/public/'.$administration_member->image) }}" alt="" class="img-responsive"></center>
							</div>
							<div class="item-body">
								<div class="name">
									{{ $administration_member->lastname . ' ' . $administration_member->firstname }}
								</div>
								<div class="position" style="color: white;">
									{{ $administration_member->poste }}
								</div>
								<div class="c-sosmed">
									@if ($administration_member->facebook != null)
										<a href="{{ $administration_member->facebook }}" title="">
											<div class="item">
												<i class="fa fa-facebook"></i>
											</div>
										</a>
									@endif

									@if ($administration_member->twitter != null)
										<a href="{{ $administration_member->twitter }}" title="">
											<div class="item">
												<i class="fa fa-twitter"></i>
											</div>
										</a>
									@endif
									<a href="tel:+228{{ $administration_member->mobile_phone }}" title="">
										<div class="item">
											<i class="fa fa-phone"></i>
										</div>
									</a>
									
								</div>
								
							</div>
						</div>
					</div>
				@endforeach
			</div>
			
		</div>
    </div>
    
    <!-- PARTNERS SECTION -->
    @include('includes.partners')
@endsection