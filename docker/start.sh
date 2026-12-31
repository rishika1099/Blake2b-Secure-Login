#!/usr/bin/env bash
# Starts MariaDB, loads fresh demo data, then starts Apache.
# If either one stops, the container exits so the host restarts it.
set -euo pipefail

mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld
mariadbd --user=mysql --bind-address=127.0.0.1 --port=3306 \
    --innodb-buffer-pool-size=32M --performance-schema=OFF --max-connections=30 &

for _ in $(seq 60); do
    mariadb-admin ping >/dev/null 2>&1 && break
    sleep 0.5
done
mariadb < /opt/setup.sql

echo "Listen $PORT" > /etc/apache2/ports.conf
apache2-foreground &
wait -n
exit 1
