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
					
					<div class="post-item detail">
						<div class="post-img-detail" style="background-image: url('{{ asset('storage/app/public/'.$actuality->image) }}')"></div>
						{{-- <div class="image-wrap">
							<img src="{{ asset('storage/app/public/'.$actuality->image) }}" alt="..." class="img-responsive">
						</div> --}}
						<h3 class="post-title">{{ $actuality->title }}</h3>
						<div class="meta-single">
							<div class="blog-author">Par Eric ADONTUI{{-- $actuality->user->firstname.''.$actuality->user->name --}}</div>
							<div class="blog-date">{{ \Carbon\Carbon::parse($actuality->created_at)->locale('fr')->isoFormat('DD MMMM, YYYY') }}</div>
						</div>
						<p>
							{!! $actuality->content !!}
						</p>
						
					</div>
					
					{{-- <div class="author-box">
						<div class="media">
                           <div class="media-left">
                                <a href="#">
                                  <img class="img-circle" src="{{ asset('assets/images/actualites/authors/1-100.png') }}" alt="...">
                                </a>
                            </div>
                          <div class="media-body">
                                <h4 class="media-heading">Posté par : <span>Kofi AKPALOU</span></h4>
                                Voici mon propre commentaire concernant ce post que j'ai émis et qui vient de l'administration de Warafoot club. Avec son équipe ulime, le JWSC.
                          </div>
                        </div>
					</div> --}}
					
					
					<div class="comments-box">
						@if ($errors->any())
						
							<div>
								<ul class="alert alert-danger alert-dismissible" role="alert">
									<button type="button" class="close" aria-label="close" data-dismiss="alert">
										<span aria-hidden="true">&times;</span>
									</button>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
							
						@endif
						<?php
							$k = 0
						?>
						@foreach ($actuality->actcomments as $actcmtitem)
							<?php $k = $k + count($actcmtitem->actcomments)?>
						@endforeach
						<h4 class="title-heading">COMMENTAIRES <span>{{ count($actuality->actcomments) + $k }}</span></h4>
						
						@forelse ($actuality->actcomments as $actcomment)
							<div class="media comment">
								<div class="media-left">
									<a href="#">
										<img class="img-circle" alt="" src="{{ $actcomment->user_id == null ? asset('assets/images/actualites/authors/1-100.png') : asset('storage/app/public/'.$actcomment->user->image)}}">
									</a>
								</div>
								<div class="media-body">
									<h5 class="media-heading">Posté par : <span>{{ $actcomment->user_id == null ? $actcomment->name : $actcomment->user->firstname . ' ' . $actcomment->user->lastname}}</span><small class="date">{{ \Carbon\Carbon::parse($actcomment->created_at)->format('d M, Y') }}</small>
									</h5>    
									{{ $actcomment->content }} <br>
									<button type="button" class="btn btn-primary btn-sm" style="margin-top: 1rem;" onclick="toggleCommentReplyForm({{ $actcomment->id }})">Repondre</button>
								</div>
							</div>
							@foreach ($actcomment->actcomments as $item)
								<div class="media reply-comment">
									<div class="media-left">
										<a href="#">
											<img class="img-circle" alt="" src="{{ $item->user_id == null ? asset('assets/images/actualites/authors/1-100.png') : asset('storage/app/public/'.$item->user->image)}}">
										</a>
									</div>
									<div class="media-body">
										<h5 class="media-heading">Posté par : <span>{{ $item->user_id == null ? $item->name : $item->user->firstname . ' ' . $item->user->lastname}}</span><small class="date">{{ \Carbon\Carbon::parse($item->created_at)->format('d M, Y') }}</small>
										</h5>    
										{{ $item->content }} <br>
									</div>
								</div>
							@endforeach
							<div class="media reply-comment hidden" id="actcommentReplyForm-{{ $actcomment->id }}">
								<form action="{{ route('news.commentsReply.store', $actcomment) }}" class="form-comment" method="POST">
									@csrf
									<div class="row">
										@if (!session()->has('warauser'))
											<div class="col-xs-12 col-md-6">
												<div class="form-group">
													<input type="text" id="actcommentReply_name" name="actcommentReply_name" value="{{ old('actcommenntReply_name') }}" class="inputtext form-control" placeholder="Saisir votre nom">
												</div>
											</div>
											<div class="col-xs-12 col-md-6">
												<div class="form-group">
													<input type="email" id="actcommentReply_email" name="actcommentReply_email" value="{{ old('actcommentReply_email') }}" class="inputtext form-control" placeholder="Saisir votre email">
												</div>
											</div>
										@endif
										<div class="col-xs-12 col-md-12">
											<div class="form-group">
												<textarea id="actcommentReply_content" name="actcommentReply_content" class="inputtext form-control" rows="6" placeholder="Saisir votre message..."></textarea>
											</div>
										</div>
										<div class="col-xs-12 col-md-12">
											<div class="form-group">
												<button id="send" type="submit" class="btn btn-default">REPONDRE AU COMMENTAIRE</button>
											</div>
										</div>
									</div>
								</form>
							</div>
						@empty
							<div>Aucun commentaire !</div>
						@endforelse						
					</div>
					
					<div class="leave-comment-box">
						<h4 class="title-heading">LAISSER UN COMMENTAIRE</h4>
						<form action="{{ route('news.comments.store', $actuality) }}" class="form-comment" method="POST">
							@csrf
							<div class="row">
								@if (!session()->has('warauser'))
									<div class="col-xs-12 col-md-6">
										<div class="form-group">
											<input type="text" id="actcomment_name" name="actcomment_name" value="{{ old('actcommennt_name') }}" class="inputtext form-control" placeholder="Saisir votre nom">
										</div>
									</div>
									<div class="col-xs-12 col-md-6">
										<div class="form-group">
											<input type="email" id="actcomment_email" name="actcomment_email" value="{{ old('actcomment_email') }}" class="inputtext form-control" placeholder="Saisir votre email">
										</div>
									</div>
								@endif
								<div class="col-xs-12 col-md-12">
									<div class="form-group">
										<textarea id="actcomment_content" name="actcomment_content" class="inputtext form-control" rows="6" placeholder="Saisir votre message..."></textarea>
									</div>
								</div>
								<div class="col-xs-12 col-md-12">
									<div class="form-group">
										<button id="send" type="submit" class="btn btn-default">POSTER UN COMMENTAIRE</button>
									</div>
								</div>
							</div>
						</form>
				
					</div>
					
				</div>
				
				<div class="col-xs-12 col-md-4">
					{{-- <div class="widget recent-post">
						<h4 class="widget-heading">DERNIERS POSTS</h4>
						<div class="widget-wrap">
							<div class="media">
								<div class="media-left">
									<a href="news-single.html" title="detail news">
									  <img class="media-object" src="{{ asset('assets/images/actualites/posts/009.png') }}" alt="...">
									</a>
								</div>
								<div class="media-body">
									<p><a href="news-single.html" title="detail news">Ici sera renseingé une brève description du post publié.</a></p>
									<div class="meta-date">
										Nov 25 - 2020
									</div>
								</div>
							</div>
							<div class="media">
								<div class="media-left">
									<a href="news-single.html" title="detail news">
									  <img class="media-object" src="{{ asset('assets/images/actualites/posts/009.png') }}" alt="...">
									</a>
								</div>
								<div class="media-body">
									<p><a href="news-single.html" title="detail news">Ici sera renseingé une brève description du post publié.</a></p>
									<div class="meta-date">
										Nov 25 - 2020
									</div>
								</div>
							</div>
							<div class="media">
								<div class="media-left">
									<a href="news-single.html" title="detail news">
									  <img class="media-object" src="{{ asset('assets/images/actualites/posts/009.png') }}" alt="...">
									</a>
								</div>
								<div class="media-body">
									<p><a href="news-single.html" title="detail news">Ici sera renseingé une brève description du post publié.</a></p>
									<div class="meta-date">
										Nov 25 - 2020
									</div>
								</div>
							</div>
							
						</div>
					</div> --}}
					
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

@section('extra-js')
	<script>
		function toggleCommentReplyForm(id) {
			let element = document.getElementById('actcommentReplyForm-' + id);

			element.classList.toggle('hidden');
		}
	</script>
@endsection