<section class="partners">
    <div class="wrap">
        <h2 class="h-small">Ils soutiennent le centre</h2>
        <ul>
            @foreach ([
                '15' => 'République togolaise', '14' => 'Partenaire institutionnel', '02' => 'Hôtel Wara', '07' => 'ASKO',
                '06' => 'Ets Tout Fourni', '01' => 'GEI Technologie', '04' => 'Togo-Vie', '12' => 'CONFEJES',
                '16' => 'Agence française de développement', '13' => 'RAES',
            ] as $file => $name)
                <li><img src="{{ asset('assets/images/partenaires/'.$file.'.png') }}" alt="{{ $name }}" loading="lazy"></li>
            @endforeach
        </ul>
    </div>
</section>
