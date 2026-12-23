<!DOCTYPE html>
<html class="no-js" lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Warafoot</title>

    <!-- ==============================================
	Favicons
	=============================================== -->
	<link rel="shortcut icon" href="{{ asset('assets/logos/JWSC LOGO 2-1.png') }}">
	<link rel="apple-touch-icon" href="{{ asset('assets/images/apple-touch-icon.png') }}">
	<link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/images/apple-touch-icon-72x72.png') }}">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/images/apple-touch-icon-114x114.png') }}">

	<!-- ==============================================
	CSS
    =============================================== -->
	<link rel="stylesheet" type="text/css" href="{{ asset("css/bootstrap.css") }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset("css/icofont.css") }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset("css/font-awesome.min.css") }}">
	<link rel="stylesheet" type="text/css" href="{{ asset("css/owl.carousel.css") }}">
	<link rel="stylesheet" type="text/css" href="{{ asset("css/owl.theme.css") }}">
	<link rel="stylesheet" type="text/css" href="{{ asset("css/magnific-popup.css") }}">

	<style>
		.infos-covid {
			position: fixed;
            bottom: 16px;
            right: 15px;
            z-index: 99;
		}

		.dagl-link {
			position: fixed;
            bottom: 70px;
            right: 15px;
            z-index: 99;
		}

		.dagl-link h1 {
			padding: 0.5rem 0.8rem;
			color: white;
			border-radius: 15px;
			background-color: #016146;
		}

		.btn-teamClicked {
			color: #fff;
			background-color: rgb(5, 21, 52);
		}
	</style>
	
	
	<!-- ==============================================
	Google Fonts
	=============================================== -->
	<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,700' rel='stylesheet' type='text/css'>
	
	<!-- ==============================================
	Custom Stylesheet
	=============================================== -->
	<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" />
	
	
	
    <script type="text/javascript" src="{{ asset('js/modernizr.min.js') }}"></script>
</head>
<body>

    <!-- Load page -->
	<div class="animationload">
		<div class="loader"></div>
    </div>
    
    @include('includes.navbar')

    @yield('content')

	<div class="dagl-link">
		<a href="https://www.dagl.tg/" target="_blank">
			<h1>Aller sur DAGL <i class="fa fa-chevron-right"></i></h1>
		</a>
	</div>

	<div class="infos-covid">
        <a href="#!" data-toggle="modal" data-target="#info_covid" style="text-decoration: none;">
            <h6 class="rounded-circle bg-warning text-white" style="padding: 0.5rem 0.8rem; color: white; border-radius: 15px; background-color: rgb(238, 185, 9);">Infos COVID-19</h6>
            {{-- <i class="fa fa-envelope" style="font-size: 50px; color: cornflowerblue;"></i> --}}
        </a>
    </div>

	<div class="modal fade" id="info_covid" role="modal">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">
						<span aria-hidden="true">&times;</span>
					</button>
					<h5 class="modal-title">Informations covid 19</h5>
				</div>
				<div class="modal-body">
					<img src="{{ asset('assets/images/covid/foot-covid-1.jpg') }}" alt="Images covid-19 barrières" class="img-fluid img-responsive w-100">
					{{-- <ul style="list-style: inside">
						<li>
							Lavez-vous les mains très régulièrement (avec de l'eau et du savon, ou du gel hydro-alcoolique).
						</li>
						<li>
							Toussez ou éternuez dans votre coude ou dans un mouchoir.
						</li>
						<li>
							Restez toujours à plus d'un (1) mètre les uns des autres.
						</li>
						<li>
							Utilisez un mouchoir à usage unique et jetez-le dans la poubelle.
						</li>
						<li>
							Saluez sans vous serrer la main, arrêtez les embrassades.
						</li>
						<li>
							Evitez de vous toucher le visage en particulier le nez et la bouche.
						</li>
						<li>
							Portez un masque chirurgical ou en tissu  quand la distance d'un (1) mètre ne peut pas être respectée et dans les lieux où cela est obligatoire.
						</li>
					</ul> --}}
				</div>
			</div>
		</div>
	</div>

    @include('includes.footer')
    

    <script type="text/javascript" src="{{ asset('js/jquery.min.js') }}"></script>
	<script type='text/javascript' src='https://maps.google.com/maps/api/js?sensor=false&#038;ver=4.1.5'></script>
	<script type='text/javascript' src="{{ asset('js/jqBootstrapValidation.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/bootstrap.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/owl.carousel.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/bootstrap-hover-dropdown.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
	
	<script type="text/javascript" src="{{ asset('js/script.js') }}"></script>
	@yield('extra-js')
</body>
</html>