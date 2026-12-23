@php
    $digits = preg_replace('/\D/', '', (string) $person->mobile_phone);
    $digits = preg_replace('/^00/', '', $digits);
    $digits = strlen($digits) === 8 ? '228'.$digits : $digits;
    $fullname = trim(preg_replace('/\s+/', ' ', $person->lastname.' '.$person->firstname));
@endphp
<article class="person">
    <img src="{{ \App\Photo::url($person->image, 480) }}" alt="{{ $fullname }}" loading="lazy">
    <h2>{{ $fullname }}</h2>
    <p>{{ trim(preg_replace('/\s+/', ' ', $role)) }}</p>
    <div class="person-links">
        @if ($digits)<a class="link" href="tel:+{{ $digits }}">Appeler</a>@endif
        @if ($person->facebook)<a class="link" href="{{ $person->facebook }}">Facebook</a>@endif
        @if ($person->twitter)<a class="link" href="{{ $person->twitter }}">Twitter</a>@endif
    </div>
</article>
