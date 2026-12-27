# Indicador de carga en todas las vistas del sitio

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** petición del usuario para que el cargador de página funcione también
al volver del panel admin al catálogo y al cerrar sesión, revisando qué
navegaciones entre vistas quedaban sin spinner.

## Huecos detectados

El cargador filtraba destinos según el `scope` de la isla (`admin` o
`catalog`), así que las transiciones que cruzaban de ámbito ocurrían sin
spinner:

| Origen | Destino | Antes | Ahora |
|---|---|---|---|
| Panel admin (logo / `Catálogo`) | `/` | Sin spinner | Con spinner |
| Panel admin (`Cerrar sesión`) | `/auth/logout` (302 a `/`) | Sin spinner | Con spinner |
| Catálogo con sesión (`Dashboard`) | `/admin/dashboard` | Sin spinner | Con spinner |
| Catálogo con sesión (`Cerrar sesión`) | `/auth/logout` | Sin spinner | Con spinner |
| Catálogo sin sesión (`Iniciar sesión`) | `/auth/login` | Sin spinner | Con spinner |
| 2FA (logo / `Catálogo` y `Cancelar`) | `/` y `/auth/logout` | Sin isla ni spinner | Con spinner |
| Errores 404/403/500/429 (`Ir al catálogo`) | `/` | Sin isla ni spinner | Con spinner |

Se mantienen sin loader (por diseño):
- `Volver atrás` (`data-back`) en 404/genérico: su JS hace `preventDefault` y
  usa el historial/bfcache.
- `Reintentar` (`data-reload`) en el error de emulación: recarga la misma vista.
- Paginación, filtros AJAX y toggles: fetch interno con `preventDefault`.
- Descargas y exportaciones (`/home/download`, `/export/...`, `/rom_proxy.php`,
  `/ajax_*.php`).

## Cambios

1. **`public/js/views/common/page-loading.js`**: se elimina el `scope` y se
   sustituye por un matcher único `esRutaVista()`:
   - `/` y legacy `/index.php` o `/?controller=...` con controlador
     `home|admin|consola|categoria|emulador|auth|errors`, salvo `action=download`.
   - `/juego/...`, `/jugar/...`, `/consolas/...`, `/home/...` salvo
     `/home/download`.
   - `/admin/...`, `/consola/...`, `/categoria/...`, `/emulador/...`,
     `/errors/...`.
   - `/auth/login`, `/auth/twoFactor`, `/auth/logout`.
   Se conservan todas las exclusiones previas: clics modificados, botón no
   principal, `download`, `target` distinto de `_self`, anclas `#`,
   `mailto:`, `javascript:`, otros orígenes y `event.defaultPrevented`.
2. **`src/views/layout/footer.php`**: la isla `rv-data-page-loading` y
   `page-loading.js` se emiten siempre (sin condicional y sin `scope`). Los
   endpoints standalone no usan este layout y no se ven afectados.
3. **`src/views/layout/header.php`**: se eliminan `$esVistaCatalogo` y
   `$esVistaLogin`; se conserva `$esVistaAdmin` solo para el nav del panel.
4. **`public/css/modules/components.css`**: comentario de sección actualizado a
   "TODAS LAS VISTAS". Sin cambios de estilos.
5. **Tests**:
   - `AdminNavegacionTest`: sin aserciones de `scope`.
   - `CatalogoNavegacionTest`: sin `scope`; nuevo test de páginas de error
     (`/errors/notFound` y controlador inexistente) con isla y script.
   - `TwoFactorFlowTest`: nuevo test de que `/auth/twoFactor` carga el indicador.

No se tocan controladores, rutas, CSP, `router.php`, `vercel.json`, BD ni
diccionarios i18n. Este cambio sustituye el `scope` descrito en
`docs/2026-12-27-spinner-carga-admin.md`,
`docs/2026-12-27-spinner-carga-catalogo.md` y
`docs/2026-12-27-login-spinner-y-carga-catalogo.md`.

## Verificación

- `php -l` de `header.php`, `footer.php` y tests modificados: sin errores.
- `node --check public/js/views/common/page-loading.js`: OK.
- `phpunit` completo (Unit + Integration + Security): 340 tests, 15414
  aserciones, OK.
- `phpstan analyse --memory-limit=1G`: sin errores.

## Pendiente

- Revisión visual manual en navegador: admin -> catálogo, admin -> cerrar
  sesión, catálogo -> dashboard/login/cerrar sesión, 2FA -> cancelar y error
  404 -> ir al catálogo; confirmar que descargas, exportación y paginación AJAX
  no muestran loader.
