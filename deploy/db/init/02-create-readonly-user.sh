#!/bin/bash
# Dijalankan otomatis oleh image MariaDB, sekali saja saat volume database masih kosong.
set -euo pipefail

mariadb -uroot -p"${MARIADB_ROOT_PASSWORD}" <<SQL
CREATE USER IF NOT EXISTS '${DB_USER}'@'%' IDENTIFIED BY '${DB_PASS}';
GRANT SELECT ON dw_kelompok_5.* TO '${DB_USER}'@'%';
FLUSH PRIVILEGES;
SQL

echo "Read-only user ${DB_USER} siap."
