#!/usr/bin/env bash
# Smoke test: levanta el servidor PHP y comprueba que las páginas responden 200.
# Uso: ./scripts/smoke.sh [puerto]
set -euo pipefail

PORT="${1:-8787}"
cd "$(dirname "$0")/.."

php -S "127.0.0.1:${PORT}" >/dev/null 2>&1 &
PID=$!
trap 'kill "$PID" 2>/dev/null' EXIT
sleep 1

for page in index navidad easter verano legal login; do
    code=$(curl -s -o /dev/null -w "%{http_code}" "http://127.0.0.1:${PORT}/${page}.php")
    if [ "$code" != "200" ]; then
        echo "FAIL ${page}.php (${code})"
        exit 1
    fi
    echo "OK   ${page}.php"
done

echo "Smoke test correcto."
