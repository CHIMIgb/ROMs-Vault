// views/auth/login.js
// Alterna la visibilidad de la contraseña. Se invoca desde el atributo
// onclick del botón, por lo que debe seguir siendo una función global.
function togglePassword() {
    const input = document.getElementById('password');
    const eyeIcon = document.getElementById('eye-icon');
    const eyeOffIcon = document.getElementById('eye-off-icon');

    if (input.type === 'password') {
        input.type = 'text';
        eyeIcon.style.display = 'none';
        eyeOffIcon.style.display = 'block';
    } else {
        input.type = 'password';
        eyeIcon.style.display = 'block';
        eyeOffIcon.style.display = 'none';
    }
}

// Indicador de carga en el botón de envío del login: al enviar el formulario
// se bloquea el botón (evita dobles envíos) y se muestra el spinner pixel-art
// hasta que el servidor responde. En pageshow se limpia por si vuelve bfcache.
(function () {
    'use strict';

    const form = document.querySelector('.login-container form');
    if (!form) return;

    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;

    function crearSpinner() {
        const ring = document.createElement('span');
        ring.className = 'rv-page-loader__spinner btn-spinner';
        ring.setAttribute('aria-hidden', 'true');
        for (let i = 0; i < 8; i++) {
            const dot = document.createElement('span');
            dot.className = 'rv-page-loader__dot';
            ring.appendChild(dot);
        }
        return ring;
    }

    function bloquearBoton() {
        if (btn.disabled) return;
        if (!btn.querySelector('.btn-spinner')) {
            btn.insertBefore(crearSpinner(), btn.firstChild);
        }
        btn.disabled = true;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
    }

    function limpiarBoton() {
        const spinner = btn.querySelector('.btn-spinner');
        if (spinner) spinner.remove();
        btn.disabled = false;
        btn.classList.remove('is-loading');
        btn.removeAttribute('aria-busy');
    }

    form.addEventListener('submit', function () {
        bloquearBoton();
    });

    window.addEventListener('pageshow', limpiarBoton);
})();
