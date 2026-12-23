<footer class="foot">
    <div class="hoops" aria-hidden="true"></div>
    <div class="wrap foot-in">
        <div class="foot-club">
            <img src="{{ asset('assets/logos/JWSC LOGO 2-1.png') }}" alt="" width="96" height="96" loading="lazy">
            <p class="foot-name">Jeunesse Wara<br>Sporting Club</p>
            <p>Promotion du football à la base et de l’éducation.</p>
        </div>
        <nav class="foot-links" aria-label="Pied de page">
            <ul>
                <li><a href="{{ route('about') }}">À propos</a></li>
                <li><a href="{{ route('objectives') }}">Valeurs et objectifs</a></li>
                <li><a href="{{ route('beMember') }}">Devenir membre</a></li>
                <li><a href="{{ route('staff') }}">Staff</a></li>
                <li><a href="{{ route('administration') }}">Administration</a></li>
            </ul>
            <ul>
                <li><a href="{{ route('team') }}">Équipes</a></li>
                <li><a href="{{ route('news') }}">Actualités</a></li>
                <li><a href="{{ route('gallery') }}">Galerie</a></li>
                <li><a href="{{ route('my-shop') }}">Boutique</a></li>
                <li><a href="https://www.dagl.tg/" target="_blank" rel="noopener">Site du DAGL</a></li>
            </ul>
        </nav>
        <div class="foot-contact">
            <p>Nous joindre</p>
            <a class="foot-phone" href="tel:+22890145565">+228 90 14 55 65</a>
            <a href="https://wa.me/22890145565">Écrire sur WhatsApp</a>
        </div>
    </div>
    <div class="wrap foot-end">
        <p>© {{ date('Y') }} JWSC. Tous droits réservés.</p>
        <p>Site réalisé par IBTAGroup</p>
    </div>
</footer>
