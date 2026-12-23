@extends('layouts.master')

@section('content')
    <!-- BANNER -->
	<div class="section subbanner">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="caption">ACTUALITES</div>
				</div>
			</div>
		</div>
    </div>

    <div class="section singlepage" >
		<div class="container">
			
			<div class="row pbot-main">
			
				<div class="col-xs-12 col-md-8">
					
					@foreach ($actualities as $actuality)
						<div class="post-item">
							<div class="image-wrap">
								<div class="post-img" style="background-image: url('{{ asset('storage/app/public/'.$actuality->image) }}')"></div>
								<div class="meta">
									<div class="blog-author">
										<div class="blog-thumb">
											<img class="img-responsive" src="{{ $actuality->user->image == null ? asset('assets/images/actualites/authors/1.png') : asset('storage/app/public/'.$actuality->user->image) }}" alt="...">
										</div>par Eric ADONTUI{{-- $actuality->user->firstname.''.$actuality->user->name --}}
									</div>
									{{-- <div class="blog-tag"><i class="fa fa-tags"></i>Conseils, Matchs</div> --}}
									{{-- <div class="blog-comments text-right"><i class="fa fa-comments"></i>20 Commentaires</div> --}}
									<div class="blog-date"><span>{{ \Carbon\Carbon::parse($actuality->created_at)->format('d') }}</span>{{ \Carbon\Carbon::parse($actuality->created_at)->locale('fr')->getTranslatedShortMonthName('M') }}</div>
								</div>
							</div>
							<h3 class="post-title"><a href="{{ route('news.show', $actuality->id) }}" title="">{{ $actuality->title }}</a></h3>
							<p>
								{!! \Illuminate\Support\Str::substr($actuality->content, 0, 150) . '...' !!}
							</p>
							<a href="{{ route('news.show', $actuality->id) }}" class="post-read-more" title="">Lire Plus <i class="fa fa-chevron-circle-right"></i></a>
						</div>
					@endforeach				
					
					<ul class="pagination">
						{{ $actualities->links() }}
					</ul>
					
				</div>
				
				<div class="col-xs-12 col-md-4">
					{{-- <div class="widget recent-post">
						<h4 class="widget-heading">DERNIERS POSTS</h4>
						<div class="widget-wrap">
							<div class="media">
								<div class="media-left">
									<a href="{{-- route('news.show') --" title="detail news">
									  <img class="media-object" src="{{ asset('assets/images/actualites/posts/009.png') }}" alt="...">
									</a>
								</div>
								<div class="media-body">
									<p><a href="{{-- route('news.show') --" title="detail news">Ici sera renseingé une brève description du post publié.</a></p>
									<div class="meta-date">
										Nov 25 - 2020
									</div>
								</div>
							</div>
							<div class="media">
								<div class="media-left">
									<a href="{{-- route('news.show') --" title="detail news">
									  <img class="media-object" src="{{ asset('assets/images/actualites/posts/009.png') }}" alt="...">
									</a>
								</div>
								<div class="media-body">
									<p><a href="{{-- route('news.show') --" title="detail news">Ici sera renseingé une brève description du post publié.</a></p>
									<div class="meta-date">
										Nov 25 - 2020
									</div>
								</div>
							</div>
							<div class="media">
								<div class="media-left">
									<a href="{{-- route('news.show') --" title="detail news">
									  <img class="media-object" src="{{ asset('assets/images/actualites/posts/009.png') }}" alt="...">
									</a>
								</div>
								<div class="media-body">
									<p><a href="{{-- route('news.show') --" title="detail news">Ici sera renseingé une brève description du post publié.</a></p>
									<div class="meta-date">
										Nov 25 - 2020
									</div>
								</div>
							</div>
							
						</div>
					{{-- </div> --}}
					
					<div class="widget shop">
						<div id="shop-caro" class="owl-carousel owl-theme">
							@foreach ($products as $product)
								<div class="item shop-item">
									<div class="img">
										<img src="{{ asset('storage/app/public/'.$product->image) }}" alt="" class="img-responsive" />
									</div>
									<div class="description">
										<div class="collection-name">
											<strong>NOUVELLES</strong> COLLECTIONS
											<div class="category">{{ $product->product_type->name }}</div>
											<div class="text-right" style="font-style: italic; font-size: 15px; color: #f00;">{{ $product->price . ' FCFA' }}</div>
										</div>
										<div class="collection-callout">
											<div class="btn-group dropup">
												<p href="#" title="" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">ACHETEZ MAINTENANT</p>
												<ul class="dropdown-menu" role="menu">
													<li><a href="{{ 'https://wa.me/22890145565?text=J\'aimerais%20payer%20ce%20maillot%20'.$product->name }}" style="font-size: 12px;"><img src="{{ asset('assets/images/fa-whatsapp.svg') }}" alt="" width="15"> Par whatsapp</a></li>
													<li><a href="tel:+22890145565" style="font-size: 12px;"><span class="fa fa-phone"></span> Par appel</a></li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							@endforeach
							
						</div>
					
					</div>
					
				</div>
			
			</div>
				
		</div>
	</div>
    
@endsection