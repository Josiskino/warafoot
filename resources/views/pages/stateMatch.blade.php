@if ($matchFinished != null || $matchInProgress != null || $nextMatch != null)
		<div class="section stat-facts">
			<div class="bg-overlay">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-10 col-md-offset-1 col-lg-12" style="border: 2px solid rgb(6, 136,23); border-radius: 10px; margin-right:15px; margin-left: 15px; padding-top:40px; background-color: #fff">
							<div class="row" style="padding-top: 10px;">
								@if ($nextMatch != null)
									<?php
										$month = \Illuminate\Support\Str::substr($nextMatch->date_match, 0, 2);

										$jour =  \Illuminate\Support\Str::substr($nextMatch->date_match, 3, 2);

										$month = intval($month);
										$mois = '';
										switch ($month) {
											case 1:
												$mois = 'Janvier';
												break;
											case 2:
												$mois = 'Fevrier';
												break;
											case 3:
												$mois = 'Mars';
												break;
											case 4:
												$mois = 'Avril';
												break;
											case 5:
												$mois = 'Mai';
												break;
											case 6:
												$mois = 'Juin';
												break;
											case 7:
												$mois = 'Juillet';
												break;
											case 8:
												$mois = 'Août';
												break;
											case 9:
												$mois = 'Septembre';
												break;
											case 10:
												$mois = 'Octobre';
												break;
											case 11:
												$mois = 'Novembre';
												break;
											case 12:
												$mois = 'Décembre';
												break;
											default:
												$mois = '....';
												break;
										}

										$heure = '';

										if (\Illuminate\Support\Str::substr($nextMatch->hour_match, -1, 2) == 'AM') {
											if (\Illuminate\Support\Str::length($nextMatch->hour_match) == 7) {
												$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 4);
											} else {
												$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 5);
											}
										} else {
											if (\Illuminate\Support\Str::length($nextMatch->hour_match) == 7) {
												$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 1);
												$heure = intval($heure) + 12;
												$heure = strval($heure) . \Illuminate\Support\Str::substr($nextMatch->hour_match, 1, 3);
											} else {
												$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 2);
												$heure = intval($heure) + 12;
												$heure = strval($heure) . \Illuminate\Support\Str::substr($nextMatch->hour_match, 2, 3);
											}
										}
									?>
								@endif

								<div class="col-xs-12 visible-xs">
									<div class="match-description">
										@if ($nextMatch != null)
											<div class="liga-name" style="margin-bottom: 0.3rem; color:  rgb(5, 2, 51)">PROCHAIN MATCH</div>
											<div class="liga-name" style="margin-top: 0.1rem; font-size: 1.5rem; margin-bottom: 0.1rem; color:  rgb(5, 2, 51)">{{ $nextMatch->competition->name }}</div>
											<div class="liga-date" style="color: rgb(5, 2, 51)">{{ $jour . ' ' . $mois . ' , ' . $heure  }}</div>
											<div class="liga-location" style="margin-top: 0px; color: black">{{ $nextMatch->location }}</div>
										
										@elseif ($matchInProgress != null)
											<div class="liga-name" style="color:  rgb(5, 2, 51)">MATCH EN COURS</div>
											<div class="liga-location" style="margin-top: 0px;">{{ $matchInProgress->location }}</div>
										@elseif ($matchFinished != null)
											<div class="liga-name" style="color:  rgb(5, 2, 51)">MATCH TERMINE</div>
											<div class="liga-location" style="margin-top: 0px; color:  rgb(5, 2, 51)">{{ $matchFinished->location }}</div>
										@endif
									</div>
								</div>
								
								@if ($nextMatch != null)
									<div class="col-xs-12 col-sm-4 col-md-4">
										<div class="match-club-box">
											<div class="match-club-imgBx">
												<img src="{{ asset('storage/app/public/'.$nextMatch->teamone_image) }}" alt="{{ $nextMatch->teamone . ' LOGO' }}" />
											</div>
											<div class="club-name" style="color: #000;">{{ $nextMatch->teamone }}</div>
										</div>
									</div>
									
									<div class="col-sm-4 col-md-4">
										<div class="match-description">
											<div class="liga-name hidden-xs" style="margin-bottom: 0.3rem; color: rgb(5, 2, 51);">PROCHAIN MATCH</div>
											<div class="liga-name hidden-xs" style="margin-top: 0.1rem; font-size: 1.5rem; margin-bottom: 0.1rem; color: rgb(5, 2, 51);">{{ $nextMatch->competition->name }}</div>
											<div class="liga-date hidden-xs" style="color: rgb(5, 2, 51);">{{ $jour . ' ' . $mois . ' , ' . $heure  }}</div>
											<div class="liga-vs">VS</div>
											<div class="liga-location hidden-xs" style="color: rgb(5, 2, 51);">{{ $nextMatch->location }}</div>
										</div>
									</div>
									
									<div class="col-sm-4 col-md-4">
										<div class="match-club-box" style="margin-top: 0px;">
											<div class="match-club-imgBx">
												<img src="{{ asset('storage/app/public/'.$nextMatch->teamtwo_image) }}" alt="{{ $nextMatch->teamtwo . ' LOGO' }}" />
											</div>	
											<div class="club-name" style="color: #000;">{{ $nextMatch->teamtwo }}</div>										
										</div>
									</div>

								@elseif ($matchInProgress != null)
									<?php
										$but_teamone = $matchInProgress->score->teamone;
										$but_teamtwo = $matchInProgress->score->teamtwo;
										$but_teamone = intval($but_teamone);
										$but_teamtwo = intval($but_teamtwo);
									?>
									<div class="col-xs-12 col-sm-3 col-md-3">
										<div class="match-club-box">
											<div class="match-club-imgBx">
												<img src="{{ asset('storage/app/public/'.$matchInProgress->teamone_image) }}" alt="{{ $matchInProgress->teamone . ' LOGO' }}" />
											</div>
											<div class="club-name" style="color: #000">{{ $matchInProgress->teamone }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 style="color: {{ $but_teamone > $but_teamtwo ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;" class="text-center">{{ $but_teamone }}</h2>
                                    </div>
									
									<div class="col-xs-12 col-sm-4 col-md-4">
										<div class="match-description">
											<div class="liga-name hidden-xs" style="color: rgb(5, 2, 51);">MATCH EN COURS</div>
											<div class="liga-vs" style="margin-top: 4rem;">VS</div>
											<div class="liga-location hidden-xs" style="color: rgb(5, 2, 51);">{{ $matchInProgress->location }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 class="text-center" style="color: {{ $but_teamtwo > $but_teamone ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;">{{ $but_teamtwo }}</h2>
                                    </div>
									
									<div class="col-sm-3 col-md-3">
										<div class="match-club-box" style="margin-top: 0px;">
											<div class="match-club-imgBx">
												<img src="{{ asset('storage/app/public/'.$matchInProgress->teamtwo_image) }}" alt="{{ $matchInProgress->teamtwo . ' LOGO' }}" />
											</div>
											<div class="club-name" style="color: #000;">{{ $matchInProgress->teamtwo }}</div>
										</div>
									</div>
								@elseif ($matchFinished != null)
									<?php
										$but_teamone = $matchFinished->score->teamone;
										$but_teamtwo = $matchFinished->score->teamtwo;
										$but_teamone = intval($but_teamone);
										$but_teamtwo = intval($but_teamtwo);
									?>
									<div class="col-xs-12 col-sm-3 col-md-3">
										<div class="match-club-box">
											<div class="match-club-imgBx">
												<img src="{{ asset('storage/app/public/'.$matchFinished->teamone_image) }}" alt="{{ $matchFinished->teamone . ' LOGO' }}" />
											</div>
											<div class="club-name" style="color: #000;">{{ $matchFinished->teamone }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 style="color: {{ $but_teamone > $but_teamtwo ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;" class="text-center">{{ $but_teamone }}</h2>
									</div>
									
									<div class="col-xs-12 col-sm-4 col-md-4">
										<div class="match-description">
											<div class="liga-name hidden-xs" style="color: rgb(5, 2, 51);">MATCH TERMINE</div>
											<div class="liga-vs" style="margin-top: 4rem;">VS</div>
											<div class="liga-location hidden-xs" style="color: rgb(5, 2, 51);">{{ $matchFinished->location }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 class="text-center" style="color: {{ $but_teamtwo > $but_teamone ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;">{{ $but_teamtwo }}</h2>
									</div>
									
									<div class="col-sm-3 col-md-3">
										<div class="match-club-box" style="margin-top: 5px;">
											<div class="match-club-imgBx">
												<img src="{{ asset('storage/app/public/'.$matchFinished->teamtwo_image) }}" alt="{{ $matchFinished->teamtwo . ' LOGO' }}" />
											</div>
											<div class="club-name" style="color: #000;">{{ $matchFinished->teamtwo }}</div>
										</div>
									</div>
								@endif
								{{-- @if ($matchFinished == null || $matchInProgress == null)
									@if ($nextMatch != null)
										<php
											$month = \Illuminate\Support\Str::substr($nextMatch->date_match, 0, 2);

											$jour =  \Illuminate\Support\Str::substr($nextMatch->date_match, 3, 2);

											$month = intval($month);
											$mois = '';
											switch ($month) {
												case 1:
													$mois = 'Janvier';
													break;
												case 2:
													$mois = 'Fevrier';
													break;
												case 3:
													$mois = 'Mars';
													break;
												case 4:
													$mois = 'Avril';
													break;
												case 5:
													$mois = 'Mai';
													break;
												case 6:
													$mois = 'Juin';
													break;
												case 7:
													$mois = 'Juillet';
													break;
												case 8:
													$mois = 'Août';
													break;
												case 9:
													$mois = 'Septembre';
													break;
												case 10:
													$mois = 'Octobre';
													break;
												case 11:
													$mois = 'Novembre';
													break;
												case 12:
													$mois = 'Décembre';
													break;
												default:
													$mois = '....';
													break;
											}

											$heure = '';

											if (\Illuminate\Support\Str::substr($nextMatch->hour_match, -1, 2) == 'AM') {
												if (\Illuminate\Support\Str::length($nextMatch->hour_match) == 7) {
													$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 4);
												} else {
													$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 5);
												}
											} else {
												if (\Illuminate\Support\Str::length($nextMatch->hour_match) == 7) {
													$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 1);
													$heure = intval($heure) + 12;
													$heure = strval($heure) . \Illuminate\Support\Str::substr($nextMatch->hour_match, 1, 3);
												} else {
													$heure = \Illuminate\Support\Str::substr($nextMatch->hour_match, 0, 2);
													$heure = intval($heure) + 12;
													$heure = strval($heure) . \Illuminate\Support\Str::substr($nextMatch->hour_match, 2, 3);
												}
											}
										?>
									@endif
								@endif

								<div class="col-xs-12 visible-xs">
									<div class="match-description">
										@if ($nextMatch != null)
											<div class="liga-name">PROCHAIN MATCH</div>
											<div class="liga-date">{{ $jour . ' ' . $mois . ' , ' . $heure  }}</div>
											<div class="liga-location" style="margin-top: 0px;">{{ $nextMatch->location }}</div>
										
										@elseif ($matchInProgress != null)
											<div class="liga-name">MATCH EN COURS</div>
											<div class="liga-location" style="margin-top: 0px;">{{ $matchInProgress->location }}</div>
										@elseif ($matchFinished != null)
											<div class="liga-name">MATCH TERMINE</div>
											<div class="liga-location" style="margin-top: 0px;">{{ $matchFinished->location }}</div>
										@endif
									</div>
								</div>

								@if ($matchFinished != null)
									<php
										$but_teamone = $matchFinished->score->teamone;
										$but_teamtwo = $matchFinished->score->teamtwo;
										$but_teamone = intval($but_teamone);
										$but_teamtwo = intval($but_teamtwo);
									?>
									<div class="col-sm-3 col-md-3">
										<div class="match-club">
											<img src="{{ asset('storage/app/public/'.$matchFinished->teamone_image) }}" alt="{{ $matchFinished->teamone . ' LOGO' }}" />
											<div class="club-name">{{ $matchFinished->teamone }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 style="color: {{ $but_teamone > $but_teamtwo ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;" class="text-center">{{ $but_teamone }}</h2>
									</div>
									
									<div class="col-sm-4 col-md-4">
										<div class="match-description">
											<div class="liga-name hidden-xs">MATCH TERMINE</div>
											<div class="liga-vs" style="margin-top: 4rem;">VS</div>
											<div class="liga-location hidden-xs">{{ $matchFinished->location }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 class="text-center" style="color: {{ $but_teamtwo > $but_teamone ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;">{{ $but_teamtwo }}</h2>
									</div>
									
									<div class="col-sm-3 col-md-3">
										<div class="match-club" style="margin-top: 0px;">
											<img src="{{ asset('storage/app/public/'.$matchFinished->teamtwo_image) }}" alt="{{ $matchFinished->teamtwo . ' LOGO' }}" />
											<div class="club-name">{{ $matchFinished->teamtwo }}</div>
										</div>
									</div>
								@elseif ($matchInProgress != null)
									<php
										$but_teamone = $matchInProgress->score->teamone;
										$but_teamtwo = $matchInProgress->score->teamtwo;
										$but_teamone = intval($but_teamone);
										$but_teamtwo = intval($but_teamtwo);
									?>
									<div class="col-sm-3 col-md-3">
										<div class="match-club">
											<img src="{{ asset('storage/app/public/'.$matchInProgress->teamone_image) }}" alt="{{ $matchInProgress->teamone . ' LOGO' }}" />
											<div class="club-name">{{ $matchInProgress->teamone }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 style="color: {{ $but_teamone > $but_teamtwo ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;" class="text-center">{{ $but_teamone }}</h2>
                                    </div>
									
									<div class="col-sm-4 col-md-4">
										<div class="match-description">
											<div class="liga-name hidden-xs">MATCH EN COURS</div>
											<div class="liga-vs" style="margin-top: 4rem;">VS</div>
											<div class="liga-location hidden-xs">{{ $matchInProgress->location }}</div>
										</div>
									</div>

									<div class="col-sm-1 col-md-1">
										<h2 class="text-center" style="color: {{ $but_teamtwo > $but_teamone ? 'green' : 'black' }}; font-size: 2.5rem; font-weight: bold; margin-top: 4rem;">{{ $but_teamtwo }}</h2>
                                    </div>
									
									<div class="col-sm-3 col-md-3">
										<div class="match-club" style="margin-top: 0px;">
											<img src="{{ asset('storage/app/public/'.$matchInProgress->teamtwo_image) }}" alt="{{ $matchInProgress->teamtwo . ' LOGO' }}" />
											<div class="club-name">{{ $matchInProgress->teamtwo }}</div>
										</div>
									</div>
								@elseif ($nextMatch != null)
									<div class="col-sm-4 col-md-4">
										<div class="match-club">
											<img src="{{ asset('storage/app/public/'.$nextMatch->teamone_image) }}" alt="{{ $nextMatch->teamone . ' LOGO' }}" />
											<div class="club-name">{{ $nextMatch->teamone }}</div>
										</div>
									</div>
									
									<div class="col-sm-4 col-md-4">
										<div class="match-description">
											<div class="liga-name hidden-xs">PROCHAIN MATCH</div>
											<div class="liga-date hidden-xs">{{ $jour . ' ' . $mois . ' , ' . $heure  }}</div>
											<div class="liga-vs">VS</div>
											<div class="liga-location hidden-xs">{{ $nextMatch->location }}</div>
										</div>
									</div>
									
									<div class="col-sm-4 col-md-4">
										<div class="match-club" style="margin-top: 0px;">
											<img src="{{ asset('storage/app/public/'.$nextMatch->teamtwo_image) }}" alt="{{ $nextMatch->teamtwo . ' LOGO' }}" />
											<div class="club-name">{{ $nextMatch->teamtwo }}</div>
										</div>
									</div>
								@endif --}}
								
							</div>
						</div>
						
					</div>
					
					@if ($nextMatch != null)
						<div style="margin-top: 1.5rem; display:flex; justify-content: center;">
							<div class="btn-group">
								@if ($nextMatch->price != null)
									<a href="#" class="btn dropdown-toggle" data-toggle="dropdown" aria-expanded="false" style="color: #fff; background-color: #f00;">AVOIR MON TICKET</a>
									<ul class="dropdown-menu" role="menu">
										<li><a href="https://wa.me/22890145565?text=J%27aimerai%20avoir%20le%20billet%20du%20prochain%20match"><img src="{{ asset('assets/images/fa-whatsapp.svg') }}" alt="" width="15" style="display: inline-block;"> Par whatsapp</a></li>
										<li><a href="tel:+22890145565"><span class="fa fa-phone"></span> Par appel</a></li>
									</ul>
								@else
									<a href="#" class="btn" style="color: #fff; background-color: #f00;">GRATUIT</a>
								@endif
							</div>
						</div>
					@endif
				</div>
			</div>
		</div>
	@endif