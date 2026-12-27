# Indicador de carga al navegar entre vistas del admin

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** petición del usuario para mejorar la percepción de carga en el panel.

## Problema

Al seleccionar una opción del menú del panel, la página anterior permanecía
visible sin feedback hasta que el servidor devolvía el HTML completo (SSR) y el
navegador lo pintaba de golpe. La espera se percibía como un bloqueo.

## Decisiones

1. Se mantiene la arquitectura SSR actual (navegación completa); el cambio es
   solo de percepción de carga.
2. En las vistas del admin (`controller` en `admin`, `consola`, `categoria`,
   `emulador`) se carga `public/js/views/admin/page-loading.js` con datos en la
   isla JSON `rv-data-page-loading` (`{text: t('common.cargando')}`).
3. Al pulsar un enlace interno válido hacia una ruta admin (`/admin/*`,
   `/consola/*`, `/categoria/*`, `/emulador/*` o legacy por `controller=`), el
   script oculta el contenido de `<main>`, muestra un spinner con el texto
   "Cargando..." y marca `aria-busy="true"`.
4. Se excluyen clics con modificadores, botón distinto del principal, enlaces
   externos, descargas, `target` distinto de `_self`, anclas `#` y enlaces que
   no sean de rutas admin (Catálogo `/` y Cerrar sesión `/auth/logout`).
5. En `pageshow` se limpia el estado de carga para el botón atrás con bfcache.
6. El catálogo queda fuera de esta iteración.

## Cambios

| Archivo | Cambio |
|---|---|
| `src/views/layout/header.php` | `$esVistaAdmin` se calcula al inicio del header para reutilizarlo en footer. |
| `src/views/layout/footer.php` | Si `$esVistaAdmin`, emite la isla `rv-data-page-loading` y `<script src="public/js/views/admin/page-loading.js" defer>`. |
| `public/js/views/admin/page-loading.js` | Nuevo IIFE: intercepta clics a rutas admin, crea `.rv-page-loader` dentro de `<main>` y limpia en `pageshow`. |
| `public/css/modules/components.css` | Estilos `.rv-main--loading`, `.rv-page-loader`, spinner (`rvPageSpin`), texto (reutiliza `filterBlink`) y `prefers-reduced-motion`. |
| `src/i18n/{es,en,fr,pt,de,ja,it,ru,tr,zh,ko,ar}.json` | Nueva clave `common.cargando` en los 12 idiomas (paridad 593 -> 594 claves). |
| `tests/Integration/AdminNavegacionTest.php` | Verifica que las vistas admin cargan script, isla y texto; que catálogo y login no los cargan. |

No se modifican controladores, rutas, CSP, `router.php`, `vercel.json` ni
esquema de BD.

## Verificación

- `php -l` de `src/views/layout/header.php`, `src/views/layout/footer.php` y
  `tests/Integration/AdminNavegacionTest.php`: sin errores.
- `phpunit` completo (Unit + Integration + Security): 335 tests, 15383
  aserciones, OK. Incluye `VistasSinScriptInlineTest` e `I18nTest`.
- `phpstan analyse --memory-limit=1G`: sin errores.

## Pendiente

- Revisión visual manual en navegador del spinner y del texto al navegar entre
  Consolas, Emuladores, Categorías, Seguridad 2FA y Dashboard.
- Reutilizar el mecanismo para el catálogo en una iteración posterior.
