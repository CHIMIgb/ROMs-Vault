# Header de sesión: Catálogo, Dashboard y sesión (accesos admin solo en vistas admin)

**Fecha:** 2026-12-26
**Estado:** implementado y verificado
**Origen:** petición del usuario sobre el catálogo público con sesión iniciada.

## Problema

Con la sesión iniciada, el header global mostraba en el catálogo las opciones
administrativas: Consolas, Emuladores, Categorías y Seguridad 2FA (más Cerrar
sesión). El usuario pidió quitarlas del catálogo, dejar un acceso directo al
Dashboard y mostrar solo Catálogo, Dashboard y el botón de sesión en las vistas
públicas; pero en las vistas del panel admin esas opciones deben seguir visibles
para navegar entre secciones.

## Decisiones

1. Sin sesión: `Catálogo` e `Iniciar sesión` (`/auth/login`).
2. Con sesión en vistas públicas: `Catálogo`, `Dashboard` (`/admin/dashboard`) y
   `Cerrar sesión` (`/auth/logout`).
3. Con sesión en vistas admin (`controller` en `admin`, `consola`, `categoria`,
   `emulador`): además de `Dashboard` y `Cerrar sesión`, se muestran los accesos
   a Consolas, Emuladores, Categorías y Seguridad 2FA en el header.
4. Etiqueta del botón: `Dashboard` mediante la nueva clave i18n `nav.dashboard`
   en los 12 idiomas (valores tomados de `admin.consola.dashboard`).

## Cambios

| Archivo | Cambio |
|---|---|
| `src/views/layout/header.php` | El `<nav>` muestra `Iniciar sesión` sin sesión; con sesión muestra `Dashboard` y `Cerrar sesión` siempre, y los enlaces admin solo cuando `$_GET['controller']` es `admin`, `consola`, `categoria` o `emulador`. |
| `src/views/admin/dashboard.php` | Sin cambios de navegación en el cuerpo: los accesos admin viven en el header de las vistas admin. |
| `src/i18n/{es,en,fr,pt,de,ja,it,ru,tr,zh,ko,ar}.json` | Nueva clave `nav.dashboard` en los 12 diccionarios (598 -> 599 claves, paridad mantenida). |
| `tests/Integration/HeaderNavTest.php` | Tests de regresión HTTP: header anónimo, header con sesión en catálogo y links de secciones en las vistas admin (`/admin/dashboard`, `/consola/index`, `/emulador/index`, `/categoria/index`, `/admin/tfa`). |
| `tests/Integration/TwoFactorFlowTest.php` | Ajuste de aserción obsoleta: el dashboard ya no muestra `Panel de Administracion` desde el commit `5a11c68`; se comprueba `id="admin-results"`. |

No se modifican CSS, JS, rutas, CSP, `vercel.json` ni esquema de BD.

## Verificación

- `php -l` de `src/views/layout/header.php`, `src/views/admin/dashboard.php`,
  `tests/Integration/HeaderNavTest.php` y `tests/Integration/TwoFactorFlowTest.php`.
- `phpunit --testsuite Unit`.
- `phpunit tests/Integration/HeaderNavTest.php`.
- `phpunit` completo (Unit + Integration + Security).
- `phpstan analyse --memory-limit=1G`.
- Para la suite de integración local se creó la BD `roms-vault-test` e importó
  `data/roms-vaultDB-postgreSQL.sql` (entorno local, sin tocar Neon).

## Pendiente

- Revisión visual manual en navegador (`/`, `/juego/{slug}`, `/admin/dashboard`,
  `/consola/index`) en escritorio y móvil.
