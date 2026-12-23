@extends('layouts.master')

@section('content')
	<div class="section banner">
		<div class="row visible-xs visible-sm" style="margin-top: 4rem; margin-bottom: 0; margin-left: 0.7rem; margin-right: 0.4rem;">
			<div class="col-xs-12">
				<a href="{{ route('home') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Accueil</a>
				<a href="{{ route('objectives') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Nos valeurs et objectifs</a>
				<a href="{{ route('about') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">A propos</a>
				<a href="{{ route('beMember') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Devenir membre</a>
				<a href="{{ route('staff') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Staff</a>
				<a href="{{ route('administration') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Administration</a>
				<a href="{{ route('team') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Equipe</a>
				<a href="{{ route('gallery') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Galerie</a>
				<a href="{{ route('news') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Actualités</a>
				<a href="{{ route('my-shop') }}" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Boutique</a>
				<a href="#" class="btn btn-sm btn-danger text-uppercase" style="margin-right: 0.7rem; margin-bottom: 0.7rem;">Blog</a>
			</div>
		</div>
	</div>
    <!-- BANNER -->
	<div class="section banner" style="margin-top: 0;">
		<div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
			<!-- Indicators -->
			<ol class="carousel-indicators">
				<li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
				<li data-target="#carousel-example-generic" data-slide-to="1"></li>
				<li data-target="#carousel-example-generic" data-slide-to="2"></li>
				<li data-target="#carousel-example-generic" data-slide-to="3"></li>
				<li data-target="#carousel-example-generic" data-slide-to="4"></li>
				<li data-target="#carousel-example-generic" data-slide-to="5"></li>
			</ol>

			<!-- Wrapper for slides -->
			<div class="carousel-inner" role="listbox">
				@foreach ($images as $image)
					<div class="item {{ $image->id == 1 ? 'active' : '' }}">
						<img src="{{ asset('storage/app/public/'.$image->name) }}" alt="échec de chargement d'image">
						<div class="carousel-caption">
							<div class="container">
								<div class="wrap-caption">
									@if ($image->id == 1)
										<div class="caption-heading">BIENVENUE A WARAFOOT</div>
									@elseif ($image->id == 2)
										<div class="caption-heading">NOUS SOMMES UN CLUB DE FOOTBALL PROFESSIONNEL</div>
									@elseif ($image->id == 3)
										<div class="caption-heading">BIENVENUE A WARAFOOT</div>
									@elseif ($image->id == 4)
										<div class="caption-heading">JEUNESSE WARA SPORTING CLUB</div>
									@elseif ($image->id == 5)
										<div class="caption-heading">BIENVENUE A WARAFOOT</div>
									@else
										<div class="caption-heading">NOUS SOMMES UN CLUB DE FOOTBALL PROFESSIONNEL</div>
									@endif
									<div class="caption-desc">JEUNESSE WARA SPORTING CLUB : PROMOTION DU FOOTBALL A LA BASE ET DE L'EDUCATION</div>
								</div>
							</div>
						</div>
					</div>
				@endforeach
			</div>

			<!-- Controls -->
			<a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
				<span class="fa fa-chevron-left" ></span>
				<span class="sr-only">Previous</span>
			</a>
			<a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
				<span class="fa fa-chevron-right" ></span>
				<span class="sr-only">Next</span>
			</a>
		</div>

		<!-- END CAROUSEL -->
		
    </div>
    
    <div id="loadStateMatch">

	</div>
    
    <div class="section about">
		<div class="container">

			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title" style="margin-bottom: 1.5rem;">
						<h2 class="lead">A PROPOS DU CENTRE</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<p style="margin-bottom: 3rem;">
						{{ $about_text->texte }}
						<a href="{{ route('about') }}" title="" style="border: 1px solid transparent; background-color:red; color: white; padding: 2px 8px; text-decoration: none">Lire plus...</a>
					</p>
				</div>
			</div>
			
			<div class="row">
				<div class="col-sm-12 col-md-4">
					<div style="display: flex; justify-content: center;">
						<h4 style="background-color: rgb(5, 2, 51); color: #fff; align-text: center; padding: 10px 50px;">BOUTIQUE</h4>
					</div>
					<div id="shop-caro" class="owl-carousel owl-theme">
						@foreach ($products as $product)
							<div class="item shop-item">
								<div class="img">
									<img src="{{ asset('storage/app/public/'.$product->image) }}" alt="" class="img-responsive" />
								</div>
								<div class="description">
									<div class="collection-name">
										<strong>NOUVELLES</strong> COLLECTIONS
										<div class="category">
											{{ $product->product_type->name }}
										</div>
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
				
				<div class="col-sm-12 col-md-8">
					
					<div class="bs-example bs-example-tabs visible-md visible-lg" data-example-id="togglable-tabs">
						<ul id="myTabs" class="nav nav-tabs" role="tablist">
							<li class="active"><a href="#match" id="match-tab" role="tab" data-toggle="tab" aria-controls="match" aria-expanded="true">LES PROCHAINS MATCHES</a></li>
							<li><a href="#training" role="tab" id="training-tab" data-toggle="tab" aria-controls="training">PROGRAMME D'ENTRAINEMENT</a></li>
							<li><a href="#league" role="tab" id="league-tab" data-toggle="tab" aria-controls="league">CLASSEMENT</a></li>
						</ul>
						<div id="myTabContent" class="tab-content tab-content-bg">
							<div role="tabpanel" class="tab-pane fade in active" id="match" aria-labelledBy="match-tab">
								<div class="table-responsive">
									<table class="table table-striped">
										<tbody>
											@if (count($all_matches) == 0)
												<tr>
													<td colspan="5" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">Aucun match programmé</b></td>
												</tr>
											@else
												@if (count($matches) > 0)
													<tr>
														<td colspan="5" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">Matchs Simple</b></td>
													</tr>
													@foreach ($matches as $matche)
														<?php
															$month_s = \Illuminate\Support\Str::substr($matche->date_match, 0, 2);
					
															$jour_s =  \Illuminate\Support\Str::substr($matche->date_match, 3, 2);
					
															$month_s = intval($month_s);
															$mois_s = '';
															switch ($month_s) {
																case 1:
																	$mois_s = 'Janvier';
																	break;
																case 2:
																	$mois_s = 'Fevrier';
																	break;
																case 3:
																	$mois_s = 'Mars';
																	break;
																case 4:
																	$mois_s = 'Avril';
																	break;
																case 5:
																	$mois_s = 'Mai';
																	break;
																case 6:
																	$mois_s = 'Juin';
																	break;
																case 7:
																	$mois_s = 'Juillet';
																	break;
																case 8:
																	$mois_s = 'Août';
																	break;
																case 9:
																	$mois_s = 'Septembre';
																	break;
																case 10:
																	$mois_s = 'Octobre';
																	break;
																case 11:
																	$mois_s = 'Novembre';
																	break;
																case 12:
																	$mois_s = 'Décembre';
																	break;
																default:
																	$mois_s = '....';
																	break;
															}
					
															$heure_s = '';
					
															if (\Illuminate\Support\Str::substr($matche->hour_match, -1, 2) == 'AM') {
																if (\Illuminate\Support\Str::length($matche->hour_match) == 7) {
																	$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 4);
																} else {
																	$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 5);
																}
															} else {
																if (\Illuminate\Support\Str::length($matche->hour_match) == 7) {
																	$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 1);
																	$heure_s = intval($heure_s) + 12;
																	$heure_s = strval($heure_s) . \Illuminate\Support\Str::substr($matche->hour_match, 1, 3);
																} else {
																	$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 2);
																	$heure_s = intval($heure_s) + 12;
																	$heure_s = strval($heure_s) . \Illuminate\Support\Str::substr($matche->hour_match, 2, 3);
																}
															}
														?>
														<tr>
															<td class="tw40"><div class="match-date">{{ $jour_s . ' ' . $mois_s . ' , ' . $heure_s  }}</div></td>
															<td><div class="match-title text-right">{{ $matche->teamone }}</div></td>
															<td><div class="text-center">VS</div></td>
															<td><div class="match-title color-red">{{ $matche->teamtwo }}</div></td>
															<td><div class="text-center" style="font-size:0.8rem;">{{ $matche->location }}</div></td>
														</tr>
													@endforeach
												@endif
												@if (count($competitions) > 0)
													@foreach ($competitions as $competition)
														<?php
															$competition_matches = \App\Matche::where([
																['status', 'program'],
																['competition_id', $competition->id],
															])->orderBy('matchday_timestamp')
															->get();
														?>
														@if (count($competition_matches) > 0)
															<tr>
																<td colspan="5" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">{{ $competition->name }}</b></td>
															</tr>

															@foreach ($competition_matches as $competition_match)
																<?php
																	$month_c = \Illuminate\Support\Str::substr($competition_match->date_match, 0, 2);
							
																	$jour_c =  \Illuminate\Support\Str::substr($competition_match->date_match, 3, 2);
							
																	$month_c = intval($month_c);
																	$mois_c = '';
																	switch ($month_c) {
																		case 1:
																			$mois_c = 'Janvier';
																			break;
																		case 2:
																			$mois_c = 'Fevrier';
																			break;
																		case 3:
																			$mois_c = 'Mars';
																			break;
																		case 4:
																			$mois_c = 'Avril';
																			break;
																		case 5:
																			$mois_c = 'Mai';
																			break;
																		case 6:
																			$mois_c = 'Juin';
																			break;
																		case 7:
																			$mois_c = 'Juillet';
																			break;
																		case 8:
																			$mois_c = 'Août';
																			break;
																		case 9:
																			$mois_c = 'Septembre';
																			break;
																		case 10:
																			$mois_c = 'Octobre';
																			break;
																		case 11:
																			$mois_c = 'Novembre';
																			break;
																		case 12:
																			$mois_c = 'Décembre';
																			break;
																		default:
																			$mois_c = '....';
																			break;
																	}
							
																	$heure_c = '';
							
																	if (\Illuminate\Support\Str::substr($competition_match->hour_match, -1, 2) == 'AM') {
																		if (\Illuminate\Support\Str::length($competition_match->hour_match) == 7) {
																			$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 4);
																		} else {
																			$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 5);
																		}
																	} else {
																		if (\Illuminate\Support\Str::length($competition_match->hour_match) == 7) {
																			$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 1);
																			$heure_c = intval($heure_c) + 12;
																			$heure_c = strval($heure_c) . \Illuminate\Support\Str::substr($competition_match->hour_match, 1, 3);
																		} else {
																			$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 2);
																			$heure_c = intval($heure_c) + 12;
																			$heure_c = strval($heure_c) . \Illuminate\Support\Str::substr($competition_match->hour_match, 2, 3);
																		}
																	}
																?>
																<tr>
																	<td class="tw40"><div class="match-date">{{ $jour_c . ' ' . $mois_c . ' , ' . $heure_c  }}</div></td>
																	<td><div class="match-title text-right">{{ $competition_match->teamone }}</div></td>
																	<td><div class="text-center">VS</div></td>
																	<td><div class="match-title color-red">{{ $competition_match->teamtwo }}</div></td>
																	<td><div class="text-center" style="font-size:0.8rem;">{{ $competition_match->location }}</div></td>
																</tr>
															@endforeach
														@endif
													@endforeach
												@endif
											@endif
										</tbody>
									</table>
								
								</div>
							</div>
							<div role="tabpanel" class="tab-pane fade" id="training" aria-labelledBy="training-tab">
								<div class="table-responsive">
									<table class="table table-striped">
										<tbody>
											@foreach ($training_programs as $training_program)
												<tr>
													<td class="tw40"><div class="match-date">{{ $training_program->day . ' ' . $training_program->hour }} </div></td>
													<td><div class="match-title">{{ $training_program->name }}</div></td>
												</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
							<div role="tabpanel" class="tab-pane fade" id="league" aria-labelledBy="league-tab">
								<div class="table-responsive">
									<table class="table table-striped">
										<thead>
											<tr>
												<td class="tw90">EQUIPE</td>
												<td class="tw10">POINT</td>
											</tr>
										</thead>
										<tbody>
											@foreach ($tourneys as $tourney)
												<tr>
													<td colspan="5" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">{{ $tourney->name }}</b></td>
												</tr>
												<?php $rang = 0 ?>
												@foreach ($tourney->crews()->orderByDesc('point')->get() as $crew)
													<?php $rang = $rang + 1; ?>
													<tr>
														<td><div class="match-title {{ count($tourney->crews) == $rang ? 'color-red' : '' }}">{{ $rang . '. ' . $crew->name }}</div></td>
														<td><div class="match-title">{{ $crew->point }}</div></td>
													</tr>
												@endforeach
											@endforeach																		
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div><!-- /example -->

					{{-- tableaux s'affichant qu'en petit écran  --}}

					<div id="xssmtraining" class="visible-xs visible-sm">
						<div style="display: flex; justify-content: center;">
							<h4 style="background-color: rgb(5, 2, 51); color: #fff; align-text: center; padding: 10px 50px;">PROGRAMME D'ENTRAINEMENT DU CLUB WARA</h4>
						</div>
						<div class="tab-content-bg" style="padding: 20px 20px">
							<div class="table-responsive">
								<table class="table table-striped">
									<tbody>
										@foreach ($training_programs as $training_program)
											<tr>
												<td class="tw40"><div class="match-date">{{ $training_program->day . ' ' . $training_program->hour }} </div></td>
												<td><div class="match-title">{{ $training_program->name }}</div></td>
											</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<div id="xssmmatch" class="visible-xs visible-sm" style="margin-top: 2.5rem;">
						<div style="display: flex; justify-content: center;">
							<h4 style="background-color: rgb(5, 2, 51); color: #fff; align-text: center; padding: 10px 50px;">LES PROCHAINS MATCHS</h4>
						</div>
						<div class="tab-content-bg" style="padding: 20px 20px;">
							<div class="table-responsive">
								<table class="table table-striped">
									<tbody>
										@if (count($all_matches) == 0)
												<tr>
													<td colspan="4" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">Aucun match programmé</b></td>
												</tr>
										@else
											@if (count($matches) > 0)
												<tr>
													<td colspan="4" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">Matchs Simple</b></td>
												</tr>
												@foreach ($matches as $matche)
													<?php
														$month_s = \Illuminate\Support\Str::substr($matche->date_match, 0, 2);
				
														$jour_s =  \Illuminate\Support\Str::substr($matche->date_match, 3, 2);
				
														$month_s = intval($month_s);
														$mois_s = '';
														switch ($month_s) {
															case 1:
																$mois_s = 'Janvier';
																break;
															case 2:
																$mois_s = 'Fevrier';
																break;
															case 3:
																$mois_s = 'Mars';
																break;
															case 4:
																$mois_s = 'Avril';
																break;
															case 5:
																$mois_s = 'Mai';
																break;
															case 6:
																$mois_s = 'Juin';
																break;
															case 7:
																$mois_s = 'Juillet';
																break;
															case 8:
																$mois_s = 'Août';
																break;
															case 9:
																$mois_s = 'Septembre';
																break;
															case 10:
																$mois_s = 'Octobre';
																break;
															case 11:
																$mois_s = 'Novembre';
																break;
															case 12:
																$mois_s = 'Décembre';
																break;
															default:
																$mois_s = '....';
																break;
														}
				
														$heure_s = '';
				
														if (\Illuminate\Support\Str::substr($matche->hour_match, -1, 2) == 'AM') {
															if (\Illuminate\Support\Str::length($matche->hour_match) == 7) {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 4);
															} else {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 5);
															}
														} else {
															if (\Illuminate\Support\Str::length($matche->hour_match) == 7) {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 1);
																$heure_s = intval($heure_s) + 12;
																$heure_s = strval($heure_s) . \Illuminate\Support\Str::substr($matche->hour_match, 1, 3);
															} else {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 2);
																$heure_s = intval($heure_s) + 12;
																$heure_s = strval($heure_s) . \Illuminate\Support\Str::substr($matche->hour_match, 2, 3);
															}
														}
													?>
													<tr>
														<td class="tw40"><div class="match-date">{{ $jour_s . ' ' . $mois_s . ' , ' . $heure_s  }}</div></td>
														<td><div class="match-title text-right">{{ $matche->teamone }}</div></td>
														<td><div class="text-center">VS</div></td>
														<td><div class="match-title color-red">{{ $matche->teamtwo }}</div></td>
													</tr>
												@endforeach
											@endif

											@if (count($competitions) > 0)
												@foreach ($competitions as $competition)
													<?php
														$competition_matches = \App\Matche::where([
															['status', 'program'],
															['competition_id', $competition->id]
														])->orderBy('matchday_timestamp')
														->get();
													?>
													@if (count($competition_matches) > 0)
														<tr>
															<td colspan="4" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">{{ $competition->name }}</b></td>
														</tr>

														@foreach ($competition_matches as $competition_match)
															<?php
																$month_c = \Illuminate\Support\Str::substr($competition_match->date_match, 0, 2);
						
																$jour_c =  \Illuminate\Support\Str::substr($competition_match->date_match, 3, 2);
						
																$month_c = intval($month_c);
																$mois_c = '';
																switch ($month_c) {
																	case 1:
																		$mois_c = 'Janvier';
																		break;
																	case 2:
																		$mois_c = 'Fevrier';
																		break;
																	case 3:
																		$mois_c = 'Mars';
																		break;
																	case 4:
																		$mois_c = 'Avril';
																		break;
																	case 5:
																		$mois_c = 'Mai';
																		break;
																	case 6:
																		$mois_c = 'Juin';
																		break;
																	case 7:
																		$mois_c = 'Juillet';
																		break;
																	case 8:
																		$mois_c = 'Août';
																		break;
																	case 9:
																		$mois_c = 'Septembre';
																		break;
																	case 10:
																		$mois_c = 'Octobre';
																		break;
																	case 11:
																		$mois_c = 'Novembre';
																		break;
																	case 12:
																		$mois_c = 'Décembre';
																		break;
																	default:
																		$mois_c = '....';
																		break;
																}
						
																$heure_c = '';
						
																if (\Illuminate\Support\Str::substr($competition_match->hour_match, -1, 2) == 'AM') {
																	if (\Illuminate\Support\Str::length($competition_match->hour_match) == 7) {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 4);
																	} else {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 5);
																	}
																} else {
																	if (\Illuminate\Support\Str::length($competition_match->hour_match) == 7) {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 1);
																		$heure_c = intval($heure_c) + 12;
																		$heure_c = strval($heure_c) . \Illuminate\Support\Str::substr($competition_match->hour_match, 1, 3);
																	} else {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 2);
																		$heure_c = intval($heure_c) + 12;
																		$heure_c = strval($heure_c) . \Illuminate\Support\Str::substr($competition_match->hour_match, 2, 3);
																	}
																}
															?>
															<tr>
																<td class="tw40"><div class="match-date">{{ $jour_c . ' ' . $mois_c . ' , ' . $heure_c  }}</div></td>
																<td><div class="match-title text-right">{{ $competition_match->teamone }}</div></td>
																<td><div class="text-center">VS</div></td>
																<td><div class="match-title color-red">{{ $competition_match->teamtwo }}</div></td>
															</tr>
														@endforeach
													@endif
												@endforeach
											@endif
										@endif

										{{-- @if (count($all_matches) == 0)
												<tr>
													<td colspan="4" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">Aucun match programmé</b></td>
												</tr>
										@else
											@if (count($matches) > 0)
												<tr>
													<td colspan="4" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">Matchs Simple</b></td>
												</tr>
												@foreach ($matches as $matche)
													<php
														$month_s = \Illuminate\Support\Str::substr($matche->date_match, 0, 2);
				
														$jour_s =  \Illuminate\Support\Str::substr($matche->date_match, 3, 2);
				
														$month_s = intval($month_s);
														$mois_s = '';
														switch ($month_s) {
															case 1:
																$mois_s = 'Janvier';
																break;
															case 2:
																$mois_s = 'Fevrier';
																break;
															case 3:
																$mois_s = 'Mars';
																break;
															case 4:
																$mois_s = 'Avril';
																break;
															case 5:
																$mois_s = 'Mai';
																break;
															case 6:
																$mois_s = 'Juin';
																break;
															case 7:
																$mois_s = 'Juillet';
																break;
															case 8:
																$mois_s = 'Août';
																break;
															case 9:
																$mois_s = 'Septembre';
																break;
															case 10:
																$mois_s = 'Octobre';
																break;
															case 11:
																$mois_s = 'Novembre';
																break;
															case 12:
																$mois_s = 'Décembre';
																break;
															default:
																$mois_s = '....';
																break;
														}
				
														$heure_s = '';
				
														if (\Illuminate\Support\Str::substr($matche->hour_match, -1, 2) == 'AM') {
															if (\Illuminate\Support\Str::length($matche->hour_match) == 7) {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 4);
															} else {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 5);
															}
														} else {
															if (\Illuminate\Support\Str::length($matche->hour_match) == 7) {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 1);
																$heure_s = intval($heure_s) + 12;
																$heure_s = strval($heure_s) . \Illuminate\Support\Str::substr($matche->hour_match, 1, 3);
															} else {
																$heure_s = \Illuminate\Support\Str::substr($matche->hour_match, 0, 2);
																$heure_s = intval($heure_s) + 12;
																$heure_s = strval($heure_s) . \Illuminate\Support\Str::substr($matche->hour_match, 2, 3);
															}
														}
													?>
													<tr>
														<td class="tw40"><div class="match-date">{{ $jour_s . ' ' . $mois_s . ' , ' . $heure_s  }}</div></td>
														<td><div class="match-title text-right">{{ $matche->teamone }}</div></td>
														<td><div class="text-center">VS</div></td>
														<td><div class="match-title color-red">{{ $matche->teamtwo }}</div></td>
													</tr>
												@endforeach
											@endif

											@if (count($competitions) > 0)
												@foreach ($competitions as $competition)
													<php
														$competition_matches = \App\Matche::where([
															['status', 'program'],
															['competition_id', $competition->id],
															['matchday_timestamp', '>=', time()]
														])->orderBy('matchday_timestamp')
														->get();
													?>
													@if (count($competition_matches) > 0)
														<tr>
															<td colspan="4" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">{{ $competition->name }}</b></td>
														</tr>

														@foreach ($competition_matches as $competition_match)
															<php
																$month_c = \Illuminate\Support\Str::substr($competition_match->date_match, 0, 2);
						
																$jour_c =  \Illuminate\Support\Str::substr($competition_match->date_match, 3, 2);
						
																$month_c = intval($month_c);
																$mois_c = '';
																switch ($month_c) {
																	case 1:
																		$mois_c = 'Janvier';
																		break;
																	case 2:
																		$mois_c = 'Fevrier';
																		break;
																	case 3:
																		$mois_c = 'Mars';
																		break;
																	case 4:
																		$mois_c = 'Avril';
																		break;
																	case 5:
																		$mois_c = 'Mai';
																		break;
																	case 6:
																		$mois_c = 'Juin';
																		break;
																	case 7:
																		$mois_c = 'Juillet';
																		break;
																	case 8:
																		$mois_c = 'Août';
																		break;
																	case 9:
																		$mois_c = 'Septembre';
																		break;
																	case 10:
																		$mois_c = 'Octobre';
																		break;
																	case 11:
																		$mois_c = 'Novembre';
																		break;
																	case 12:
																		$mois_c = 'Décembre';
																		break;
																	default:
																		$mois_c = '....';
																		break;
																}
						
																$heure_c = '';
						
																if (\Illuminate\Support\Str::substr($competition_match->hour_match, -1, 2) == 'AM') {
																	if (\Illuminate\Support\Str::length($competition_match->hour_match) == 7) {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 4);
																	} else {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 5);
																	}
																} else {
																	if (\Illuminate\Support\Str::length($competition_match->hour_match) == 7) {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 1);
																		$heure_c = intval($heure_c) + 12;
																		$heure_c = strval($heure_c) . \Illuminate\Support\Str::substr($competition_match->hour_match, 1, 3);
																	} else {
																		$heure_c = \Illuminate\Support\Str::substr($competition_match->hour_match, 0, 2);
																		$heure_c = intval($heure_c) + 12;
																		$heure_c = strval($heure_c) . \Illuminate\Support\Str::substr($competition_match->hour_match, 2, 3);
																	}
																}
															?>
															<tr>
																<td class="tw40"><div class="match-date">{{ $jour_c . ' ' . $mois_c . ' , ' . $heure_c  }}</div></td>
																<td><div class="match-title text-right">{{ $competition_match->teamone }}</div></td>
																<td><div class="text-center">VS</div></td>
																<td><div class="match-title color-red">{{ $competition_match->teamtwo }}</div></td>
															</tr>
														@endforeach
													@endif
												@endforeach
											@endif
										@endif --}}
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<div id="xssmclassement" class="visible-xs visible-sm" style="margin-top: 2.5rem;">
						<div style="display: flex; justify-content: center;">
							<h4 style="background-color: rgb(5, 2, 51); color: #fff; align-text: center; padding: 10px 50px;">CLASSEMENT</h4>
						</div>
						<div class="tab-content-bg" style="padding: 20px 20px">
							<div class="table-responsive">
								<table class="table table-striped">
									<thead>
										<tr>
											<td class="tw90">EQUIPE</td>
											<td class="tw10">POINT</td>
										</tr>
									</thead>
									<tbody>
										@foreach ($tourneys as $tourney)
											<tr>
												<td colspan="5" class="text-center text-uppercase"><b style="color: rgb(6, 6, 80);">{{ $tourney->name }}</b></td>
											</tr>
											<?php $rang = 0 ?>
											@foreach ($tourney->crews()->orderByDesc('point')->get() as $crew)
												<?php $rang = $rang + 1; ?>
												<tr>
													<td><div class="match-title {{ count($tourney->crews) == $rang ? 'color-red' : '' }}">{{ $rang . '. ' . $crew->name }}</div></td>
													<td><div class="match-title">{{ $crew->point }}</div></td>
												</tr>
											@endforeach
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				
				
			</div>
		</div>
    </div>
    
	@if (count($videos) > 0)
		<div class="section video bg-section">
			<div class="container">
				<div class="row">
					<div class="col-sm-12 col-md-12">
						<div class="page-title" style="margin-bottom: 2rem;">
							<h2 class="lead" style="color: #fff;">DERNIERE VIDEO</h2>
							<div class="border-style"></div>
						</div>
					</div>
				</div>
				<div class="row">
					@foreach($videos as $video)
						<div class="col-sm-12 col-md-4" style="margin-bottom: 2rem;">
							<h1 class="text-center lead" style="color: rgb(232, 238, 232); background-color: rgba(5, 2, 51, 0.7); padding-top: 10px; padding-bottom: 10px; font-size: 1rem;"><strong class="text-uppercase">{{ $video->title }}</strong></h1>
								<!-- 16:9 aspect ratio -->
							<div class="embed-responsive embed-responsive-16by9">
								<iframe class="embed-responsive-item" src="https://www.youtube.com/embed/{{ $video->link }}"></iframe>
							</div>
		
						</div>
					@endforeach	
				</div>
				
			</div>
		</div>
	@endif
    
    <div class="section player" >
		<div class="container">
			<div class="row" style="margin-bottom: 0;">
				<div class="col-sm-12 col-md-12">
					<div class="page-title" style="margin-bottom: 1.6rem;">
						<h2 class="lead">NOS JOUEURS</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			
			<div class="row text-center" style="margin-top: 0;">
				<div class="col-xs-12">
					@foreach ($teams as $team)
						<a href="#" class="btn btn-md btn-danger text-uppercase" id="button_team{{ $team->id }}" style="margin-right: 0.7rem; padding: 0.5rem 2.5rem; margin-bottom: 0.7rem; color: white;" onclick="event.preventDefault(); showTeamList({{ $team->id }})">{{ $team->name }}</a>
					@endforeach
				</div>
				
				{{-- <div id="player-caro" class="owl-carousel owl-theme">
				
					@foreach ($players as $player)
						<div class="item player-item">
							<div class="gambar">
								<center><img src="{{ asset('storage/app/public/'.$player->image) }}" alt="" class="img-responsive"></center>
							</div>
							<div class="item-body">
								<div class="name">
									{{ $player->firstname . ' ' . $player->lastname }}
								</div>
								<div class="position" style="color: white;">
									{{ $player->position }}
								</div>
							</div>
						</div>
					@endforeach
					
				</div> --}}
			</div>

			<div class="row" style="margin-top: 1.5rem;">
				<div class="col-xs-12" style="justify-content: center; display: flex;">
					@foreach ($teams as $team)
						<div class="teams tab-team-bg hidden" id="team-{{ $team->id }}">
							<div class="nav-team" id="equipe{{ $team->id }}-nav">
								@foreach ($players as $player)
									@if ($player->team_id == $team->id)
										<?php 
											$pos = '';
											if ($player->position == 'Gardien') {
												$pos = 'gk';
											} elseif ($player->position == 'Defenseur' || $player->position == 'Défenseur') {
												$pos = 'cb';
											} elseif ($player->position == 'Ailier droit' || $player->position == 'Ailier gauche' || $player->position == 'Milieu defensif' || $player->position == 'Milieu offensif' || $player->position == 'Milieu') {
												$pos = 'rmf';
											} elseif ($player->position == 'Attaquant') {
												$pos = 'cf';
											} else {
												$pos = 'rmf';
											}
										?>
										<div class="position active">
											<a title="" class="text-left" data-toggle="modal" data-target="#player{{ $player->id }}"><span class="{{ $pos }}">{{ $player->position }}</span> {{ $player->bib }}. {{ $player->lastname . ' ' . $player->firstname }}</a>
										</div>
										<div class="modal fade" id="player{{ $player->id }}" role="dialog" style="margin-top: 5rem;">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="modal-header">
														<button type="button" class="close" data-dismiss="modal">&times;</button>
														<h4 class="modal-title">{{ $player->bib . '. ' . $player->lastname }}</h4>
													</div>
													<div class="modal-body">
														<center><img src="{{ asset('storage/app/public/'.$player->image) }}" alt="" class="img-responsive" /></center>
													</div>
													<div class="modal-footer tab-team-bg2" style="color: #fff;">
														<p class="text-left"><span class="title" style="font-weight: bold">NATIONALITE : </span>{{ \Illuminate\Support\Str::upper($player->nationality) }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">PLAGE D'ÂGE : </span>{{ \Illuminate\Support\Str::substr($player->birth_date, 3, 2) . '/'. \Illuminate\Support\Str::substr($player->birth_date, 0, 2) . '/' . \Illuminate\Support\Str::substr($player->birth_date, 6) }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">TAILLE : </span>{{ $player->taille }} cm</p>
														<p class="text-left"><span class="title" style="font-weight: bold">POIDS : </span>{{ $player->poids }} kg</p>
														<p class="text-left"><span class="title" style="font-weight: bold">POSITION : </span>{{ $player->position }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">MATCHS JOUES : </span>{{ $player->matchs_played == null ? '0' : $player->matchs_played }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">BUTS {{ $player->position == 'Gardien' ? 'ENCAISSES' : '' }} : </span>{{ $player->goals == null ? '0' : $player->goals }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">CARTON ROUGE : </span>{{ $player->red_card == null ? '0' : $player->red_card }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">CARTON JAUNE : </span>{{ $player->yellow_card == null ? '0' : $player->yellow_card  }}</p>
														<p class="text-left"><span class="title" style="font-weight: bold">INFORMATION </span></p>
														<p class="font-normal">{{ $player->information }}</p>
													</div>
												</div>
											</div>
										</div>
									@endif
								@endforeach
							</div>
						</div>
					@endforeach
				</div>
			</div>
			
			{{-- <div class="player-pagination pagination">
				
				<a href="{{ route('team') }}" title="">Voir l'équipe</a>
			</div> --}}
			
		</div>
    </div>
    
    <div class="section gallery bg-section">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title">
						<h2 class="lead">GALERIE</h2>
						<div class="border-style"></div>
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
			
			<div class="loadmore">
				<a href="{{ route('gallery') }}" title="">Voir plus</a>
			</div>
			
		</div>
    </div>
    
    <div class="section blog">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-6 col-md-offset-3">
					<div class="page-title">
						<h2 class="lead">DERNIERES ACTUALITES</h2>
						<div class="border-style"></div>
					</div>
				</div>
			</div>
			
			<div class="row">

				@foreach ($actualities as $actuality)
					<div class="col-sm-12 col-md-4">
						<div class="blog-item">
							<div class="gambar">
								<div class="date">
									{{ \Carbon\Carbon::parse($actuality->created_at)->locale('fr')->isoFormat('DD MMM, YYYY') }}
								</div>
								<div class="blog-img" style="background-image: url('{{ asset('storage/app/public/'.$actuality->image) }}')"></div>
							</div>
							<div class="item-body">
								<div class="description">
									<p class="lead">
										<a href="#" title="">{{ $actuality->title }}</a>
									</p>
									<a href="{{ route('news.show', $actuality->id) }}" title="" class="readmore">Lire plus</a>
									
								</div>
								
							</div>
						</div>
					</div>
				@endforeach
				
				{{-- <div class="col-sm-12 col-md-4">
					<div class="blog-item">
						<div class="gambar">
							<div class="date">
								Mai 29, 2015
							</div>
							<img src="{{ asset('assets/images/actualites/posts/test3.jpg') }}" alt="" class="img-responsive" />
						</div>
						<div class="item-body">
							<div class="description">
								<p class="lead">
									<a href="news-single.html" title="">Photo de famille des premiers responsables de l'Association des Centres de Football et une partie du bureau administratif du centre JWSC.</a>
								</p>
								<a href="news-single.html" title="" class="readmore">Lire plus</a>
								
							</div>
							
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 col-md-4">
					<div class="blog-item">
						<div class="gambar">
							<div class="date">
								Mai 29, 2015
							</div>
							<img src="{{ asset('assets/images/actualites/posts/test4.jpg') }}" alt="" class="img-responsive" />
						</div>
						<div class="item-body">
							<div class="description">
								<p class="lead">
									<a href="news-single.html" title="">coach Abdel ALI au micro de ADJOGBLE de la TLS au centre à la fin de la finale remportée par les U13 .</a>
								</p>
								<a href="news-single.html" title="" class="readmore">Lire plus</a>
								
							</div>
							
						</div>
					</div>
				</div>
				
				<div class="col-sm-12 col-md-4">
					<div class="blog-item">
						<div class="gambar">
							<div class="date">
								Mai 29, 2015
							</div>
							<img src="{{ asset('assets/images/actualites/posts/test22.jpg') }}" alt="" class="img-responsive" />
						</div>
						<div class="item-body">
							<div class="description">
								<p class="lead">
									<a href="news-single.html" title="">Le Directeur Général de l'Ets TOUT FOURNI en entretien avec le capitaine des U13 en presence du president au centre.</a>
								</p>
								<a href="news-single.html" title="" class="readmore">Lire plus</a>
								
							</div>
							
						</div>
					</div>
				</div> --}}
				
				<div class="loadmore">
					<a href="{{ route('news') }}" title="">Charger Plus</a>
				</div>
				
			</div>
		</div>
    </div>
    
	@include('includes.partners')
	
@endsection

@section('extra-js')
	<script>
		function showTeamList(id) {
			let team_list = document.getElementById('team-' + id);
			let button_team = document.getElementById('button_team' + id);
			let teams = document.getElementsByClassName('vu');
			let button_teamClicked = document.getElementsByClassName('btn-teamClicked');

			$(document).ready(function () {
				$(teams).each(function() {
					$(this).removeClass('vu');
					$(this).addClass('hidden');
				});
				$(button_teamClicked).each(function () {
					$(this).removeClass('btn-teamClicked');
					$(this).addClass('btn-danger');
				});
				$(team_list).removeClass('hidden');
				$(button_team).removeClass('btn-danger');
				$(button_team).addClass('btn-teamClicked');
				$(team_list).addClass('vu');
			});
		}

		$(document).ready(function () {
			setInterval(() => {
				$.ajax({
					type : "GET",
					url: "{{ route('loadStateMatchs') }}",
					success: function (status) {
						$('#loadStateMatch').html(status);
					}
				});
			}, 1000);
		});
	</script>
@endsection