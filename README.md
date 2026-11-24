# Granja Escuela Cuna

Sitio web + sistema de inscripción para los campamentos infantiles (Verano, Navidad y Easter) de **Granja Escuela Cuna**. PHP + SQLite, sin frameworks.

## Requisitos

- PHP 8+ con extensiones `pdo_sqlite` y `mbstring` (opcional: `zip` para exportar a `.xlsx`).
- Node.js + npm (solo para recompilar Tailwind y las islas React; los assets compilados ya están incluidos en `assets/` y `assets/dist/`).

## Puesta en marcha

```sh
cp .env.example .env
# Edita .env: GRANJA_ADMIN_PASSWORD y APP_KEY son obligatorios en producción
chmod 600 .env
php -S localhost:8000      # desde la raíz del proyecto
```

Abre `http://localhost:8000/index.php`. La base de datos `database.sqlite` se crea automáticamente en la primera petición.

### Variables de entorno

Todo lo sensible vive en `.env` (ignorado por Git):

| Variable | Uso |
|---|---|
| `GRANJA_ADMIN_PASSWORD` | Contraseña inicial del admin. Si falta, se genera una aleatoria en `data/.admin-password` (0600). |
| `APP_KEY` | Clave de 32 bytes para cifrar el secreto TOTP. Genera con `openssl rand -base64 32`. |
| `APP_URL` | URL pública, para OAuth y enlaces de correo. |
| `CUNA_IMPORTE`, `CUNA_IBAN`, `CUNA_TITULAR` | Datos de pago. |
| `GOOGLE_CLIENT_ID/SECRET` | Acceso de padres con Google (obligatorio para inscribir). |
| `MAIL_FROM`, `MAIL_FROM_NAME` | Remitente de los correos (`cuna@granjaescuela.com`). |
| `GRANJA_DISABLE_MAIL` | `1` para no enviar correos en local. |
| `TRUST_PROXY` | `1` solo detrás de un proxy de confianza; si no, se usa `REMOTE_ADDR`. |
| `DB_PATH` | Ruta alternativa de SQLite (opcional). |

### Acceso al panel

- URL: `http://localhost:8000/login.php`
- Usuario: `admin`
- Contraseña: la de `GRANJA_ADMIN_PASSWORD` en `.env`. Si no la defines, se genera una aleatoria en `data/.admin-password`.
- **2FA obligatorio**: en el primer acceso se muestra un **QR** (generado localmente) para escanearlo con **Google Authenticator** (o la clave manual) y se pide un código de 6 dígitos. En los accesos siguientes se pedirá ese código.
- Si pierdes el dispositivo, desactiva el 2FA desde el servidor con `php scripts/reset-2fa.php admin` y vuelve a configurarlo.
- Si cambias o pierdes `APP_KEY`, el secreto TOTP no se puede descifrar y el acceso falla cerrado: restablece el 2FA con el script anterior.

### Cuentas de padres (inscripción)

Para inscribir a un niño es **obligatorio iniciar sesión** como padre/tutor en `cuenta.php` con **Google**. No hay registro con email/contraseña. La inscripción (`inscribir.php`) rechaza peticiones sin sesión.

Variables de entorno para el acceso social:

```sh
GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
APP_URL=https://tudominio.com
```

En Google Cloud Console añade como URI de redirección `{APP_URL}/oauth_callback.php?provider=google`. Si no configuras Google, el botón devuelve un aviso de "aún no configurado".

### Pago y estado de la inscripción

Al inscribirse, el padre recibe un correo con el importe y el IBAN para la transferencia. Puede seguir el estado en `mis-inscripciones.php` (también desde "Mis inscripciones" en el menú): `pendiente` → `pagada` → `confirmada`, o `anulada`. El admin cambia el estado desde el panel (`admin.php`), que además permite filtrar por estado y exportar.

Configura el pago en `.env`:

```sh
CUNA_IMPORTE=50
CUNA_IBAN=            # IBAN real; si se deja vacío, el correo pide contactar con la granja
CUNA_TITULAR=Granja Escuela Cuna
```

## Seguridad

Revisa **`SECURITY.md`** para el aviso crítico de PHP de octubre de 2026 (**CVE-2026-109618 / CVE-2026-109619**, "PHP2Shell") y las versiones parcheadas. El proyecto incluye `.user.ini` con mitigaciones para PHP-FPM/CGI, pero **la solución principal es actualizar PHP** (8.5.12+ / 8.4.27+ / 8.3.36+ / 8.2.35+).

Además: contraseñas con `password_hash`, CSRF, 2FA TOTP para el admin, consultas preparadas y errores internos solo en el log.

## Estructura (MVC)

