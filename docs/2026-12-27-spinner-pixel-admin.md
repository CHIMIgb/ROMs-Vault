# Spinner pixel-art del admin y texto localizado al cambiar de idioma

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** peticiones del usuario sobre el cargador de vistas del panel.

## 1. Cambio de spinner

Se sustituyó el spinner cuadrado giratorio por un anillo pixel-art de 8
bloques en rejilla 3x3 que se encienden en secuencia (horario, empezando por
arriba) con `var(--red)` sobre `var(--border-mid)`.

| Archivo | Cambio |
|---|---|
| `public/js/views/admin/page-loading.js` | El spinner pasa a ser un `<div class="rv-page-loader__spinner">` con 8 `<span class="rv-page-loader__dot">` creados con `document.createElement`. |
| `public/css/modules/components.css` | Rejilla 3x3 con posiciones por `:nth-child`, `@keyframes rvDotPulse`, retardos escalonados y `prefers-reduced-motion`. Se elimina `rvPageSpin`. |

## 2. Texto obsoleto tras cambiar de idioma

**Problema:** al cambiar el idioma sin recargar, `rv-lang.js` sincroniza el DOM
pero ignoraba los `<script>` (están en `SKIP_TAGS`). La isla
`rv-data-page-loading` mantenía el texto del idioma anterior y
`page-loading.js` lo había cacheado al cargar la página, así que al navegar
después el cargador seguía mostrando el idioma antiguo.

**Solución:**

| Archivo | Cambio |
|---|---|
| `public/js/rv-lang.js` | En `syncNode()`, caso especial para `<script type="application/json" id="rv-data-*">`: si el id coincide, actualiza `textContent` con el contenido de la página nueva. Los scripts ejecutables siguen ignorándose. |
| `public/js/views/admin/page-loading.js` | El texto se lee de la isla con `leerTexto()` en el momento de crear el cargador (sin cacheo al init). Si el cargador está visible durante `rv:languagechange`, se refresca `.rv-page-loader__text`. |
| `tests/Integration/AdminNavegacionTest.php` | Nuevo test: con sesión admin y cookie `rv_lang=en` (vía `/?lang=en`), `/admin/dashboard` emite `{"text":"Loading..."}` y no `{"text":"Cargando..."}`. |

No se tocan controladores, rutas, CSS adicional, CSP ni dependencias.

## Verificación

- `php -l` de `tests/Integration/AdminNavegacionTest.php`: sin errores.
- `phpunit` completo (Unit + Integration + Security): 336 tests, 15388
  aserciones, OK.
- `phpstan analyse --memory-limit=1G`: sin errores.

## Pendiente

- Revisión visual manual: cambio de idioma, navegación entre vistas admin y
  comprobación del spinner pixel y del texto en el idioma activo.
