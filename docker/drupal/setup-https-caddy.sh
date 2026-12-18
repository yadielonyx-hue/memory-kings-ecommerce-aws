#!/bin/bash
set -e
DR_IP="$1"
N8_IP="$2"
DOMAIN="memorykings.${DR_IP//./-}.sslip.io"

echo "=== 1. Creating Caddyfile for $DOMAIN ==="
mkdir -p ~/caddy-https
cat <<EOF > ~/caddy-https/Caddyfile
{
    auto_https disable_redirects
    http_port 8088
}

${DOMAIN} {
    tls {
        issuer acme {
            disable_http_challenge
        }
    }
    handle /webhook/* {
        reverse_proxy http://${N8_IP}:80
    }
    handle {
        reverse_proxy http://drupal-web-drupal-1:80 {
            header_up X-Forwarded-Proto https
            header_up X-Forwarded-For {remote_host}
            header_up Host {host}
        }
    }
}
EOF

echo "=== 2. Launching Caddy container on port 443 ==="
sudo docker rm -f mk-https-proxy 2>/dev/null || true
sudo docker run -d --name mk-https-proxy --restart always \
  --network drupal-web_default \
  -p 443:443 \
  -v "$HOME/caddy-https/Caddyfile:/etc/caddy/Caddyfile:ro" \
  -v caddy_data:/data \
  -v caddy_config:/config \
  caddy:2-alpine

echo "=== 3. Enable reverse_proxy in Drupal settings.php ==="
cat <<'PHPSCRIPT' > /tmp/add_rp.php
<?php
$s = '/opt/drupal/web/sites/default/settings.php';
$c = file_get_contents($s);
if (strpos($c, 'MK_REVERSE_PROXY') === false) {
    chmod($s, 0644);
    $add = "\n// MK_REVERSE_PROXY\n"
      . "\$settings['reverse_proxy'] = TRUE;\n"
      . "\$settings['reverse_proxy_addresses'] = [\$_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'];\n"
      . "\$settings['reverse_proxy_trusted_headers'] =\n"
      . "  \\Symfony\\Component\\HttpFoundation\\Request::HEADER_X_FORWARDED_FOR |\n"
      . "  \\Symfony\\Component\\HttpFoundation\\Request::HEADER_X_FORWARDED_HOST |\n"
      . "  \\Symfony\\Component\\HttpFoundation\\Request::HEADER_X_FORWARDED_PORT |\n"
      . "  \\Symfony\\Component\\HttpFoundation\\Request::HEADER_X_FORWARDED_PROTO;\n";
    file_put_contents($s, $c . $add);
    chmod($s, 0444);
    echo "REVERSE_PROXY_ADDED\n";
} else {
    echo "REVERSE_PROXY_ALREADY_PRESENT\n";
}
PHPSCRIPT
sudo docker cp /tmp/add_rp.php drupal-web-drupal-1:/tmp/add_rp.php
sudo docker exec drupal-web-drupal-1 php /tmp/add_rp.php

echo "=== 4. Update Drupal Chat Widget webhookUrl for HTTPS + HTTP ==="
SQL="UPDATE block_content__body SET body_value = REGEXP_REPLACE(body_value, 'webhookUrl: ''[^'']+''', 'webhookUrl: (window.location.protocol === ''https:'' ? ''/webhook/memory-kings-chat/chat'' : ''http://${N8_IP}/webhook/memory-kings-chat/chat'')'); UPDATE block_content_revision__body SET body_value = REGEXP_REPLACE(body_value, 'webhookUrl: ''[^'']+''', 'webhookUrl: (window.location.protocol === ''https:'' ? ''/webhook/memory-kings-chat/chat'' : ''http://${N8_IP}/webhook/memory-kings-chat/chat'')');"
sudo docker exec drupal-web-db-1 mysql --default-character-set=utf8mb4 -uroot -proot_password_123 drupal -e "$SQL" 2>/dev/null || true

for t in $(sudo docker exec drupal-web-db-1 mysql -uroot -proot_password_123 drupal -N -e "SHOW TABLES LIKE 'cache\_%'" 2>/dev/null); do
  sudo docker exec drupal-web-db-1 mysql -uroot -proot_password_123 drupal -e "TRUNCATE $t;" 2>/dev/null || true
done

echo "=== 5. Wait 15s for SSL certificate ==="
sleep 15
sudo docker logs mk-https-proxy 2>&1 | tail -25
echo "DOMAIN_URL=https://${DOMAIN}/"