```
app/
  bootstrap.php            Arranque: config, sesión, OAuth, DB y autoload
  config/config.php        Importe, IBAN, estados, helpers
  Core/                    session, security, parent_auth, oauth
  Models/                  Database, Inscripcion, Padre, Usuario
  Controllers/             Page, Auth, Admin, Registration, Export
  Views/
    layouts/               head, nav, footer, cookies, gate
    pages/                 index, navidad, easter, verano, legal
    auth/                  login, cuenta, mis-inscripciones
    admin/                 admin
  migrations/              Migraciones SQL
assets/                    tailwind.css, ui-enhancements.*, forms.js, gallery-preview.js, video/
img/                       Fotografías
src/                       Fuente de Tailwind
scripts/                   smoke.sh, backup.sh
*.php (raíz)               Entrypoints finos -> Controladores
```

Las URLs públicas no cambian: la raíz solo contiene entrypoints que llaman a los controladores.

- **Páginas públicas:** `index.php`, `navidad.php`, `easter.php`, `verano.php`, `legal.php`.
- **Área de padres:** `cuenta.php`, `mis-inscripciones.php`, `logout_padre.php`.
- **Panel:** `login.php`, `admin.php`, `logout.php`, `exportar.php`.
- **Backend:** `app/Models/Database.php` (conexión/migraciones), `inscribir.php` (alta de inscripciones).

## Rendimiento (≈100 usuarios)

- SQLite en modo **WAL** + `busy_timeout`, y **índices** en las columnas consultadas.
- Las **migraciones solo se ejecutan cuando cambia la versión** (marcador en `data/.schema-version`), no en cada petición.
- Assets con **caché larga** y `?v=filemtime`; compresión gzip y cabeceras de caché en `.htaccess`.
- `app/`, `data/`, `scripts/` y `src/` quedan **bloqueados por `.htaccess`** (no accesibles por URL).
- Recomendado en producción: **PHP-FPM + OPcache** y servir con **HTTP/2**. Para muchas más de 100 personas simultáneas, valora migrar a MySQL/MariaDB.

## Temporada automática

El texto del plazo de preinscripción de la portada, el año de cada campamento, el copyright y la fecha legal **cambian solos según la fecha** (incluido el cálculo real de la Semana Santa). No hay que editar años a mano:

- Enero → Domingo de Ramos: preinscripción de **Easter**.
- Semana Santa: **Easter** en marcha.
- Después de Pascua → junio: preinscripción de **Verano**.
- Julio–agosto: **Verano** en marcha.
- Septiembre–noviembre: preinscripción de **Navidad**.
- Diciembre: **Navidad** en marcha.

El **color de fondo** también cambia con la temporada: invierno **azul**, Easter **verde** y verano **naranja/rojo**. Las páginas de cada campamento mantienen siempre su propio color.

## Comandos

```sh
php -l archivo.php              # lint de un archivo
php scripts/migrate.php         # aplicar migraciones pendientes
./scripts/smoke.sh              # test de humo
./scripts/backup.sh             # backup de SQLite
npm install                     # instalar dependencias de build
npm run build                   # compilar Tailwind + islas React (Vite)
npm run build:css               # solo Tailwind -> assets/tailwind.css
npm run dev                     # Vite en desarrollo (HMR)
npm run watch:css               # recompilar Tailwind al guardar cambios
```

Para desarrollo con React: `npm run dev` en una terminal y `VITE_DEV=1 php -S localhost:8000` en otra.

**Despliegue completo:** ver [`DEPLOY.md`](DEPLOY.md).

## Notas de despliegue

- En Apache, `.htaccess` protege `.env`, `database.sqlite`, fuerza HTTPS, añade HSTS/CSP y bloquea `app/`, `data/`, `scripts/` y `resources/`. Necesita `AllowOverride All`.
- Fuentes, Bootstrap Icons y Alpine se sirven desde `assets/`; no hay CDNs de terceros.
- `robots.txt` y `sitemap.xml` son dinámicos (`robots.php`, `sitemap.php`) y usan `APP_URL`.
- El formulario envía un correo de confirmación con `mail()`; define `GRANJA_DISABLE_MAIL=1` para desactivarlo si no hay MTA configurado.
- La exportación usa `.xlsx` si la extensión `zip` está disponible; si no, cae a CSV.
- Backup: `DB_PATH`, `BACKUP_DIR`, `BACKUP_REMOTE` y `BACKUP_KEEP_DAYS`; ver `DEPLOY.md`.

## Seguridad

- Acciones destructivas del panel protegidas por CSRF (`includes/security.php`).
- Login con protección anti fuerza bruta (5 intentos / 15 min por IP).
- Los errores de base de datos se registran en el log de PHP y nunca se muestran al usuario.
