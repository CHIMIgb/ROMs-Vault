# Spinner en el botón de login y cargador para volver al catálogo

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** petición del usuario: feedback al iniciar sesión en el propio botón
y cargador de página al regresar del login al catálogo.

## 1. Spinner en el botón `Iniciar sesión`

- Al enviar el formulario (`submit` válido; la validación HTML5 se respeta),
  `public/js/views/auth/login.js` inserta un spinner pixel-art compacto dentro
  del botón (mismo anillo 3x3 del loader, reutilizando `.rv-page-loader__dot`),
  oculta el icono `shield-2`, deshabilita el botón y marca
  `aria-busy="true"`.
- El texto `Iniciar sesión` se mantiene (sin cambios de i18n).
- El botón deshabilitado evita dobles envíos mientras el servidor procesa.
- En `pageshow` se limpia el estado para la vuelta atrás con bfcache.
- `togglePassword()` sigue siendo una función global (la vista la invoca por
  `onclick`).

### Estilos (`public/css/modules/components.css`)

- `.btn-primary.is-loading` oculta `svg.pxi` / `i[data-i]`.
- `.btn-spinner` reutiliza las posiciones del anillo y fija bloque de 4 px con
  `gap: 1px`; animación `btnDotPulse` con `--cream-light` / `--cream-dark`.
- `.btn-primary:disabled` usa `cursor: progress`, opacidad reducida y anula el
  hover.
- `prefers-reduced-motion: reduce` desactiva la animación del spinner.

## 2. Cargador de página en login para regresar al catálogo

- `src/views/layout/header.php` calcula `$esVistaLogin` cuando el controlador
  es `auth` y la acción es `login`.
- `src/views/layout/footer.php` emite la isla `rv-data-page-loading` y
  `public/js/views/common/page-loading.js` también en login. El `scope` es
  `catalog` (login no es admin), de modo que al pulsar el logo o `Catálogo`
  (`/`) se muestra el spinner hasta que carga el catálogo.
- El loader de página solo intercepta clics en enlaces; no interfiere con el
  envío del formulario.

## Cambios

| Archivo | Cambio |
|---|---|
| `src/views/layout/header.php` | Nueva variable `$esVistaLogin`. |
| `src/views/layout/footer.php` | Emite isla y script también en login (`scope: catalog`). |
| `public/js/views/auth/login.js` | Spinner en el botón al enviar, bloqueo y limpieza en `pageshow`. |
| `public/css/modules/components.css` | Estilos del botón en carga, spinner compacto y `prefers-reduced-motion`. |
| `tests/Integration/AdminNavegacionTest.php` | Eliminado el test que exigía login sin loader. |
| `tests/Integration/CatalogoNavegacionTest.php` | Nuevo test: login carga `page-loading.js` con `scope: catalog` y `login.js`; se elimina la aserción de ausencia. |

No se modifican controladores, rutas, CSP, `router.php`, `vercel.json`, BD ni
diccionarios i18n.

## Verificación

- `php -l` de `header.php`, `footer.php` y tests: sin errores.
- `node --check public/js/views/auth/login.js`: OK (sintaxis JS).
- `phpunit` completo (Unit + Integration + Security): 338 tests, 15413
  aserciones, OK.
- `phpstan analyse --memory-limit=1G`: sin errores.
- Test HTTP real: `GET /auth/login` devuelve la isla `rv-data-page-loading` con
  `"scope":"catalog"`, `"text":"Cargando..."` y carga
  `public/js/views/common/page-loading.js` y `public/js/views/auth/login.js`.

## Pendiente

- Revisión visual manual en navegador: spinner dentro del botón al introducir
  credenciales y loader de página al pulsar `Catálogo` desde `/auth/login`.
