/**
 * public/js/views/common/page-loading.js
 * Indicador de carga al navegar entre vistas del panel admin y del catalogo.
 *
 * Solo mejora la percepcion de carga: no cambia la navegacion SSR. Al pulsar
 * un enlace interno cuyo destino es otra vista del sitio (isla
 * rv-data-page-loading -> {text}), oculta el contenido de <main> y muestra un
 * spinner con el texto localizado hasta que el navegador pinta la nueva pagina.
 */
(function () {
    'use strict';

    const dataEl = document.getElementById('rv-data-page-loading');
    if (!dataEl) return;

    function leerDatos() {
        try {
            const data = JSON.parse(dataEl.textContent || '{}');
            return data && typeof data === 'object' ? data : {};
        } catch (e) {
            return {};
        }
    }

    function leerTexto() {
        const data = leerDatos();
        return typeof data.text === 'string' ? data.text : '';
    }

    const main = document.querySelector('main');
    if (!main) return;

    const RUTAS_GESTION = /^\/(admin|consola|categoria|emulador|errors)(\/|$)/;
    const CONTROLADORES_VISTA = ['home', 'admin', 'consola', 'categoria', 'emulador', 'auth', 'errors'];
    let cargando = false;

    function esRutaVista(url) {
        const path = url.pathname;
        const ctrl = url.searchParams.get('controller');
        const action = url.searchParams.get('action');

        // Raiz y rutas legacy por query (/index.php o /?controller=...)
        if (path === '/' || path === '/index.php') {
            if (ctrl && CONTROLADORES_VISTA.indexOf(ctrl) === -1) return false;
            return action !== 'download';
        }

        // Catalogo: rutas limpias y legacy /home/* (salvo la descarga firmada)
        if (/^\/(juego|jugar|consolas)(\/|$)/.test(path)) return true;
        if (path === '/home' || path.startsWith('/home/')) {
            if (path === '/home/download' || path.startsWith('/home/download/')) return false;
            return true;
        }

        // Panel admin, CRUD y paginas de error
        if (RUTAS_GESTION.test(path)) return true;

        // Autenticacion: login, segundo factor y cierre de sesion
        if (/^\/auth\/(login|twoFactor|logout)(\/|$)/.test(path)) return true;

        return false;
    }

    function debeInterceptar(event, enlace) {
        if (event.defaultPrevented) return false;
        if (typeof event.button === 'number' && event.button !== 0) return false;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
        if (!enlace) return false;
        if (enlace.hasAttribute('download')) return false;

        const target = enlace.getAttribute('target');
        if (target && target !== '' && target !== '_self') return false;

        const href = enlace.getAttribute('href');
        if (!href || href.charAt(0) === '#') return false;

        let url;
        try {
            url = new URL(enlace.href, window.location.href);
        } catch (e) {
            return false;
        }
        if (url.origin !== window.location.origin) return false;
        if (url.protocol !== 'http:' && url.protocol !== 'https:') return false;
        return esRutaVista(url);
    }

    function crearLoader() {
        const loader = document.createElement('div');
        loader.className = 'rv-page-loader';
        loader.setAttribute('role', 'status');
        loader.setAttribute('aria-live', 'polite');

        const spinner = document.createElement('div');
        spinner.className = 'rv-page-loader__spinner';
        spinner.setAttribute('aria-hidden', 'true');
        for (let i = 0; i < 8; i++) {
            const dot = document.createElement('span');
            dot.className = 'rv-page-loader__dot';
            spinner.appendChild(dot);
        }

        const texto = document.createElement('span');
        texto.className = 'rv-page-loader__text';
        texto.textContent = leerTexto();

        loader.appendChild(spinner);
        loader.appendChild(texto);
        return loader;
    }

    function mostrarLoader() {
        if (cargando) return;
        cargando = true;
        main.classList.add('rv-main--loading');
        main.setAttribute('aria-busy', 'true');
        if (!main.querySelector('.rv-page-loader')) {
            main.appendChild(crearLoader());
        }
    }

    function limpiarLoader() {
        const loader = main.querySelector('.rv-page-loader');
        if (loader) loader.remove();
        main.classList.remove('rv-main--loading');
        main.removeAttribute('aria-busy');
        cargando = false;
    }

    document.addEventListener('click', function (event) {
        const enlace = event.target && event.target.closest
            ? event.target.closest('a[href]')
            : null;
        if (!debeInterceptar(event, enlace)) return;
        mostrarLoader();
    });

    window.addEventListener('pageshow', limpiarLoader);

    // Si el cargador está visible mientras cambia el idioma, refrescar su texto.
    document.addEventListener('rv:languagechange', function () {
        const visible = main.querySelector('.rv-page-loader__text');
        if (visible) visible.textContent = leerTexto();
    });
})();
