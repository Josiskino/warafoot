{{-- Share button of a news article. Expects $actuality; "compact" shows the icon alone. --}}
@php
    $link = route('news.show', $actuality->id);
    $message = $actuality->title."\n".$link;
@endphp
<div class="partage {{ ($compact ?? false) ? 'partage-compact' : '' }}" data-partage data-url="{{ $link }}" data-title="{{ $actuality->title }}">
    <button type="button" class="partage-btn" aria-expanded="false" @if($compact ?? false) aria-label="Partager : {{ $actuality->title }}" title="Partager" @endif>
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 15V3M7.5 7 12 2.7 16.5 7M5 11.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7.5"/></svg>
        @unless($compact ?? false)<span>Partager</span>@endunless
    </button>
    <div class="partage-menu" hidden>
        <a href="https://wa.me/?text={{ rawurlencode($message) }}" target="_blank" rel="noopener">WhatsApp</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($link) }}" target="_blank" rel="noopener">Facebook</a>
        <button type="button" data-copy>Copier le lien</button>
    </div>
</div>
@once
    <link rel="stylesheet" href="{{ asset('css/partage.css') }}?v={{ @filemtime(base_path('css/partage.css')) }}">
    <script src="{{ asset('js/partage.js') }}?v={{ @filemtime(base_path('js/partage.js')) }}" defer></script>
@endonce
