# Despliegue en producción

Checklist para poner la web en un servidor real. Ajusta rutas, dominio y usuario de PHP-FPM.

## 1. Requisitos del servidor

- PHP **8.5.12+** (o 8.4.27+/8.3.36+/8.2.35+) con `pdo_sqlite`, `mbstring`, `zip` y `openssl`.
- Apache 2.4 con `mod_rewrite`, `mod_headers`, `mod_expires`, `mod_deflate` y `mod_access_compat`; o Nginx + PHP-FPM.
- **`AllowOverride All`** en Apache. Sin esto, `.htaccess` no protege `.env`, `data/` ni fuerza HTTPS.
- `sqlite3` y `rsync` para backups.
- HTTPS con Let's Encrypt y renovación automática.

## 2. Estructura y permisos

```text
/var/www/cuna/              <- document root (repo)
/var/www/cuna-data/         <- DB y backups fuera del web root
```

```sh
chown -R www-data:www-data /var/www/cuna /var/www/cuna-data
find /var/www/cuna -type d -exec chmod 755 {} \;
find /var/www/cuna -type f -exec chmod 644 {} \;
chmod 600 /var/www/cuna/.env
chmod 700 /var/www/cuna-data
```

`data/` sigue existiendo para el marcador de migraciones, pero la base puede vivir fuera:

```env
DB_PATH=/var/www/cuna-data/database.sqlite
```

## 3. `.env`

```sh
cp .env.example .env
# Edita:
#   GRANJA_ADMIN_PASSWORD=...
#   APP_KEY=$(openssl rand -base64 32)
#   APP_URL=https://tudominio.com
#   CUNA_IBAN=...
#   CUNA_TITULAR=...
#   GOOGLE_CLIENT_ID/SECRET (si usas OAuth)
chmod 600 .env
```

- Guarda una copia cifrada de `.env` y de `APP_KEY`. Si pierdes `APP_KEY`, el 2FA falla cerrado.
- Si no defines `GRANJA_ADMIN_PASSWORD`, la inicial se genera en `data/.admin-password` (0600). Bórrala cuando ya hayas entrado.
- No subas `.env` a Git ni lo dejes en el web root si puedes evitarlo.

## 4. Base de datos y migraciones

```sh
php scripts/migrate.php
```

La primera petición crea la DB y siembra el admin. Comprueba:

```sh
php -r 'require "app/Models/Database.php"; echo "DB OK\n";'
```

## 5. Apache (ejemplo)

```apache
<VirtualHost *:443>
    ServerName tudominio.com
    ServerAlias www.tudominio.com
    DocumentRoot /var/www/cuna

    <Directory /var/www/cuna>
        AllowOverride All
        Require all granted
    </Directory>

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/tudominio.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/tudominio.com/privkey.pem

    # Opcional: bloquear acceso directo a datos si Apache ignorara .htaccess
    <Directory /var/www/cuna-data>
        Require all denied
    </Directory>
</VirtualHost>
```

## 6. Nginx (ejemplo)

```nginx
server {
    listen 443 ssl http2;
    server_name tudominio.com www.tudominio.com;
    root /var/www/cuna;
    index index.php;

    location ~ /\.(?!well-known) { deny all; }
    location ^~ /app/    { deny all; }
    location ^~ /data/   { deny all; }
    location ^~ /scripts/{ deny all; }
    location ^~ /resources/{ deny all; }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.5-fpm.sock;
    }

    # robots.txt y sitemap.xml dinámicos
    location = /robots.txt  { rewrite ^ /robots.php last; }
    location = /sitemap.xml { rewrite ^ /sitemap.php last; }
}
```

## 7. Backups

Cron diario (ejemplo a las 03:00):

```cron
0 3 * * * cd /var/www/cuna && DB_PATH=/var/www/cuna-data/database.sqlite BACKUP_DIR=/var/www/cuna-data/backups BACKUP_REMOTE=user@backup:/cuna/ ./scripts/backup.sh >> /var/log/cuna-backup.log 2>&1
```

- Retención local: 30 días (configurable con `BACKUP_KEEP_DAYS`).
- Copia remota con `rsync` si defines `BACKUP_REMOTE`.
- Prueba una restauración en staging antes de fiarte del backup.
- Guarda `.env` y `APP_KEY` en un backup cifrado separado.

## 8. Correo

- Configura SMTP del hosting o un proveedor (SPF, DKIM, DMARC).
- Prueba una inscripción real y revisa la bandeja de entrada y spam.
- Si no hay correo todavía: `GRANJA_DISABLE_MAIL=1` y gestiona el pago desde `mis-inscripciones.php`.
- Revisa que `no-reply@granjaescuela.com` sea un remitente válido.

## 9. OAuth (opcional)

- Google Cloud Console: URI `https://tudominio.com/oauth_callback.php?provider=google`.
- Facebook: URI equivalente.
- Rellena `APP_URL`, `GOOGLE_CLIENT_ID/SECRET`, `FACEBOOK_APP_ID/SECRET` en `.env`.

## 10. Despliegue y rollback

```sh
cd /var/www/cuna
git pull origin main
# Solo si cambiaste React/Tailwind:
npm ci && npm run build
php scripts/migrate.php
php scripts/smoke.sh
sudo systemctl reload php8.5-fpm
```

- Haz backup de la DB antes de cada deploy.
- Etiqueta la release: `git tag -a v2026.11 -m "Producción"`.
- Rollback: `git checkout <tag>` + restaurar la DB del backup + recargar PHP-FPM.
- Si usas OPcache con `validate_timestamps=0`, recarga PHP-FPM para limpiar la caché.

## 11. QA antes de abrir

- [ ] Home, campamentos, legal y móvil.
- [ ] Alta de padre, login email y OAuth.
- [ ] Inscripción completa, duplicado, throttle y correo.
- [ ] `mis-inscripciones.php` y datos de pago.
- [ ] Admin: login, QR de Google Authenticator, código, cambio de estado, exportación `.xlsx`.
- [ ] Cambio de contraseña del admin y `php scripts/reset-2fa.php admin`.
- [ ] `robots.txt`, `sitemap.xml`, 404 y redirecciones HTTPS.
- [ ] `.env`, `data/`, `app/`, `scripts/` no accesibles por HTTP.
- [ ] Backup y restauración en staging.

## 12. Monitorización

- Uptime del dominio y de `login.php`.
- Alertas de errores PHP (`error_log`), disco y tamaño de la DB.
- Backup correcto cada día.
- Renovación del certificado TLS.
- Revisa `SECURITY.md` y mantén PHP parcheado.

## 13. Notas de seguridad

- `APP_KEY` cifra el secreto TOTP. No la cambies con 2FA ya configurado.
- `TRUST_PROXY=1` solo si hay un proxy de confianza delante; si no, se usa `REMOTE_ADDR`.
- El 2FA tiene límite de 5 intentos / 15 min por usuario e IP y caduca a los 10 min.
- La sesión del admin caduca por inactividad a los 30 min.
- La CSP es pragmática porque Alpine usa `eval`; al migrar Alpine a JS propio se puede endurecer.
- Si el hosting no permite `.htaccess`, usa la configuración Nginx equivalente y bloquea `.env`/`data/` a nivel de servidor.
