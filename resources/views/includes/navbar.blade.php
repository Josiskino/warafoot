	<!-- NAVBAR SECTION -->
	<div class="navbar navbar-main navbar-fixed-top">
		<div class="header-top">
			<div class="container">
				<div class="row">
					<div class="col-xs-12 col-sm-7 col-md-7 col-lg-7">
						<div class="info">
							<h3>JWSC AFRIQUE :  </h3>
							<div class="info-item">
								<div>JEUNESSE WARA SPORTING CLUB</div>
								<div>PROMOTION DU FOOTBALL A LA BASE</div>
								<div>ET DE L'EDUCATION</div>
							</div>
						</div>
					</div>
					<div class="col-xs-12 col-sm-5 col-md-5 col-lg-5">
						<div class="top-sosmed pull-right">
							<a href="#" title=""><span class="fa fa-facebook"></span></a>
							<a href="#" title=""><span class="fa fa-twitter"></span></a>
							<a href="#" title=""><span class="fa fa-instagram"></span></a>
							<a href="#" title=""><span class="fa fa-pinterest"></span></a>
						</div>
					</div>
					
				</div>
			</div>
		</div>
		<div class="container">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				</button>
				<p class="navbar-text visible-xs" style="color: #fff; margin: 10px 0px 0px 0px; text-align:center; font-size: 20px; padding: 0px 50px; display:flex; justify-content: center;">warafoot.com</p>
				<a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('assets/logos/JWSC LOGO 2-1.png') }}" alt="" /></a>
				
			</div>
			<nav class="navbar-collapse collapse">
				<ul class="nav navbar-nav navbar-right">
					<li class="{{ $page == 'home' ? 'active' : '' }}"><a href="{{ route('home') }}">ACCUEIL</a></li>
					<li class="dropdown {{ $page == 'about' ? 'active' : '' }}">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"> ACADEMIE<span class="caret"></span></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="{{ route('about') }}">A PROPOS</a></li>
							<li><a href="{{ route('objectives') }}">NOS VALEURS ET OBJECTIFS</a></li>
							<li><a href="{{ route('beMember') }}">DEVENIR MEMBRE</a></li>
							<li><a href="{{ route('staff') }}">STAFF</a></li>
							<li><a href="{{ route('administration') }}">ADMINISTRATION</a></li>
						</ul>
					</li>
					<li class="{{ $page == 'team' ? 'active' : '' }}"><a href="{{ route('team') }}">EQUIPE</a></li>
					<li class="{{ $page == 'gallery' ? 'active' : '' }}"><a href="{{ route('gallery') }}">GALERIE</a></li>
					<li class="{{ $page == 'actuality' ? 'active' : '' }}"><a href="{{ route('news') }}">ACTUALITES</a></li>
					<li class="{{ $page == 'my_store' ? 'active' : '' }}"><a href="{{ route('my-shop') }}">BOUTIQUE</a></li>
					<li class="{{-- $page=='my_store'?'active':'' --}}"><a href="{{-- route('my-shop') --}}">BLOG</a></li>
					{{-- <li><a href="contact.html">CONTACT</a></li> --}}
				</ul>
			</nav>
		</div>
    </div>