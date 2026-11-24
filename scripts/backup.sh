#!/usr/bin/env bash
# Copia de seguridad de la base de datos SQLite.
# Uso: ./scripts/backup.sh
set -euo pipefail

cd "$(dirname "$0")/.."
mkdir -p backups

SRC="data/database.sqlite"
if [ ! -f "$SRC" ]; then
    echo "No existe $SRC. Nada que copiar."
    exit 0
fi

DEST="backups/database_$(date +%Y%m%d_%H%M%S).sqlite"
sqlite3 "$SRC" ".backup '$DEST'"
echo "Backup creado: $DEST"
