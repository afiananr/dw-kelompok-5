#!/bin/bash
# Menyesuaikan konfigurasi Mondrian dari setting XAMPP (Windows, localhost, root)
# ke container: database di host "db" dengan user read-only.
set -euo pipefail

WEBINF="${WEBINF:-/usr/local/tomcat/webapps/mondrian/WEB-INF}"

if [ ! -d "$WEBINF" ]; then
  echo "ERROR: $WEBINF tidak ada. Salin isi webapp Mondrian dari XAMPP ke mondrian/webapp/ lalu build ulang." >&2
  exit 1
fi

# 1) web.xml: path DataSourcesConfig di XAMPP berupa path Windows (file:C:/xampp/...).
#    Arahkan ke datasources.xml di dalam container.
sed -i -E "s#<param-value>file:[^<]*datasources\.xml</param-value>#<param-value>file:${WEBINF}/datasources.xml</param-value>#g" \
  "$WEBINF/web.xml"
echo "DataSourcesConfig -> file:${WEBINF}/datasources.xml"

# 2) Connect string JDBC (jdbc:mariadb:// atau jdbc:mysql://) di datasources.xml, properties, dan JSP query
mapfile -t FILES < <(grep -rlE "jdbc:(mysql|mariadb)://|Jdbc(User|Password)=" "$WEBINF" \
  --include='*.xml' --include='*.properties' --include='*.jsp' --exclude-dir=classes --exclude-dir=lib || true)

for f in "${FILES[@]}"; do
  sed -i -E \
    -e "s#jdbc:(mysql|mariadb)://(localhost|127\.0\.0\.1)(:3306)?/#jdbc:\1://${DB_HOST}:3306/#g" \
    -e "s#JdbcUser=[^;\"&<]*#JdbcUser=${DB_USER}#g" \
    -e "s#JdbcPassword=[^;\"&<]*#JdbcPassword=${DB_PASS}#g" \
    "$f"
  # Kalau sebelumnya tidak ada JdbcPassword sama sekali, tambahkan setelah JdbcUser
  if grep -q "JdbcUser=${DB_USER}" "$f" && ! grep -q "JdbcPassword=" "$f"; then
    sed -i -E "s#JdbcUser=${DB_USER}#JdbcUser=${DB_USER};JdbcPassword=${DB_PASS}#g" "$f"
  fi
  echo "Koneksi JDBC disesuaikan: ${f#$WEBINF/}"
done

if [ "${ENTRYPOINT_NO_EXEC:-0}" = "1" ]; then exit 0; fi
exec catalina.sh run
