#!/usr/bin/env bash
# Starts a private MariaDB and the PHP site, both reachable only from this machine.
# Database files live in .localdb/. Ctrl+C stops everything.
set -euo pipefail
cd "$(dirname "$0")"

export DB_HOST=127.0.0.1 DB_PORT="${DB_PORT:-3307}"
PORT="${PORT:-8000}"
DATA="$PWD/.localdb"
SOCK="$(mktemp -d)/db.sock"

if [ ! -d "$DATA" ]; then
    mariadb-install-db --no-defaults --datadir="$DATA" --auth-root-authentication-method=normal >/dev/null
fi

mariadbd --no-defaults --datadir="$DATA" --socket="$SOCK" \
    --bind-address=127.0.0.1 --port="$DB_PORT" 2>"$DATA/server.log" &
DB_PID=$!
PHP_PID=
stop() {
    trap - EXIT INT TERM
    kill $PHP_PID $DB_PID 2>/dev/null || true
    wait
}
trap stop EXIT
trap 'stop; exit 0' INT TERM

for _ in $(seq 60); do
    mariadb-admin --no-defaults -uroot --socket="$SOCK" ping >/dev/null 2>&1 && break
    sleep 0.5
done
mariadb --no-defaults -uroot --socket="$SOCK" < sql/setup.sql

echo "Open http://localhost:$PORT"
php -S "localhost:$PORT" -t public includes/router.php &
PHP_PID=$!
wait $PHP_PID
