# Indicador de carga en vistas del catálogo

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** petición del usuario para aplicar el spinner de carga del admin a
las vistas del catálogo (volver al catálogo desde una ficha y entrar a la
emulación online desde el catálogo o desde el detalle).

## Decisiones

1. Se reutiliza el mismo loader y spinner pixel-art del panel, sin duplicar
   lógica: `public/js/views/admin/page-loading.js` se mueve a
   `public/js/views/common/page-loading.js`.
2. La isla JSON `rv-data-page-loading` incorpora `scope`:
   `{"text": "...", "scope": "admin" | "catalog"}`. El texto sigue viniendo de
   `common.cargando` (12 idiomas) y se sincroniza al cambiar de idioma con
   `rv-lang.js` + listener `rv:languagechange`.
3. `header.php` calcula `$esVistaCatalogo` cuando el controlador es `home`
   (portada `/`, fichas `/juego/{slug}`, emulación `/jugar/{slug}`, consolas
   `/consolas/{slug}` y rutas legacy `/home/*`). `footer.php` emite la isla y el
   script si es vista admin o de catálogo.
4. En ámbito `catalog`, el JS intercepta destinos del catálogo:
   - `/` (salvo `controller` distinto de `home` o `action=download`);
   - `/juego/...`, `/jugar/...`, `/consolas/...`;
   - `/home/...` salvo `/home/download`;
   - `/index.php` o `/?controller=home...` legacy, salvo `action=download`.
5. Exclusiones comunes: clics con modificadores, botón no principal, enlaces
   externos, `download`, `target` distinto de `_self`, anclas `#`, `mailto:`,
   `javascript:`, otros orígenes y eventos con `defaultPrevented` (cubre la
   paginación AJAX de `home/index.js`).
6. Quedan fuera de esta iteración los enlaces desde el catálogo hacia
   `/auth/*` y `/admin/*`, y las descargas/proxy.

## Cambios

| Archivo | Cambio |
|---|---|
| `public/js/views/admin/page-loading.js` | Eliminado (movido a `common`). |
| `public/js/views/common/page-loading.js` | Loader generalizado con `scope` y matcher `esRutaCatalogo()`. |
| `src/views/layout/header.php` | Calcula `$esVistaCatalogo` junto a `$esVistaAdmin`. |
| `src/views/layout/footer.php` | Emite isla con `text` + `scope` y carga el script compartido en admin y catálogo. |
| `public/css/modules/components.css` | Comentario de sección actualizado; sin cambios de estilos. |
| `tests/Integration/AdminNavegacionTest.php` | Ruta nueva del script, asserts de `scope` admin, test de login y de idioma actualizados. |
| `tests/Integration/CatalogoNavegacionTest.php` | Nuevo: vistas del catálogo cargan loader con `scope: catalog`; login no; isla localizada con `rv_lang=en`. |

No se tocan controladores, rutas, CSP, `router.php`, `vercel.json`, BD ni
diccionarios i18n.

## Verificación

- `php -l` de `header.php`, `footer.php` y los tests: sin errores.
- `phpunit` completo (Unit + Integration + Security, incluye servidor HTTP real
  con `router.php`): 339 tests, 15412 aserciones, OK.
- `phpstan analyse --memory-limit=1G`: sin errores.
- Cubierto por tests HTTP: `/` y `/jugar/no-existe` (200) y `/juego/no-existe`
  (404) emiten `public/js/views/common/page-loading.js` e isla con
  `"scope":"catalog"`; `/auth/login` no; `/admin/dashboard` con sesión usa
  `"scope":"admin"`.

## Pendiente

- Revisión visual manual en navegador: volver de `/juego/{slug}` al catálogo,
  entrar a `/jugar/{slug}` desde catálogo y desde la ficha, y comprobar el
  spinner.
