# Login genérico (sin referencias a administrador ni acceso restringido)

**Fecha:** 2026-12-27
**Estado:** implementado y verificado
**Origen:** petición del usuario dentro del bloque de mejoras UI/UX del panel.

## Problema

La pantalla `/auth/login` se presentaba como acceso exclusivo de
administrador: título "Acceso Administrador" y aviso "Acceso restringido a
personal autorizado". El login será usado por usuarios de la aplicación y por
administradores, por lo que esos textos no son adecuados.

## Decisiones

1. El título de la tarjeta pasa a ser `Iniciar sesión` reutilizando la clave
   existente `auth.iniciar_sesion` (ya traducida en los 12 idiomas).
2. Se elimina el aviso inferior `.auth-hint` con `auth.acceso_restringido`.
   El CSS `.auth-hint` se conserva porque lo usa `two_factor.php`.
3. Se eliminan de los 12 diccionarios las claves `auth.acceso_admin` y
   `auth.acceso_restringido` (paridad 599 -> 597 claves).
4. No se modifica el flujo de autenticación: CSRF, rate limit, lockout, 2FA,
   roles y redirecciones quedan igual. Los mensajes de error ya eran genéricos.

## Cambios

| Archivo | Cambio |
|---|---|
| `src/views/auth/login.php` | `<h2>` con `auth.iniciar_sesion`; eliminado el bloque `.auth-hint` con `auth.acceso_restringido`. |
| `src/i18n/{es,en,fr,pt,de,ja,it,ru,tr,zh,ko,ar}.json` | Eliminadas las claves `auth.acceso_admin` y `auth.acceso_restringido` de los 12 diccionarios. |
| `tests/Integration/AuthFlowTest.php` | La página de login contiene `<h2>Iniciar sesión</h2>` y no contiene `Acceso Administrador` ni `Acceso restringido`. |
| `tests/Integration/RouterTest.php` | La ruta `/auth/login` devuelve 200 con `<h2>Iniciar sesión</h2>`. |

No se modifican CSS, JS, controladores, rutas, CSP ni esquema de BD.

## Verificación

- `php -l` de `src/views/auth/login.php`, `tests/Integration/AuthFlowTest.php`
  y `tests/Integration/RouterTest.php`: sin errores.
- `phpunit --testsuite Unit --filter I18nTest`: 19 tests, 14454 aserciones, OK
  (diccionarios válidos y paritarios).
- `phpunit` completo (Unit + Integration + Security): 331 tests, 15414
  aserciones, OK.
- `phpstan analyse --memory-limit=1G`: sin errores.
- Smoke con `php -S 127.0.0.1:8123 router.php`: `GET /auth/login` con
  `Accept-Language: en-US` devuelve 200, contiene `<h2>Sign in</h2>` y no
  contiene `Administrator`, `Access restricted`, `Acceso Administrador` ni
  `Acceso restringido`.

## Pendiente

- Revisión visual manual de `/auth/login` en escritorio y móvil.
- Captura/actualización de docs con captura si se desea.
