/**
 * ArenaGG · comportamiento del lado del cliente
 *  1. Tema claro/oscuro persistente (localStorage + cookie para que PHP lo lea)
 *  2. Validación de formularios en tiempo real (HTML5 + reglas propias)
 *  3. Modal de confirmación para eliminar
 *  4. Notificaciones (toasts) y contador de caracteres
 */
(function () {
    'use strict';

    // ---------- 1. Tema ----------
    const root = document.documentElement;
    const themeBtn = document.getElementById('themeToggle');

    function applyTheme(theme) {
        root.setAttribute('data-bs-theme', theme);
        try { localStorage.setItem('theme', theme); } catch (e) { /* modo privado */ }
        document.cookie = 'theme=' + theme + ';path=/;max-age=31536000;samesite=lax';
        if (themeBtn) {
            themeBtn.querySelector('i').className = 'bi ' + (theme === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
            themeBtn.title = theme === 'dark' ? themeBtn.dataset.labelLight : themeBtn.dataset.labelDark;
        }
    }

    if (themeBtn) {
        applyTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light');
        themeBtn.addEventListener('click', function () {
            applyTheme(root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
        });
    }

    // ---------- 2. Validación ----------
    function checkScore(form) {
        const res = form.querySelector('#resultado');
        const pf = form.querySelector('#puntos_favor');
        const pc = form.querySelector('#puntos_contra');
        if (!res || !pf || !pc) return;
        const a = parseInt(pf.value, 10), b = parseInt(pc.value, 10);
        let ok = true;
        if (!isNaN(a) && !isNaN(b) && res.value) {
            ok = (res.value === 'victoria' && a > b) || (res.value === 'derrota' && a < b) || (res.value === 'empate' && a === b);
        }
        res.setCustomValidity(ok ? '' : 'score');
        const fb = res.parentElement.querySelector('.invalid-feedback');
        if (fb) {
            if (!fb.dataset.original) fb.dataset.original = fb.textContent;
            fb.textContent = ok ? fb.dataset.original : (document.documentElement.lang === 'en'
                ? 'The result does not match the score.' : 'El resultado no coincide con el marcador.');
        }
    }

    function markField(field) {
        if (!field.willValidate) return;
        field.classList.toggle('is-invalid', !field.checkValidity());
        field.classList.toggle('is-valid', field.checkValidity());
    }

    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.querySelectorAll('input, select, textarea').forEach(function (field) {
            const ev = field.tagName === 'SELECT' ? 'change' : 'input';
            field.addEventListener(ev, function () {
                if (field.id === 'tag') field.value = field.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                checkScore(form);
                markField(field);
                if (['puntos_favor', 'puntos_contra'].includes(field.id)) markField(form.querySelector('#resultado'));
            });
            field.addEventListener('blur', function () { markField(field); });
        });
        form.addEventListener('submit', function (event) {
            checkScore(form);
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.querySelectorAll('input, select, textarea').forEach(markField);
                const first = form.querySelector(':invalid');
                if (first) first.focus();
            }
        });
    });

    // Contador de caracteres
    document.querySelectorAll('.js-count').forEach(function (span) {
        const field = document.getElementById(span.dataset.for);
        if (!field) return;
        const update = function () { span.textContent = field.value.length; };
        field.addEventListener('input', update);
        update();
    });

    // ---------- 3. Modal de eliminación ----------
    const modalEl = document.getElementById('confirmDelete');
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        const form = document.getElementById('confirmDeleteForm');
        const fields = document.getElementById('confirmDeleteFields');
        document.querySelectorAll('.js-delete').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.setAttribute('action', btn.dataset.action);
                fields.innerHTML = '';
                const data = JSON.parse(btn.dataset.fields || '{}');
                // Regresar a la misma página (con filtros) después de borrar
                data.back = location.pathname.split('/').pop() + location.search;
                Object.keys(data).forEach(function (k) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = k;
                    input.value = data[k];
                    fields.appendChild(input);
                });
                document.getElementById('confirmDeleteName').textContent = btn.dataset.name || '';
                document.getElementById('confirmDeleteWarn').textContent = btn.dataset.warn || '';
                modal.show();
            });
        });
    }

    // ---------- 4. Toasts ----------
    document.querySelectorAll('.toast').forEach(function (el) {
        bootstrap.Toast.getOrCreateInstance(el).show();
    });
})();
