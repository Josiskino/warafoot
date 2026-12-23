@extends('layouts.master')

@section('content')
    <!-- BANNER -->
	<div class="section subbanner">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="caption">STAFF</div>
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
						<h2 class="lead">RENCONTRER NOTRE STAFF</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			<div class="row">
				@foreach ($staff_members as $staff_member)
					<div class="col-sm-12 col-md-4">
						<div class="coach-item">
							<div class="gambar">
								<center><img src="{{ asset('storage/app/public/'.$staff_member->image) }}" alt="" class="img-responsive"></center>
							</div>
							<div class="item-body">
								<div class="name">
									{{ $staff_member->lastname . ' ' . $staff_member->firstname }}
								</div>
								<div class="position" style="color: white;">
									{{ $staff_member->position }}
								</div>
								<div class="c-sosmed">
									@if ($staff_member->facebook != null)
										<a href="{{ $staff_member->facebook }}" title="">
											<div class="item">
												<i class="fa fa-facebook"></i>
											</div>
										</a>
									@endif

									@if ($staff_member->twitter != null)
										<a href="{{ $staff_member->twitter }}" title="">
											<div class="item">
												<i class="fa fa-twitter"></i>
											</div>
										</a>
									@endif
									<a href="tel:+228{{ $staff_member->mobile_phone }}" title="">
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