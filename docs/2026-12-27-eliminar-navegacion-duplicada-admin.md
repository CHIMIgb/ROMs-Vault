# Eliminar navegación duplicada en vistas admin (Consolas, Emuladores, Categorías y 2FA)

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** petición del usuario dentro de las mejoras UI/UX del panel.

## Problema

Varias vistas del panel repetían en el contenido un botón para volver al
Dashboard/Panel que ya existe en el header global de las vistas admin. Ese
segundo nivel de navegación duplicaba accesos y rompía el principio de una
única navegación en el header.

## Decisiones

1. Eliminar el botón **Volver al dashboard** de los listados de Consolas,
   Emuladores y Categorías, conservando el botón de alta correspondiente.
2. Eliminar el botón **Volver al panel** de Seguridad 2FA y el contenedor
   `.admin-header-actions` que quedaba vacío.
3. Eliminar de los 12 diccionarios las 4 claves que quedan sin uso:
   `admin.categoria.dashboard`, `admin.consola.dashboard`,
   `admin.emulador.dashboard` y `admin.tfa.volver_panel`
   (paridad 597 -> 593 claves).
4. La navegación del panel sigue exclusivamente en el header global.
5. Los botones "Volver" de `admin/add.php` y `admin/edit.php` quedan fuera de
   este cambio.

## Cambios

| Archivo | Cambio |
|---|---|
| `src/views/admin/consolas/index.php` | Quitado el enlace a `/admin/dashboard`; se mantiene `/consola/add`. |
| `src/views/admin/emuladores/index.php` | Quitado el enlace a `/admin/dashboard`; se mantiene `/emulador/add`. |
| `src/views/admin/categorias/index.php` | Quitado el enlace a `/admin/dashboard`; se mantiene `/categoria/add`. |
| `src/views/admin/tfa.php` | Quitado el enlace a `/admin/dashboard` y el `.admin-header-actions` vacío. |
| `src/i18n/{es,en,fr,pt,de,ja,it,ru,tr,zh,ko,ar}.json` | Eliminadas las 4 claves sin uso en los 12 idiomas. |
| `tests/Integration/AdminNavegacionTest.php` | Test de regresión HTTP: los listados no contienen `arrow-left` y conservan el botón de alta; 2FA no contiene `admin-header-actions` ni `Volver al panel`. |

No se modifican controladores, CSS, JS, rutas, CSP ni esquema de BD.

## Verificación

- `php -l` de las 4 vistas y del test nuevo: sin errores.
- `phpunit` completo (Unit + Integration + Security): 333 tests, 15332
  aserciones, OK.
- `phpstan analyse --memory-limit=1G`: sin errores.
