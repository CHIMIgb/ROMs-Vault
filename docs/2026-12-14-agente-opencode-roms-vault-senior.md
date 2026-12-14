# Agente OpenCode `roms-vault-senior`: reparacion y documentacion completa del proyecto

**Fecha:** 2026-12-14
**Tipo:** configuracion de herramientas de desarrollo (no afecta al runtime de la aplicacion)

## Contexto

El repo tiene un agente primario de OpenCode en `.opencode/agents/roms-vault-senior.md` con el rol de ingeniero fullstack senior y tech lead. Estaba en local y **no se cargaba**: `opencode debug agents` listaba solo los agentes integrados (`build`, `compaction`, `explore`, `general`, `plan`, `summary`, `title`).

Ademas, su prompt estaba desactualizado y omitia buena parte del sistema (Cloudflare R2, cuenta de servicio de Drive, 2FA/lockout/auditoria, i18n de 12 idiomas, cola de traducciones con worker, tests `Security`, CI en GitHub Actions).

## Diagnostico

| Hecho | Evidencia |
|---|---|
| El loader escanea `{agent,agents}/**/*.md` y `{mode,modes}/*.md` | verificacion sobre el binario de OpenCode v2.1.4 |
| El archivo se lee como V2 porque usa la clave `permissions` | regla de migracion V1 -> V2 |
| El frontmatter era invalido: `permissions` como mapa de booleanos y accion `bash` | V2 exige lista de reglas `{action, resource, effect}` y la accion se llama `shell` |
| La validacion fallida descarta el agente sin warning | el parseo retorna `undefined` y el cargador hace `return` |

## Cambios aplicados

| Archivo | Cambio |
|---|---|
| `.opencode/agents/roms-vault-senior.md` | Frontmatter V2 valido (allow global, `ask` al leer `.env` reales, `deny` a `git push *`) y cuerpo reescrito a 543 lineas con inventario verificado en 24 secciones |
| `opencode.json` | `"default_agent": "roms-vault-senior"` |
| `.gitignore` | Eliminada la linea que ocultaba el agente, para que sea reproducible |

## Contenido del nuevo prompt

Indice: reglas de oro, mapa del repo, stack y versiones, ciclo de una peticion en `index.php`, tabla de rutas y acciones, los 9 entrypoints con su contrato, proxy de streaming (10 comprobaciones, codigos y `error_type`, Range/206, allowlist, cache 600 s), seguridad (JWT, CSRF, TOTP, lockout, rate limit por namespace, logger, auditoria, CSP literal), i18n de interfaz, traduccion automatica de contenido (proveedores, `sync|async`, cola `SKIP LOCKED`, worker, drenado oportunista), imagenes local y R2, Google Drive con cuenta de servicio, base de datos (13 tablas, 25 indices, 3 triggers, migraciones, reglas de consulta), frontend, tests (22 unitarios, 17 de integracion, suite `Security`), CI/CD y despliegue, calidad estatica, convenciones, skills, procedimiento de plan obligatorio, mapa "si tocas X lee Y" y discrepancias doc-vs-codigo.

## Verificacion

```
opencode debug agents
  id: roms-vault-senior | mode: primary | hidden: false
  permissions: allow *; ask read *.env; ask read *.env.*; allow read *.env.example;
               deny shell "git push *"; deny browser *
  system: 39956 caracteres

opencode debug config  -> "default_agent": "roms-vault-senior"
archivo: 543 lineas, LF, 0 emojis prohibidos
```

## Uso

- El agente es el predeterminado del repo en sesiones nuevas; se cambia con `Shift+Tab` o `/agents`.
- Sigue exigiendo plan aprobado antes de escribir codigo (seccion 20 del prompt).

## Pendientes detectados (no incluidos en este cambio)

1. `AGENTS.md` y `README.md` siguen afirmando "no hay CI", "TTL de 2 horas", "PHP 8.1+" y "autenticacion con Google OAuth". El nuevo prompt documenta la realidad y marca la regla "manda el codigo".
2. `opencode.json` versiona una API key de Context7 en texto plano: conviene rotarla y moverla a variable de entorno.
3. Roadmap: PHPStan nivel 6, branch protection, verificacion visual de RTL y migracion de imagenes a R2 en Neon.
