#!/bin/bash
set -e

NEW_PW="$1"
OLD_ROOT_PW="$2"
if [ -z "$NEW_PW" ] || [ -z "$OLD_ROOT_PW" ]; then
  echo "Uso: bash update-db-password.sh <NUEVA_CLAVE> <CLAVE_ROOT_ACTUAL>"
  exit 1
fi

RAW="https://raw.githubusercontent.com/yadielonyx-hue/memory-kings-ecommerce-aws/main"

echo "=== 1. Creando archivo privado ~/drupal-web/.env (permisos 600) ==="
mkdir -p ~/drupal-web
cat <<EOF > ~/drupal-web/.env
MYSQL_DATABASE=drupal
MYSQL_USER=drupal_user
MYSQL_PASSWORD=${NEW_PW}
MYSQL_ROOT_PASSWORD=${NEW_PW}
EOF
chmod 600 ~/drupal-web/.env

echo "=== 2. Actualizando docker-compose.yml y mk-api.php sin claves fijas ==="
curl -fsSL "$RAW/docker/drupal/docker-compose.yml" -o ~/drupal-web/docker-compose.yml
curl -fsSL "$RAW/drupal/web/mk-api.php" -o /tmp/mk-api.php
sudo docker cp /tmp/mk-api.php drupal-web-drupal-1:/opt/drupal/web/mk-api.php
sudo docker exec drupal-web-drupal-1 sh -c 'chown www-data:www-data /opt/drupal/web/mk-api.php && chmod 664 /opt/drupal/web/mk-api.php && php -l /opt/drupal/web/mk-api.php'
rm -f /tmp/mk-api.php

echo "=== 3. Cambiando clave en MySQL 8.0 (root y drupal_user) ==="
SQL="ALTER USER 'drupal_user'@'%' IDENTIFIED BY '${NEW_PW}'; ALTER USER 'root'@'localhost' IDENTIFIED BY '${NEW_PW}'; ALTER USER 'root'@'%' IDENTIFIED BY '${NEW_PW}'; FLUSH PRIVILEGES;"
sudo docker exec -e MYSQL_PWD="${OLD_ROOT_PW}" drupal-web-db-1 mysql -u root -e "$SQL" 2>/dev/null \
  || sudo docker exec -e MYSQL_PWD="${NEW_PW}" drupal-web-db-1 mysql -u root -e "$SQL"

echo "=== 4. Sincronizando settings.php de Drupal con la nueva clave ==="
cat <<'PHPEOF' > /tmp/upd_settings_pw.php
<?php
$newPw = $argv[1] ?? '';
$f = '/opt/drupal/web/sites/default/settings.php';
chmod($f, 0644);
$c = file_get_contents($f);
$pos = strrpos($c, "\$databases['default']['default']");
if ($pos !== false) {
    $head = substr($c, 0, $pos);
    $tail = preg_replace("/('password'\s*=>\s*)'[^']*'/", "$1'" . addslashes($newPw) . "'", substr($c, $pos), 1);
    $c = $head . $tail;
}
file_put_contents($f, $c);
chmod($f, 0444);
echo "SETTINGS_UPDATED\n";
PHPEOF
sudo docker cp /tmp/upd_settings_pw.php drupal-web-drupal-1:/tmp/upd_settings_pw.php
sudo docker exec drupal-web-drupal-1 php /tmp/upd_settings_pw.php "$NEW_PW"
sudo docker exec drupal-web-drupal-1 rm -f /tmp/upd_settings_pw.php
rm -f /tmp/upd_settings_pw.php

echo "=== 5. Verificando tienda Drupal y API MySQL en vivo ==="
echo -n "HTTP_HOME: "
curl -s -o /dev/null -w "%{http_code}\n" http://localhost/
echo -n "API_MYSQL: "
curl -s "http://localhost/mk-api.php?action=state" | head -c 140
echo ""
echo "=== CAMBIO COMPLETADO SIN ERRORES ==="
