#!/bin/bash
set -e

RAW="https://raw.githubusercontent.com/yadielonyx-hue/memory-kings-ecommerce-aws/main"

echo "=== 1. Descargando mk-api.php (MySQL 8.0 PDO) desde GitHub ==="
curl -fsSL "$RAW/drupal/web/mk-api.php" -o /tmp/mk-api.php
sudo docker cp /tmp/mk-api.php drupal-web-drupal-1:/opt/drupal/web/mk-api.php
sudo docker exec drupal-web-drupal-1 sh -c 'chown www-data:www-data /opt/drupal/web/mk-api.php && chmod 664 /opt/drupal/web/mk-api.php && php -l /opt/drupal/web/mk-api.php'

echo "=== 2. Inicializando tablas MySQL (mk_productos, mk_cupones, mk_pedidos, mk_pedido_detalle) ==="
curl -fsS "http://localhost/mk-api.php?action=state" | head -c 120
echo ""

echo "=== 3. Migrando pedidos existentes y eliminando mk_store_data.json público ==="
cat <<'PHPEOF' > /tmp/migrate_mk_mysql.php
<?php
$jsonFile = '/opt/drupal/web/sites/default/files/mk_store_data.json';
$pdo = new PDO(
    'mysql:host=db;port=3306;dbname=drupal;charset=utf8mb4',
    'drupal_user',
    'drupal_password_123',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

if (!file_exists($jsonFile)) {
    echo "NO_JSON_FILE_TO_MIGRATE\n";
    exit;
}

$data = json_decode(file_get_contents($jsonFile), true);
if (!is_array($data)) {
    echo "INVALID_JSON\n";
    exit;
}

if (!empty($data['stock']) && is_array($data['stock'])) {
    $upd = $pdo->prepare("UPDATE mk_productos SET stock = ? WHERE sku = ?");
    foreach ($data['stock'] as $sku => $qty) {
        if ($sku === 'SSSSSS') continue;
        $upd->execute([max(0, (int)$qty), $sku]);
    }
}

if (!empty($data['nextBoleta'])) {
    $pdo->prepare("UPDATE mk_correlativos SET siguiente = ? WHERE clave = 'boleta'")->execute([(int)$data['nextBoleta']]);
}
if (!empty($data['nextFactura'])) {
    $pdo->prepare("UPDATE mk_correlativos SET siguiente = ? WHERE clave = 'factura'")->execute([(int)$data['nextFactura']]);
}

$orders = array_reverse($data['orders'] ?? []);
$insOrd = $pdo->prepare("
    INSERT IGNORE INTO mk_pedidos
    (numero_orden, tipo_comprobante, serie_sunat, tipo_doc, num_doc, cliente, celular, tipo_entrega, direccion,
     metodo_pago, ref_pago, cuotas, cupon, descuento, subtotal, igv, total, estado, estado_texto, fecha_creacion)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$insDet = $pdo->prepare("
    INSERT INTO mk_pedido_detalle (pedido_id, sku, producto_nombre, precio_unitario, cantidad)
    VALUES (?, ?, ?, ?, ?)
");

$migrated = 0;
foreach ($orders as $o) {
    $insOrd->execute([
        $o['orderNum'], $o['invoiceType'], $o['invoiceNum'], $o['docType'], $o['docNum'],
        $o['customerName'], $o['phone'] ?? '', $o['deliveryType'] ?? '', $o['address'] ?? '',
        $o['payMethod'] ?? '', $o['payRef'] ?? '', $o['installments'] ?? 'Pago Directo',
        $o['couponCode'] ?? '', (float)($o['discount'] ?? 0), (float)$o['subtotal'],
        (float)$o['igv'], (float)$o['total'], (int)$o['status'], $o['statusText'], $o['createdAt']
    ]);
    if ($insOrd->rowCount() > 0) {
        $pid = (int)$pdo->lastInsertId();
        foreach (($o['items'] ?? []) as $it) {
            $insDet->execute([$pid, $it['sku'], $it['name'], (float)$it['price'], (int)$it['qty']]);
        }
        $migrated++;
    }
}

@unlink($jsonFile);
echo "PEDIDOS_MIGRADOS=$migrated\n";
echo "JSON_PUBLICO_EXISTE=" . (file_exists($jsonFile) ? "SI" : "NO (ELIMINADO)") . "\n";
PHPEOF

sudo docker cp /tmp/migrate_mk_mysql.php drupal-web-drupal-1:/tmp/migrate_mk_mysql.php
sudo docker exec drupal-web-drupal-1 php /tmp/migrate_mk_mysql.php
sudo docker exec drupal-web-drupal-1 rm -f /tmp/migrate_mk_mysql.php
rm -f /tmp/migrate_mk_mysql.php /tmp/mk-api.php

echo "=== 4. Verificando tablas en MySQL 8.0 ==="
sudo docker exec drupal-web-db-1 mysql -u drupal_user -pdrupal_password_123 drupal -e "SHOW TABLES LIKE 'mk_%';" 2>&1 | grep -v Warning
echo "=== 5. Pedidos guardados en MySQL (mk_pedidos) ==="
sudo docker exec drupal-web-db-1 mysql -u drupal_user -pdrupal_password_123 drupal -e "SELECT id, numero_orden, serie_sunat, cliente, total, estado_texto FROM mk_pedidos ORDER BY id DESC;" 2>&1 | grep -v Warning
echo "=== MIGRACION A MYSQL 8.0 COMPLETADA ==="

