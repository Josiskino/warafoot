(function () {
    'use strict';

    // Phones have their own share sheet, computers get the small menu.
    var phone = navigator.share && window.matchMedia('(pointer: coarse)').matches;

    function close(except) {
        document.querySelectorAll('[data-partage]').forEach(function (box) {
            if (box === except) return;
            box.querySelector('.partage-menu').hidden = true;
            box.querySelector('.partage-btn').setAttribute('aria-expanded', 'false');
        });
    }

    function openMenu(box) {
        var menu = box.querySelector('.partage-menu');
        close(box);
        menu.hidden = !menu.hidden;
        box.querySelector('.partage-btn').setAttribute('aria-expanded', String(!menu.hidden));
        menu.classList.remove('a-droite');
        if (menu.getBoundingClientRect().right > document.documentElement.clientWidth) menu.classList.add('a-droite');
    }

    function copy(text) {
        if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);

        var field = document.createElement('textarea');
        field.value = text;
        field.style.position = 'fixed';
        field.style.opacity = '0';
        document.body.appendChild(field);
        field.select();
        var done = document.execCommand('copy');
        field.remove();
        return done ? Promise.resolve() : Promise.reject();
    }

    document.addEventListener('click', function (event) {
        var box = event.target.closest('[data-partage]');
        if (!box) { close(); return; }

        if (event.target.closest('.partage-btn')) {
            if (!phone) { openMenu(box); return; }
            navigator.share({ title: box.dataset.title, text: box.dataset.title, url: box.dataset.url }).catch(function (error) {
                if (error.name !== 'AbortError') openMenu(box);
            });
            return;
        }

        var button = event.target.closest('[data-copy]');
        if (button) {
            copy(box.dataset.url).then(function () { button.textContent = 'Lien copié'; }, function () { button.textContent = 'Copie impossible'; });
            setTimeout(function () { button.textContent = 'Copier le lien'; close(); }, 1600);
        } else if (event.target.closest('a')) {
            close();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        var open = document.querySelector('.partage-btn[aria-expanded=true]');
        close();
        if (open) open.focus();
    });
})();
