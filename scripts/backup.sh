#!/usr/bin/env bash
# Copia de seguridad de SQLite + retención + copia remota opcional.
# Uso: ./scripts/backup.sh
# Variables:
#   DB_PATH       ruta de la base (por defecto data/database.sqlite)
#   BACKUP_DIR    carpeta local (por defecto backups)
#   BACKUP_REMOTE destino rsync opcional, p. ej. user@host:/backups/cuna/
#   BACKUP_KEEP_DAYS  días de retención (por defecto 30)
set -euo pipefail

cd "$(dirname "$0")/.."

DB_PATH="${DB_PATH:-data/database.sqlite}"
BACKUP_DIR="${BACKUP_DIR:-backups}"
BACKUP_KEEP_DAYS="${BACKUP_KEEP_DAYS:-30}"

if ! command -v sqlite3 >/dev/null 2>&1; then
    echo "Falta sqlite3. Instálalo antes de usar este script." >&2
    exit 1
fi

if [ ! -f "$DB_PATH" ]; then
    echo "No existe $DB_PATH. Nada que copiar."
    exit 0
fi

mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR" 2>/dev/null || true

DEST="$BACKUP_DIR/database_$(date +%Y%m%d_%H%M%S).sqlite"
sqlite3 "$DB_PATH" ".backup '$DEST'"
chmod 600 "$DEST"
echo "Backup creado: $DEST"

# Retención local.
find "$BACKUP_DIR" -type f -name 'database_*.sqlite' -mtime +"$BACKUP_KEEP_DAYS" -delete

# Copia fuera del servidor (opcional).
if [ -n "${BACKUP_REMOTE:-}" ]; then
    if ! command -v rsync >/dev/null 2>&1; then
        echo "BACKUP_REMOTE definido pero falta rsync." >&2
        exit 1
    fi
    rsync -a "$DEST" "$BACKUP_REMOTE"
    echo "Copia remota enviada a $BACKUP_REMOTE"
fi
