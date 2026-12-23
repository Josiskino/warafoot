@extends('layouts.master')

@section('content')
    <!-- BANNER -->
	<div class="section subbanner">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="caption">BOUTIQUE</div>
				</div>
			</div>
		</div>
    </div>
    <!-- SHOP SECTION -->
	<div class="section singlepage" >
		<div class="container">
			
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title">
						<h2 class="lead">PRODUITS RECENTS</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			
			<div class="row pbot-main">
			
				<div class="col-sm-12 col-md-3">
					<div class="sidenav">
						<h4 class="sidenav-heading">CATEGORIE</h4>
						@foreach ($product_types as $product_type)
							<a href="#" title="" class="{{ $product_type->id == '1' ? 'active' : '' }}">{{ $product_type->name }}</a>							
						@endforeach
					</div>
				</div>
			
			
				<div class="col-sm-12 col-md-9">
					
					<div class="row">
						@foreach ($shirts as $shirt)
							<div class="col-sm-12 col-md-4">
								<div class="shop-item">
									<div class="gambar">
										<img src="{{ asset('storage/app/public/'.$shirt->image) }}" alt="" class="img-responsive">
									</div>
									<div class="item-body">
										<div class="name">
											{{ \Illuminate\Support\Str::upper($shirt->name) }}
										</div>
										<div class="price">
											{{ $shirt->price . ' FCFA' }}
											
											<div class="btn-group shop-buy">
												<a href="#" title="" class="shop-buy dropdown-toggle text-decoration-none" data-toggle="dropdown" aria-expanded="false">ACHETER</a>
												<ul class="dropdown-menu" role="menu">
													<li><a href="{{ 'https://wa.me/22890145565?text=J\'aimerais payer ce maillot '.$shirt->name }}" style="font-size: 12px;"><img src="{{ asset('assets/images/fa-whatsapp.svg') }}" alt="" width="15"> Par whatsapp</a></li>
													<li><a href="tel:+22890145565" style="font-size: 12px;"><span class="fa fa-phone"></span> Par appel</a></li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						@endforeach					
					</div>
					
					<ul class="pagination">
						{{ $shirts->links() }}
					</ul>
					
				</div>	
			</div>	
		</div>
    </div>
    
    @include('includes.partners')
@endsection