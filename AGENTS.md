# AGENTS.md

Website + registration system for **Granja Escuela Cuna** (Spanish children's camps: Verano, Navidad, Easter). Plain PHP + SQLite, no framework. Tailwind CSS is compiled locally (no CDN).

## Run locally

```sh
cp .env.example .env      # rellena GRANJA_ADMIN_PASSWORD y APP_KEY
php -S localhost:8000      # from repo root; requires pdo_sqlite (+ mbstring)
```

- `data/database.sqlite` is gitignored and auto-created (migrations run on first request).
- Admin panel at `login.php` (user `admin`; password from `GRANJA_ADMIN_PASSWORD` in `.env`; if missing, a random one is written to `data/.admin-password`).
- No test framework. Lint with `php -l <file>`; smoke test with `./scripts/smoke.sh`. CI (`php -l`) in `.github/workflows/ci.yml`.

## Layout (MVC)

Public entrypoints stay at the repo root (stable URLs); they are thin wrappers that `require app/bootstrap.php` and dispatch to a controller. Internal code lives under `app/`, which `.htaccess` blocks from direct HTTP access.

- **Entrypoints (root):** `index.php`, `navidad.php`, `easter.php`, `verano.php`, `legal.php`, `login.php`, `logout.php`, `cuenta.php`, `mis-inscripciones.php`, `admin.php`, `admin_nuevo.php`, `admin_2fa_qr.php`, `exportar.php`, `inscribir.php`, `oauth.php`, `oauth_callback.php`, `logout_padre.php`.
- **`app/bootstrap.php`** — loads config, session, security, OAuth, DB and registers the autoloader.
- **`app/Controllers/`** — `PageController`, `AuthController`, `AdminController`, `RegistrationController`, `ExportController`.
- **`app/Models/`** — `Database.php` (connection + migrations), `Inscripcion.php`, `Padre.php`, `Usuario.php`.
- **`app/Views/`** — `layouts/` (head, nav, footer, cookie-banner, registration-gate), `pages/` (public pages), `auth/` (login, cuenta, mis-inscripciones), `admin/` (admin panel).
- **`app/Core/`** — `session.php`, `security.php` (CSRF + `client_ip()`), `parent_auth.php`, `oauth.php`.
- **`app/config/config.php`** — importe/IBAN/estados + `asset()` cache-busting helper.
- **`app/migrations/`** — numbered `.sql` files applied by `app/Models/Database.php` (tracked in `schema_migrations`).
- **`assets/`** — `tailwind.css` (generated; do not edit), `ui-enhancements.*`, `forms.js`, `fonts/`, `vendor/` (Alpine, Bootstrap Icons, QR local), `dist/` (bundle React), `video/`. **`src/tailwind.css`** — source.

## Layout conventions (do not re-duplicate)

Public pages set variables then include partials:

```php
<?php
$PAGE_TITLE = '...';
$ACTIVE = 'inicio';          // 'inicio' | 'navidad' | 'easter' | 'verano' | 'legal'
$BODY_BG = '#fbfcfa';
$BODY_XDATA = "mobileMenu: false, ...";
$EXTRA_HEAD = "...";         // extra CSS appended to the <style> block
require __DIR__ . '/app/Views/layouts/head.php';
?>
  ...content...
<?php require __DIR__ . '/app/Views/layouts/footer.php'; ?>   <!-- footer + cookies + scripts + </body></html> -->
```

`app/Views/layouts/footer.php` emits `</body></html>`. Controllers get the DB via `global $pdo;`; views receive prepared data (do not query in views).

## Tailwind (compiled, not CDN)

- Config in `tailwind.config.js`; `content` globs scan `*.php`, `app/**/*.php`, `assets/*.js`, `resources/js/**/*.jsx`.
- Fuentes, Bootstrap Icons y Alpine están **autoalojados** en `assets/fonts/` y `assets/vendor/`; no se usan CDNs. Mantén esa regla para que la CSP siga cerrada.
- Brand palette: `primary` (verde agua/menta) + `secondary` (coral). `winter` (blue) is used by `navidad.php` (its content classes are `winter-*`, not `primary-*`).
- Fonts: headings = Raleway, body = Ubuntu (kept under the `fredoka`/`inter` keys for compatibility).
- After adding/removing Tailwind classes, rebuild: `npm run build:css` (or `npm run watch:css`). Commit the regenerated `assets/tailwind.css`.
- Asset URLs go through `asset('assets/...')` (adds `?v=filemtime`); reference assets that way in new pages.

## React islands (Vite)

- `resources/js/` holds the React islands. PHP renders the page and a fallback; `app.jsx` mounts each component into its `[data-react]` container using the JSON in `data-props`.
- Current islands (home only): gallery hover preview, season selector, FAQ accordion.
- Build everything with `npm run build` (Tailwind + Vite). For HMR, run `npm run dev` and serve PHP with `VITE_DEV=1 php -S localhost:8000`.
- `vite_asset('resources/js/app.jsx')` resolves the hashed bundle from `assets/dist/.vite/manifest.json`. Deploy/commit `assets/dist` (or build it in CI).
- Do not edit `assets/dist` or `assets/tailwind.css` by hand.

## Database / migrations

- Schema changes belong in `app/migrations/NNN_name.sql` (new files auto-applied in order). `app/Models/Database.php` also runs `ensure_columns()` for pre-existing installs.
- Migrations are gated by `data/.schema-version` (with `flock`), so no schema DDL runs on every request.
- SQLite runs in **WAL** mode with `busy_timeout` and indexes on the queried columns — keep those pragmas.
- Tables: `inscripciones` (`estado`: pendiente/pagada/confirmada/anulada, `padre_id`, `importe`, `edicion`, `autoriza_imagen`), `usuarios` (admins), `padres` (parent accounts), `login_attempts`, `inscripcion_throttle`, `schema_migrations`.
- `data/database.sqlite` may hold real PII — keep it out of git.

## Registration form → DB

`navidad.php` / `easter.php` / `verano.php` submit via `fetch()` to `inscribir.php` (JSON). Handler is `assets/forms.js`; each form opts in via `data-registration`, `data-week-selector`, `data-min-weeks`, `data-error-weeks`, `data-error-server`.

`inscribir.php` does, in order: parent-session check, CSRF + Origin, honeypot (`website` field), per-IP throttle (10/h), server-side validation (returns `fields` list), duplicate detection (same camp + DNI + child name), insert with `estado='pendiente'`, then payment email via `mail()` (set `GRANJA_DISABLE_MAIL=1` to disable).

`edicion` (integer, migration `008`) is the camp edition year, **not** the registration year: it is computed with `cuna_anio_campana()` at insert (Verano registered in Nov 2026 → 2027). `backfill_edicion()` fills legacy rows once when migrating to v8. The admin filters by camp + edition by default to the active campaign.

Navidad single-day values are stored compactly as `S1-28`…`S1-31` and `S2-4`…`S2-8`; use `cuna_resumen_dias()` to render them (`S1: 28, 29, 30, 31 · S2: 4, 5, 7, 8`) in admin, export and `mis-inscripciones.php`.

`autoriza_imagen` (migration `009`) stores the photo-consent checkbox: `1` sí, `0` no, `NULL` en inscripciones anteriores; se muestra en el panel (columna Fotos) y en el Excel.

`observaciones` is a free-text column (migration `007`) capped at 1000 chars; used for single-day requests (select the week, write the exact day) and shown in admin, export and `mis-inscripciones.php`.

Checkbox names are load-bearing: keys starting with `sem`, `eDia`, `nSem`, `nDia`, or exactly `eMes` are saved as weeks/days; `matinal`/`comedor` must equal `Si`. Keep `data-week-selector` in sync.

## Parent accounts / OAuth

- Parents must be logged in to register a child. Session lives in `$_SESSION['padre']`; helpers in `app/Core/parent_auth.php`.
- `inscribir.php` returns HTTP 401 with `login: true` when there is no parent session; `assets/forms.js` redirects to `cuenta.php`.
- The camp forms prefill tutor fields from the session and use `app/Views/layouts/registration-gate.php` to show the login prompt / hide the submit button when logged out.
- Parents log in **only with Google** (no email/password). OAuth is config-driven via `GOOGLE_CLIENT_ID`/`GOOGLE_CLIENT_SECRET` and `APP_URL`. Redirect URI is `{APP_URL}/oauth_callback.php`. If Google is not configured, `cuenta.php` returns `error=oauth_config`.
- OAuth state is stored in the session and validated in `oauth_callback.php`; `parent_redirect_target()` blocks open redirects.

## Payment & inscription status

- On insert, `inscribir.php` stores `padre_id` and `importe` (env `CUNA_IMPORTE`, default 50) and emails payment instructions (`CUNA_IBAN`, `CUNA_TITULAR`).
- Status flow: `pendiente` → `pagada` → `confirmada`, or `anulada`. Labels/colors live in `cuna_estados()` (`app/config/config.php`).
- Parents see their own rows in `mis-inscripciones.php` (matched by `padre_id` or `tutor_email`), including payment data while `pendiente`/`pagada`.
- Admin changes status via the POST `set_estado` action (CSRF); `admin.php` also filters by `estado` and `exportar.php` honours it.

## Season automation

- `cuna_campana()` (`app/config/config.php`) returns the active campaign (camp, year, phase, ready-to-print `plazo_texto`, URL) from the current date; it computes Easter Sunday in pure PHP (no `ext-calendar`).
- Phases: Jan → Palm Sunday = Easter preinscripción; Semana Santa = Easter; after Easter → June = Verano preinscripción; Jul–Aug = Verano; Sep–Nov = Navidad preinscripción; Dec = Navidad.
- `cuna_anio()` (current year) and `cuna_anio_campana('Verano'|'Navidad'|'Easter')` (next/current edition) drive the footer, legal date and camp badges.
- The campaign also selects the body theme (`tema-invierno` blue, `tema-easter` green, `tema-verano` orange) defined in `assets/ui-enhancements.css`. Camp pages force their own theme (`$TEMA`); the rest follow the active campaign.
- Do not hardcode years or "plazo abierto" text; use these helpers.

## Security

- **Secretos en `.env`**: `app/Core/env.php` carga `.env` (ignorado por Git) sin pisar variables reales. `.env.example` documenta todas las claves. Nunca escribas contraseñas, tokens, IBAN reales ni claves OAuth en el código.
- `GRANJA_ADMIN_PASSWORD` es obligatoria en producción. Si falta, `seed_admin()` genera una aleatoria en `data/.admin-password` (0600, fuera de Git y HTTP).
- `APP_KEY` (32 bytes) cifra el secreto TOTP con AES-256-GCM (`app/Core/Crypto.php`). Si falta o cambia, el 2FA falla cerrado; recuperación: `php scripts/reset-2fa.php admin`.
- Admin auth via `$_SESSION['admin_logged']`; start sessions only through `app/Core/session.php`; `login.php` calls `session_regenerate_id(true)` and rate-limits failed logins (5 attempts / 15 min per IP, `login_attempts` table).
- Alta manual: `admin_nuevo.php` crea inscripciones sin cuenta de padre (`padre_id` NULL); permite elegir campamento, edición, días/semanas, servicios, estado e importe, y enviar o no el correo de pago.
- El botón «QR Authenticator» (`admin_2fa_qr.php`, solo POST + CSRF, `no-store`) vuelve a mostrar el QR del secreto TOTP ya configurado para añadir otro móvil; no resetea el 2FA.
- Admin login is **two-step**: password → TOTP (`app/Core/Totp.php`, `admin_2fa.php`). First login shows a QR (local `assets/vendor/qrcode.min.js`) and the manual secret; the secret is stored encrypted in `usuarios.totp_secret`. The pending step expires after 10 minutes and 2FA failures are rate-limited per user/IP in `twofa_attempts` (5 / 15 min).
- Destructive admin actions (`delete`, `clear_camp`) and mutating ones (`set_estado`, `change_password`) are POST-only and validated with `verify_csrf()`; keep the hidden `csrf_token` field in their forms.
- Never echo `PDOException` messages to clients — `error_log()` them.
- `TRUST_PROXY=1` solo si hay un proxy de confianza delante; si no, `client_ip()` usa `REMOTE_ADDR` y no acepta `X-Forwarded-For`.
- La sesión del admin caduca por inactividad a los 30 min (`admin_require_login()`).
- `robots.txt` y `sitemap.xml` son dinámicos (`robots.php`, `sitemap.php`) y usan `APP_URL`.
- Despliegue: `php scripts/migrate.php`, `php scripts/smoke.sh`, `scripts/backup.sh`; checklist completa en `DEPLOY.md`.
- PHP runtime security: see `SECURITY.md` (PHP2Shell CVE-2026-109618/109619). Keep PHP patched (8.5.12+/8.4.27+/8.3.36+/8.2.35+); `.user.ini` holds FPM/CGI mitigations.

## Performance (~100 users)

- SQLite WAL + `busy_timeout` + indexes; migrations gated by a marker (no per-request DDL).
- Static assets: long cache + `?v=filemtime`; gzip and cache headers in `.htaccess`.
- `app/`, `data/`, `scripts/`, `src/`, `backups/` are denied by `.htaccess`.
- Production recommendation: PHP-FPM + OPcache, HTTP/2. For far beyond ~100 concurrent users, move to MySQL/MariaDB.

## Export

`exportar.php` writes a real `.xlsx` via `ZipArchive` (falls back to CSV if `zip` is missing). It respects the `q`, `camp`, `from`, `to` and `estado` filters from `admin.php`.

## Git

A GitHub token was previously embedded in the `origin` URL; the remote is sanitized but the exposed token should still be rotated in GitHub.

## Language

All user-facing text, code comments, and commit messages are in **Spanish**.
