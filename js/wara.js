(function () {
    'use strict';

    var all = function (selector, root) { return Array.prototype.slice.call((root || document).querySelectorAll(selector)); };

    /* Menu */
    var burger = document.querySelector('.burger');
    var menu = document.getElementById('menu');
    var openers = all('.sub-open');

    function closeSubs(except) {
        openers.forEach(function (button) { if (button !== except) button.setAttribute('aria-expanded', 'false'); });
    }

    function toggleMenu(open) {
        burger.setAttribute('aria-expanded', String(open));
        burger.querySelector('.burger-label').textContent = open ? 'Fermer' : 'Menu';
        document.documentElement.classList.toggle('menu-on', open);
    }

    burger.addEventListener('click', function () { toggleMenu(burger.getAttribute('aria-expanded') !== 'true'); });
    openers.forEach(function (button) {
        button.addEventListener('click', function () {
            button.setAttribute('aria-expanded', String(button.getAttribute('aria-expanded') !== 'true'));
        });
    });
    document.addEventListener('click', function (event) { if (!event.target.closest('.has-sub')) closeSubs(); });
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        closeSubs();
        if (burger.getAttribute('aria-expanded') === 'true') { toggleMenu(false); burger.focus(); }
    });

    /* Slideshow: the following pictures are only downloaded once the page is ready. */
    all('[data-slides]').forEach(function (box) {
        var slides = all('img', box);
        var stop = box.querySelector('.slides-stop');
        var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (slides.length < 2 || still) { if (stop) stop.hidden = true; return; }

        var current = 0;
        var paused = false;

        function load(image) {
            if (!image.dataset.src) return;
            image.srcset = image.dataset.srcset;
            image.src = image.dataset.src;
            delete image.dataset.src;
        }

        function next() {
            if (paused || document.hidden) return;
            var following = (current + 1) % slides.length;
            var image = slides[following];
            load(image);
            if (!image.complete || !image.naturalWidth) return;
            slides[current].classList.remove('on');
            image.classList.add('on');
            current = following;
            load(slides[(current + 1) % slides.length]);
        }

        window.addEventListener('load', function () { load(slides[1]); setInterval(next, 6000); });
        stop.addEventListener('click', function () {
            paused = !paused;
            stop.textContent = paused ? 'Reprendre' : 'Pause';
            stop.setAttribute('aria-label', paused ? 'Reprendre le diaporama' : 'Pause du diaporama');
        });
    });

    /* Live score */
    var score = document.getElementById('loadStateMatch');
    if (score) {
        setInterval(function () {
            if (document.hidden) return;
            fetch(score.dataset.url).then(function (reply) { return reply.ok ? reply.text() : null; }).then(function (html) {
                if (html !== null && html.trim() !== score.innerHTML.trim()) score.innerHTML = html;
            }).catch(function () { /* the last known score stays on screen */ });
        }, 20000);
    }

    /* Videos: a private or deleted one only gets a 120px stand-in from YouTube, so it stays hidden. */
    all('[data-clips] .clip').forEach(function (clip) {
        var image = clip.querySelector('img');
        function reveal() {
            if (image.naturalWidth <= 120) return;
            clip.hidden = false;
            clip.closest('[data-clips]').hidden = false;
        }
        if (image.complete) reveal(); else image.addEventListener('load', reveal);
    });

    /* The player itself is only loaded when someone presses play. */
    all('[data-video]').forEach(function (button) {
        button.addEventListener('click', function () {
            var frame = document.createElement('iframe');
            frame.src = 'https://www.youtube-nocookie.com/embed/' + button.dataset.video + '?autoplay=1';
            frame.title = button.getAttribute('aria-label');
            frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            frame.allowFullscreen = true;
            button.replaceWith(frame);
        });
    });

    /* Teams */
    all('[data-tabs]').forEach(function (box) {
        var tabs = all('[role=tab]', box);

        function show(tab, focus) {
            tabs.forEach(function (other) {
                var on = other === tab;
                other.setAttribute('aria-selected', String(on));
                other.tabIndex = on ? 0 : -1;
                document.getElementById(other.getAttribute('aria-controls')).hidden = !on;
            });
            if (focus) tab.focus();
        }

        function fromAddress() {
            var tab = tabs.filter(function (item) { return '#' + item.getAttribute('aria-controls') === location.hash; })[0];
            if (tab) { show(tab); box.scrollIntoView(); }
        }

        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () {
                show(tab);
                history.replaceState(null, '', '#' + tab.getAttribute('aria-controls'));
            });
            tab.addEventListener('keydown', function (event) {
                var step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
                if (step) show(tabs[(index + step + tabs.length) % tabs.length], true);
            });
        });
        window.addEventListener('hashchange', fromAddress);
        fromAddress();
    });

    all('[data-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            var card = document.getElementById(button.dataset.open);
            var image = card.querySelector('img[data-src]');
            if (image) { image.src = image.dataset.src; image.removeAttribute('data-src'); }
            card.showModal();
        });
    });
    all('dialog.card').forEach(closeOnBackdrop);

    function closeOnBackdrop(dialog) {
        dialog.addEventListener('click', function (event) { if (event.target === dialog) dialog.close(); });
    }

    /* Gallery */
    all('[data-gallery]').forEach(function (box) {
        var links = all('a', box);
        var viewer = document.createElement('dialog');
        var index = 0;
        viewer.className = 'viewer';
        viewer.setAttribute('aria-label', 'Photos');
        viewer.innerHTML = '<img alt=""><div class="viewer-bar"><button type="button" class="btn" data-step="-1">Précédente</button><span></span><button type="button" class="btn" data-step="1">Suivante</button><button type="button" class="btn btn-line" data-close>Fermer</button></div>';
        document.body.appendChild(viewer);
        closeOnBackdrop(viewer);

        function show(position) {
            index = (position + links.length) % links.length;
            viewer.querySelector('img').src = links[index].href;
            viewer.querySelector('img').alt = links[index].querySelector('img').alt;
            viewer.querySelector('span').textContent = (index + 1) + ' / ' + links.length;
        }

        links.forEach(function (link, position) {
            link.addEventListener('click', function (event) { event.preventDefault(); show(position); viewer.showModal(); });
        });
        viewer.addEventListener('click', function (event) {
            if (event.target.dataset.step) show(index + Number(event.target.dataset.step));
            if ('close' in event.target.dataset) viewer.close();
        });
        viewer.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowRight') show(index + 1);
            if (event.key === 'ArrowLeft') show(index - 1);
        });
    });
})();
