@php
    $match = $matchInProgress ?? $nextMatch ?? $matchFinished;
    $live = $match && $match === $matchInProgress;
    $upcoming = $match && ! $live && $match === $nextMatch;
@endphp
@if ($match)
    <section class="score {{ $live ? 'is-live' : '' }}" aria-label="Match">
        <div class="wrap score-in">
            <div class="score-what">
                <h2>{{ $live ? 'En direct' : ($upcoming ? 'Prochain match' : 'Dernier résultat') }}</h2>
                <p>{{ optional($match->competition)->name }}</p>
            </div>
            <div class="score-board">
                <p class="score-team">
                    <span>{{ $match->teamone }}</span>
                    <img src="{{ asset('storage/app/public/'.$match->teamone_image) }}" alt="" width="64" height="64">
                </p>
                @if ($upcoming)
                    <p class="score-num">{{ optional($match->kickoff)->isoFormat('HH[h]mm') ?? $match->hour_match }}</p>
                @else
                    <p class="score-num"><b>{{ (int) optional($match->score)->teamone }}</b><i>–</i><b>{{ (int) optional($match->score)->teamtwo }}</b></p>
                @endif
                <p class="score-team">
                    <img src="{{ asset('storage/app/public/'.$match->teamtwo_image) }}" alt="" width="64" height="64">
                    <span>{{ $match->teamtwo }}</span>
                </p>
            </div>
            <div class="score-where">
                <p>{{ optional($match->kickoff)->isoFormat('D MMMM YYYY') }}</p>
                <p>{{ $match->location }}</p>
            </div>
        </div>
    </section>
@endif
