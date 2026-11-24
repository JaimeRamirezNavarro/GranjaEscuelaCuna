# Seguridad

## Aviso crítico de PHP — octubre 2026 ("PHP2Shell")

El 21 de octubre de 2026 el equipo de PHP publicó parches para **dos vulnerabilidades críticas de ejecución remota de código (RCE)** en el propio intérprete, con CVSS 9.2:

- **CVE-2026-109618** — corrupción de memoria durante el manejo de *out-of-memory* (OOM).
- **CVE-2026-109619** — ejecución remota por estado global obsoleto.

Afectan a cualquier instalación que sirva peticiones web: PHP-FPM, Apache con `mod_php`, `php-cgi`, FrankenPHP, LiteSpeed, etc.

### ¿Me afecta?

Sí, si tu PHP es **anterior** a la versión parcheada de tu rama:

| Rama | Versión mínima segura |
|---|---|
| PHP 8.5 | **8.5.12** |
| PHP 8.4 | **8.4.27** |
| PHP 8.3 | **8.3.36** |
| PHP 8.2 | **8.2.35** |

Comprueba la versión con:

```sh
php -v
```

El entorno de desarrollo de este proyecto usa **PHP 8.5.4**, por lo que **está afectado** hasta actualizar a 8.5.12 o superior.

### Qué hacer (por orden)

1. **Actualizar PHP** a la versión parcheada de tu rama. Es la solución principal.
   - Homebrew (macOS): `brew upgrade php`
   - Hosting compartido: cambia la versión de PHP en el panel o pide al proveedor que aplique el parche.
2. Si no puedes actualizar de inmediato, aplica estas mitigaciones:
   - `session.upload_progress.enabled=0` y **reinicia todos los workers**.
   - `post_max_size=8M` y `upload_max_filesize=2M` (esta web no sube archivos).
   - En PHP 8.5: `fatal_error_backtraces=0`.
   - Limita la memoria a nivel de contenedor/cgroup; no confíes solo en `memory_limit` configurable por la aplicación.
   - Mantén el panel de administración solo por **HTTPS**.

El archivo `.user.ini` del proyecto incluye las mitigaciones compatibles con PHP-FPM/CGI (no se aplican con `php -S` ni `mod_php`).

### ¿Afecta al código de este proyecto?

No hay una vulnerabilidad propia del proyecto relacionada con esto: el fallo está en el intérprete PHP. La aplicación no sube archivos ni usa `session.upload_progress`, por lo que las mitigaciones anteriores no rompen ninguna funcionalidad.

## Buenas prácticas ya aplicadas

- Contraseñas con `password_hash`/`password_verify`.
- CSRF en acciones del panel y en el acceso.
- 2FA TOTP para el administrador.
- Consultas con sentencias preparadas (PDO).
- Errores internos registrados con `error_log`, nunca mostrados al usuario.
- Carpetas internas (`app/`, `data/`, `scripts/`, `src/`) bloqueadas por `.htaccess`.
