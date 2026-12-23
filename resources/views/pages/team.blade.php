@extends('layouts.master')

@section('content')
    <div class="section subbanner">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <div class="caption">EQUIPE</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ABOUT SECTION -->
	<div class="section singlepage">
		<div class="container">
			
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="page-title" style="margin-bottom: 2rem;">
						<h2 class="lead">EQUIPE</h2>
						<div class="border-style"></div>
						@if (count($teams) > 0)
							<div class="text-center" style="margin-top: 2rem;">
								@foreach ($teams as $team)
									<a href="#" class="btn btn-md btn-danger text-uppercase" id="button_team{{ $team->id }}" style="margin-right: 0.7rem; padding: 0.5rem 2.5rem; margin-bottom: 0.7rem; color: white;" onclick="event.preventDefault(); showTeamList({{ $team->id }})">{{ $team->name }}</a>
								@endforeach
							</div>
						@endif
						@if (count($teams) > 0)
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
															<div class="modal-dialog modal-sm">
																<div class="modal-content">
																	<div class="modal-header">
																		<button type="button" class="close" data-dismiss="modal">&times;</button>
																		<h4 class="modal-title text-left">{{ $player->bib . '. ' . $player->lastname }}</h4>
																	</div>
																	<div class="modal-body">
																		<img src="{{ asset('storage/app/public/'.$player->image) }}" alt="" class="img-responsive" />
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
						@endif	
						<div class="page-description">
							<p>{{ $team_text->texte }}</p>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">		
				<div class="col-sm-12 col-md-12">
					{{-- <div class="team-tab" data-example-id="togglable-tabs">
						<ul id="myTabs" class="nav nav-tabs nav-tabs-team" role="tablist">
							@foreach($teams as $team)
								<li class="{{ $team->id == '1' ? 'active' : '' }}"><a href="#equipe{{ $team->id }}" id="equipe{{ $team->id }}-tab" role="tab" data-toggle="tab" aria-controls="equipe{{ $team->id }}" aria-expanded="true">{{ \Illuminate\Support\Str::upper($team->name) }}</a></li>
							@endforeach
						</ul>
						<div id="myTabContent" class="tab-content tab-team tab-team-bg">
							@foreach ($teams as $team)
								<div role="tabpanel" class="tab-pane fade in {{ $team->id == '1' ? 'active' : '' }}" id="equipe{{ $team->id }}" aria-labelledBy="equipe{{ $team->id }}-tab">
									<div class="teams">
										<div class="nav-team" id="equipe{{ $team->id }}-nav">
											@foreach ($players as $player)
												@if ($player->team_id == $team->id)
													<php 
														$pos = '';
														if ($player->position == 'Gardien') {
															$pos = 'gk';
														} elseif ($player->position == 'Defenseur') {
															$pos = 'cb';
														} elseif ($player->position == 'Ailier droit' || $player->position == 'Ailier gauche' || $player->position == 'Milieu defensif' || $player->position == 'Milieu offensif') {
															$pos = 'rmf';
														} elseif ($player->position == 'Attaquant') {
															$pos = 'cf';
														} else {
															$pos = 'rmf';
														}
													?>
													<div class="position active">
														<a title=""><span class="{{ $pos }}">{{ $player->position }}</span> {{ $player->bib }}. {{ $player->lastname . ' ' . $player->firstname }}</a>
													</div>
												@endif
											@endforeach
										</div>
									</div>
									<div class="teams-caro">
										<div id="equipe{{ $team->id }}-team-caro" class="owl-carousel owl-theme">
											@foreach ($players as $player)
												@if ($player->team_id == $team->id)
													<div class="item">
														<div class="teams-image">
															<center><img src="{{ asset('storage/app/public/'.$player->image) }}" alt="" class="img-responsive" /></center>
														</div>
														<div class="teams-description">
															<p><span class="title">NATIONALITE : </span>{{ \Illuminate\Support\Str::upper($player->nationality) }}</p>
															<p><span class="title">DATE DE NAISSANCE : </span>{{ \Illuminate\Support\Str::substr($player->birth_date, 3, 2) . '/'. \Illuminate\Support\Str::substr($player->birth_date, 0, 2) . '/' . \Illuminate\Support\Str::substr($player->birth_date, 6) }}</p>
															<p><span class="title">TAILLE : </span>{{ $player->taille }} cm</p>
															<p><span class="title">POIDS : </span>{{ $player->poids }} kg</p>
															<p><span class="title">POSITION : </span>{{ $player->position }}</p>
															<p><span class="title">MATCHS JOUES : </span>{{ $player->matchs_played == null ? '0' : $player->matchs_played }}</p>
															<p><span class="title">BUTS {{ $player->position == 'Gardien' ? 'ENCAISSES' : '' }} : </span>{{ $player->goals == null ? '0' : $player->goals }}</p>
															<p><span class="title">CARTON ROUGE : </span>{{ $player->red_card == null ? '0' : $player->red_card }}</p>
															<p><span class="title">CARTON JAUNE : </span>{{ $player->yellow_card == null ? '0' : $player->yellow_card  }}</p>
															<p><span class="title">INFORMATION </span></p>
															<p class="font-normal">{{ $player->information }}</p>
														</div>
													</div>
												@endif
											@endforeach
										</div>
									</div>
									<div class="clearfix"></div>
								</div>
							@endforeach
						</div>
					</div><!-- /example --> --}}				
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
	</script>
@endsection