// GestRH - interactions de l'interface
(function () {
    'use strict';

    var body = document.body;

    function openNav() {
        body.classList.add('nav-open');
    }

    function closeNav() {
        body.classList.remove('nav-open');
    }

    document.addEventListener('click', function (event) {
        var toggle = event.target.closest('[data-nav-toggle]');
        if (toggle) {
            event.preventDefault();
            body.classList.contains('nav-open') ? closeNav() : openNav();
            return;
        }

        if (event.target.closest('[data-nav-close]')) {
            closeNav();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeNav();
        }
    });

    // Confirmation avant les actions destructives
    document.addEventListener('submit', function (event) {
        var form = event.target;
        var message = form.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    // Les filtres s'appliquent automatiquement au changement
    document.querySelectorAll('form[data-autosubmit] select, form[data-autosubmit] input[type="month"]').forEach(function (field) {
        field.addEventListener('change', function () {
            field.form.submit();
        });
    });

    // Disparition des messages flash
    document.querySelectorAll('[data-flash]').forEach(function (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity .4s ease';
            flash.style.opacity = '0';
            setTimeout(function () { flash.remove(); }, 400);
        }, 6000);
    });
})();
