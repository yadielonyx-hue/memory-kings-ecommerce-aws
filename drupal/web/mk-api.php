<?php
/**
 * Memory Kings Perú S.A.C. — Backend E-Commerce & Administración sobre MySQL 8.0 (PDO)
 * Tablas relacionales en la BD `drupal`:
 *   - mk_productos
 *   - mk_cupones
 *   - mk_pedidos
 *   - mk_pedido_detalle (FK -> mk_pedidos.id)
 *   - mk_correlativos (series SUNAT B001 / F001)
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$defaultCategoryImages = [
    'laptop'      => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=700&q=80',
    'workstation' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=700&q=80',
    'server'      => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=700&q=80',
    'monitor'     => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=700&q=80',
    'periferico'  => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=700&q=80',
    'otros'       => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80',
];

$defaultCategoryLabels = [
    'laptop'      => 'Laptop Profesional',
    'workstation' => 'PC / Workstation',
    'server'      => 'Servidor Corporativo',
    'monitor'     => 'Monitor Profesional',
    'periferico'  => 'Accesorios / Periféricos',
    'otros'       => 'Otros Equipos',
];

$initialProducts = [
    'MK-34901' => [
        'sku' => 'MK-34901',
        'name' => 'ASUS ROG Strix G16 Core i9',
        'title' => 'Laptop ASUS ROG Strix G16 Core i9-14900HX / RTX 4070',
        'catKey' => 'laptop',
        'catLabel' => 'Laptop Gaming / IA',
        'badge' => 'Garantía Oficial',
        'offer' => '-10%',
        'img' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 32GB DDR5 | SSD: 1TB NVMe
Video: NVIDIA RTX 4070 8GB | Pantalla 16" QHD+ 240Hz',
        'cpu' => 'Intel Core i9-14900HX (24 núcleos)',
        'ram' => '32GB DDR5 5600MHz',
        'storage' => '1TB SSD NVMe Gen4',
        'gpu' => 'NVIDIA RTX 4070 8GB GDDR6',
        'screen' => '16" QHD+ 240Hz ROG Nebula',
        'price' => 7499,
        'stock' => 12
    ],
    'MK-88210' => [
        'sku' => 'MK-88210',
        'name' => 'Lenovo ThinkPad P16v 64GB',
        'title' => 'Lenovo ThinkPad P16v Gen 2 Core Ultra 9 / 64GB RAM',
        'catKey' => 'laptop',
        'catLabel' => 'Workstation Móvil',
        'badge' => 'Uso Ingeniería',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 64GB DDR5 | SSD: 2TB NVMe
Video: NVIDIA RTX 2000 Ada 8GB | Win 11 Pro',
        'cpu' => 'Intel Core Ultra 9 185H vPro',
        'ram' => '64GB DDR5 ECC-ready',
        'storage' => '2TB SSD NVMe PCIe 4.0',
        'gpu' => 'NVIDIA RTX 2000 Ada 8GB ISV',
        'screen' => '16" WUXGA IPS 100% sRGB',
        'price' => 6850,
        'stock' => 8
    ],
    'MK-19044' => [
        'sku' => 'MK-19044',
        'name' => 'Laptop Lenovo LOQ 15 RTX 4060',
        'title' => 'Laptop Lenovo LOQ 15 Core i7-13650HX / RTX 4060',
        'catKey' => 'laptop',
        'catLabel' => 'Laptop Ingeniería',
        'badge' => 'Más Vendido',
        'offer' => '-12%',
        'img' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 16GB DDR5 | SSD: 512GB NVMe
Video: RTX 4060 8GB | Pantalla 15.6" FHD 144Hz',
        'cpu' => 'Intel Core i7-13650HX (14 núcleos)',
        'ram' => '16GB DDR5',
        'storage' => '512GB SSD NVMe',
        'gpu' => 'NVIDIA RTX 4060 8GB',
        'screen' => '15.6" FHD IPS 144Hz G-SYNC',
        'price' => 4290,
        'stock' => 20
    ],
    'MK-22410' => [
        'sku' => 'MK-22410',
        'name' => 'Laptop MSI Katana 17 RTX 4070',
        'title' => 'Laptop MSI Katana 17 B13V Core i7-13700H / RTX 4070',
        'catKey' => 'laptop',
        'catLabel' => 'Laptop Gaming 17"',
        'badge' => 'Gaming &amp; CAD',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 32GB DDR5 | SSD: 1TB NVMe Gen4
Video: NVIDIA RTX 4070 8GB | Pantalla 17.3" FHD 144Hz',
        'cpu' => 'Intel Core i7-13700H',
        'ram' => '32GB DDR5',
        'storage' => '1TB SSD NVMe Gen4',
        'gpu' => 'NVIDIA RTX 4070 8GB',
        'screen' => '17.3" FHD 144Hz IPS-Level',
        'price' => 5990,
        'stock' => 10
    ],
    'MK-99012' => [
        'sku' => 'MK-99012',
        'name' => 'Workstation Ryzen 9 + RTX 4080S',
        'title' => 'PC Workstation AMD Ryzen 9 9950X + RTX 4080 Super',
        'catKey' => 'workstation',
        'catLabel' => 'PC Workstation',
        'badge' => 'Alto Rendimiento',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 64GB DDR5 6000MHz | Placa X670E
Video: RTX 4080 Super 16GB | Fuente 1000W Gold',
        'cpu' => 'AMD Ryzen 9 9950X (16 núcleos)',
        'ram' => '64GB DDR5 6000MHz',
        'storage' => '2TB SSD NVMe + Placa X670E',
        'gpu' => 'NVIDIA RTX 4080 Super 16GB',
        'screen' => 'Chasis E-ATX + Fuente 1000W Gold',
        'price' => 10890,
        'stock' => 5
    ],
    'MK-99105' => [
        'sku' => 'MK-99105',
        'name' => 'PC Core i7-14700K + RTX 4070S',
        'title' => 'PC Workstation Intel Core i7-14700K + RTX 4070 Super',
        'catKey' => 'workstation',
        'catLabel' => 'PC Arquitectura',
        'badge' => 'Arquitectura &amp; 3D',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 32GB DDR5 6000MHz | SSD: 2TB NVMe
Video: RTX 4070 Super 12GB | Refrigeración Líquida 360mm',
        'cpu' => 'Intel Core i7-14700K (20 núcleos)',
        'ram' => '32GB DDR5 6000MHz',
        'storage' => '2TB SSD NVMe Gen4',
        'gpu' => 'NVIDIA RTX 4070 Super 12GB',
        'screen' => 'Liquid Cooler 360mm ARGB',
        'price' => 7690,
        'stock' => 9
    ],
    'MK-99240' => [
        'sku' => 'MK-99240',
        'name' => 'Workstation Core i9 + RTX 4090',
        'title' => 'Workstation IA Intel Core i9-14900K + RTX 4090 24GB',
        'catKey' => 'workstation',
        'catLabel' => 'Workstation IA',
        'badge' => 'Inteligencia Artificial',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1624705002806-5d72df19c3ad?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 128GB DDR5 | SSD: 4TB NVMe PCIe 4.0
Video: NVIDIA RTX 4090 24GB | Fuente 1200W Platinum',
        'cpu' => 'Intel Core i9-14900K (24 núcleos)',
        'ram' => '128GB DDR5',
        'storage' => '4TB SSD NVMe PCIe 4.0',
        'gpu' => 'NVIDIA RTX 4090 24GB GDDR6X',
        'screen' => 'Fuente 1200W Platinum ATX 3.0',
        'price' => 15990,
        'stock' => 3
    ],
    'MK-99318' => [
        'sku' => 'MK-99318',
        'name' => 'PC Ryzen 7 7800X3D + RTX 4070TiS',
        'title' => 'PC Gamer AMD Ryzen 7 7800X3D + RTX 4070 Ti Super',
        'catKey' => 'workstation',
        'catLabel' => 'PC Gaming 3D',
        'badge' => 'Gaming 3D',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1600861194942-f883de0dfe96?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 32GB DDR5 6000MHz | SSD: 1TB NVMe
Video: RTX 4070 Ti Super 16GB | Case ARGB Templado',
        'cpu' => 'AMD Ryzen 7 7800X3D 3D V-Cache',
        'ram' => '32GB DDR5 6000MHz',
        'storage' => '1TB SSD NVMe Gen4',
        'gpu' => 'NVIDIA RTX 4070 Ti Super 16GB',
        'screen' => 'Case Cristal Templado ARGB',
        'price' => 8250,
        'stock' => 7
    ],
    'MK-55019' => [
        'sku' => 'MK-55019',
        'name' => 'Servidor Dell PowerEdge T550',
        'title' => 'Servidor Dell PowerEdge T550 Dual Intel Xeon Silver',
        'catKey' => 'server',
        'catLabel' => 'Servidor Corporativo',
        'badge' => 'Corporativo',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 128GB ECC | Discos: 4x 1.92TB SSD RAID
2x Xeon Silver 4310 | Fuente Redundante 1100W',
        'cpu' => '2x Intel Xeon Silver 4310 (24C/48T)',
        'ram' => '128GB DDR4 ECC Registered',
        'storage' => '4x 1.92TB SSD Enterprise RAID',
        'gpu' => 'PERC H755 + iDRAC9 Enterprise',
        'screen' => 'Torre 5U + Fuente Redundante 1100W',
        'price' => 14500,
        'stock' => 4
    ],
    'MK-55102' => [
        'sku' => 'MK-55102',
        'name' => 'Servidor HPE ProLiant DL380 Gen11',
        'title' => 'Servidor Rack HPE ProLiant DL380 Gen11 Xeon Gold',
        'catKey' => 'server',
        'catLabel' => 'Servidor Rack 2U',
        'badge' => 'Data Center 2U',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 128GB DDR5 ECC | Discos: 4x 2.4TB SAS 10K
Intel Xeon Gold 5416S 16-Core | Chasis Rack 2U',
        'cpu' => 'Intel Xeon Gold 5416S (16 núcleos)',
        'ram' => '128GB DDR5 SmartMemory ECC',
        'storage' => '4x 2.4TB SAS 10K Enterprise',
        'gpu' => 'HPE iLO 6 + MR416i-p RAID',
        'screen' => 'Chasis Rack 2U Doble Fuente 800W',
        'price' => 18900,
        'stock' => 3
    ],
    'MK-55215' => [
        'sku' => 'MK-55215',
        'name' => 'Servidor Lenovo ThinkSystem ST250',
        'title' => 'Servidor Torre Lenovo ThinkSystem ST250 V2 Xeon',
        'catKey' => 'server',
        'catLabel' => 'Servidor PYME / ERP',
        'badge' => 'PYMES / ERP',
        'offer' => '-10%',
        'img' => 'https://images.unsplash.com/photo-1597852074816-d933c7d2b988?auto=format&fit=crop&w=700&q=80',
        'specs' => 'RAM: 64GB ECC | Discos: 2x 1TB SSD Enterprise RAID 1
Intel Xeon E-2356G 6-Core | Facturación y Base de Datos',
        'cpu' => 'Intel Xeon E-2356G (6C / 3.2GHz)',
        'ram' => '64GB TruDDR4 ECC',
        'storage' => '2x 1TB SSD Enterprise RAID 1',
        'gpu' => 'XClarity Controller Enterprise',
        'screen' => 'Torre Silenciosa para Oficina',
        'price' => 6490,
        'stock' => 8
    ],
    'MK-55340' => [
        'sku' => 'MK-55340',
        'name' => 'Servidor NAS Synology DS1821+ 32TB',
        'title' => 'Servidor NAS Synology DiskStation DS1821+ (32TB RAID)',
        'catKey' => 'server',
        'catLabel' => 'Storage NAS RAID',
        'badge' => 'Backup Empresarial',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=700&q=80',
        'specs' => 'CPU: AMD Ryzen Quad-Core | RAM: 32GB ECC DDR4
Incluye 4x 8TB Seagate IronWolf Pro (8 Bahías Totales)',
        'cpu' => 'AMD Ryzen V1500B Quad-Core',
        'ram' => '32GB DDR4 ECC',
        'storage' => '32TB (4x 8TB Seagate IronWolf Pro)',
        'gpu' => '4x Gigabit LAN + 2x M.2 NVMe Cache',
        'screen' => 'Gabinete 8 Bahías Hot-Swap',
        'price' => 9200,
        'stock' => 6
    ],
    'MK-34011' => [
        'sku' => 'MK-34011',
        'name' => 'Monitor Curvo LG 34 WQHD',
        'title' => 'Monitor Curvo LG UltraGear 34" WQHD 160Hz USB-C',
        'catKey' => 'monitor',
        'catLabel' => 'Monitor UltraWide',
        'badge' => 'UltraWide',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=700&q=80',
        'specs' => 'Resolución: 3440 x 1440 (21:9 UltraWide)
Puertos: USB-C 90W, HDMI 2.1, DisplayPort',
        'cpu' => 'Panel Curvo 34" (21:9)',
        'ram' => '160Hz Refresh Rate',
        'storage' => 'USB-C 90W + HDMI 2.1 + DP',
        'gpu' => 'AMD FreeSync Premium + HDR10',
        'screen' => '3440 x 1440 WQHD',
        'price' => 1899,
        'stock' => 15
    ],
    'MK-34120' => [
        'sku' => 'MK-34120',
        'name' => 'Monitor ASUS TUF 27 QHD 180Hz',
        'title' => 'Monitor Gamer ASUS TUF Gaming 27" QHD 180Hz IPS',
        'catKey' => 'monitor',
        'catLabel' => 'Monitor Gaming 2K',
        'badge' => 'Gaming 2K',
        'offer' => '-8%',
        'img' => 'https://images.unsplash.com/photo-1551645120-d70bfe84c826?auto=format&fit=crop&w=700&q=80',
        'specs' => 'Resolución: 2560 x 1440 (2K QHD) | Panel Fast IPS 1ms
G-SYNC Compatible, DisplayHDR 400, Base Ergonómica',
        'cpu' => 'Panel Fast IPS 27" (16:9)',
        'ram' => '180Hz + 1ms GTG',
        'storage' => '2x HDMI 2.0 + DisplayPort 1.4',
        'gpu' => 'NVIDIA G-SYNC Compatible',
        'screen' => '2560 x 1440 QHD',
        'price' => 1199,
        'stock' => 18
    ],
    'MK-34250' => [
        'sku' => 'MK-34250',
        'name' => 'Monitor Dell UltraSharp 32 4K',
        'title' => 'Monitor Profesional Dell UltraSharp 32" 4K USB-C Hub',
        'catKey' => 'monitor',
        'catLabel' => 'Monitor Profesional',
        'badge' => 'Diseño &amp; 4K',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1585792180666-f7347c490ee2?auto=format&fit=crop&w=700&q=80',
        'specs' => 'Resolución: 3840 x 2160 (4K UHD) | IPS Black 99% DCI-P3
Hub RJ45 Ethernet + USB-C Power Delivery 90W',
        'cpu' => 'Panel IPS Black 31.5" 4K',
        'ram' => '99% DCI-P3 Calibrado de Fábrica',
        'storage' => 'Hub RJ45 + USB-C 90W + KVM',
        'gpu' => 'VESA DisplayHDR 400',
        'screen' => '3840 x 2160 UHD 4K',
        'price' => 2890,
        'stock' => 9
    ],
    'MK-34380' => [
        'sku' => 'MK-34380',
        'name' => 'Monitor Samsung Odyssey G9 49',
        'title' => 'Monitor Curvo Samsung Odyssey G9 49" Dual QHD 240Hz',
        'catKey' => 'monitor',
        'catLabel' => 'Monitor Super UltraWide',
        'badge' => 'Super UltraWide 49"',
        'offer' => '',
        'img' => 'https://images.unsplash.com/photo-1547119957-637f8679db1e?auto=format&fit=crop&w=700&q=80',
        'specs' => 'Resolución: 5120 x 1440 (32:9 Curvo 1000R)
240Hz 1ms GTG | Equivalente a 2 monitores QHD de 27"',
        'cpu' => 'Panel Curvo 1000R de 49" (32:9)',
        'ram' => '240Hz + 1ms GTG',
        'storage' => 'DisplayPort 1.4 + 2x HDMI + USB Hub',
        'gpu' => 'G-SYNC + DisplayHDR 1000',
        'screen' => '5120 x 1440 Dual QHD',
        'price' => 4590,
        'stock' => 5
    ],
];

$initialCoupons = [
    'NAVIDAD10' => ['code' => 'NAVIDAD10', 'type' => 'percent', 'value' => 10,  'label' => '10% Dcto. Navideño',      'active' => 1],
    'UNI2026'   => ['code' => 'UNI2026',   'type' => 'percent', 'value' => 15,  'label' => '15% Dcto. Universitario', 'active' => 1],
    'MKVIP'     => ['code' => 'MKVIP',     'type' => 'fixed',   'value' => 200, 'label' => 'S/ 200.00 Bono VIP',      'active' => 1],
];

$statusLabels = [
    1 => 'Orden Recibida y Pago Verificado',
    2 => 'En Preparación en Almacén (Miraflores)',
    3 => 'En Camino (Delivery Express)',
    4 => 'Entregado al Cliente',
    5 => 'Anulado (Nota de Crédito SUNAT — Stock Devuelto)',
];

// Conexión segura PDO a MySQL 8.0 leyendo credenciales desde variables de entorno o bloque real $databases de settings.php
$dbHost = getenv('MYSQL_HOST') ?: 'db';
$dbPort = getenv('MYSQL_PORT') ?: '3306';
$dbName = getenv('MYSQL_DATABASE') ?: 'drupal';
$dbUser = getenv('MYSQL_USER') ?: 'drupal_user';
$dbPass = getenv('MYSQL_PASSWORD') ?: '';
if ($dbPass === '' && file_exists(__DIR__ . '/sites/default/settings.php')) {
    $sRaw = (string)@file_get_contents(__DIR__ . '/sites/default/settings.php');
    $pos = strrpos($sRaw, "\$databases['default']['default']");
    $tail = ($pos !== false) ? substr($sRaw, $pos) : $sRaw;
    if (preg_match("/'password'\s*=>\s*'([^']*)'/", $tail, $m)) { $dbPass = $m[1]; }
    if (preg_match("/'username'\s*=>\s*'([^']*)'/", $tail, $m)) { $dbUser = $m[1]; }
    if (preg_match("/'database'\s*=>\s*'([^']*)'/", $tail, $m)) { $dbName = $m[1]; }
    if (preg_match("/'host'\s*=>\s*'([^']*)'/",     $tail, $m)) { $dbHost = $m[1]; }
}
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error de conexión MySQL: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
}

function initSchema(PDO $pdo, array $initialProducts, array $initialCoupons): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mk_productos (
            sku VARCHAR(32) PRIMARY KEY,
            nombre VARCHAR(120) NOT NULL,
            titulo VARCHAR(200) NOT NULL,
            categoria_key VARCHAR(32) NOT NULL,
            categoria_label VARCHAR(80) NOT NULL,
            etiqueta VARCHAR(60) DEFAULT 'Garantía Oficial',
            oferta VARCHAR(30) DEFAULT '',
            imagen_url TEXT,
            especificaciones TEXT,
            cpu VARCHAR(120) DEFAULT '',
            ram VARCHAR(120) DEFAULT '',
            almacenamiento VARCHAR(120) DEFAULT '',
            gpu VARCHAR(120) DEFAULT '',
            pantalla VARCHAR(120) DEFAULT '',
            precio DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mk_cupones (
            codigo VARCHAR(40) PRIMARY KEY,
            tipo ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
            valor DECIMAL(10,2) NOT NULL,
            descripcion VARCHAR(120) DEFAULT '',
            activo TINYINT(1) NOT NULL DEFAULT 1,
            actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mk_pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            numero_orden VARCHAR(40) NOT NULL UNIQUE,
            tipo_comprobante VARCHAR(60) NOT NULL,
            serie_sunat VARCHAR(40) NOT NULL,
            tipo_doc VARCHAR(10) NOT NULL,
            num_doc VARCHAR(20) NOT NULL,
            cliente VARCHAR(150) NOT NULL,
            celular VARCHAR(25) DEFAULT '',
            tipo_entrega VARCHAR(80) DEFAULT '',
            direccion VARCHAR(255) DEFAULT '',
            metodo_pago VARCHAR(80) DEFAULT '',
            ref_pago VARCHAR(80) DEFAULT '',
            cuotas VARCHAR(60) DEFAULT 'Pago Directo',
            cupon VARCHAR(40) DEFAULT '',
            descuento DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            subtotal DECIMAL(10,2) NOT NULL,
            igv DECIMAL(10,2) NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            estado TINYINT NOT NULL DEFAULT 1,
            estado_texto VARCHAR(100) NOT NULL,
            fecha_creacion VARCHAR(30) NOT NULL,
            creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mk_pedido_detalle (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pedido_id INT NOT NULL,
            sku VARCHAR(32) NOT NULL,
            producto_nombre VARCHAR(180) NOT NULL,
            precio_unitario DECIMAL(10,2) NOT NULL,
            cantidad INT NOT NULL,
            CONSTRAINT fk_mk_detalle_pedido FOREIGN KEY (pedido_id) REFERENCES mk_pedidos(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mk_correlativos (
            clave VARCHAR(20) PRIMARY KEY,
            siguiente INT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("INSERT IGNORE INTO mk_correlativos (clave, siguiente) VALUES ('boleta', 1), ('factura', 1)");

    if ((int)$pdo->query("SELECT COUNT(*) FROM mk_productos")->fetchColumn() === 0) {
        seedProducts($pdo, $initialProducts);
    }
    if ((int)$pdo->query("SELECT COUNT(*) FROM mk_cupones")->fetchColumn() === 0) {
        seedCoupons($pdo, $initialCoupons);
    }
}

function seedProducts(PDO $pdo, array $products): void {
    $stmt = $pdo->prepare("
        INSERT INTO mk_productos
        (sku, nombre, titulo, categoria_key, categoria_label, etiqueta, oferta, imagen_url, especificaciones, cpu, ram, almacenamiento, gpu, pantalla, precio, stock)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            nombre=VALUES(nombre), titulo=VALUES(titulo), categoria_key=VALUES(categoria_key),
            categoria_label=VALUES(categoria_label), etiqueta=VALUES(etiqueta), oferta=VALUES(oferta),
            imagen_url=VALUES(imagen_url), especificaciones=VALUES(especificaciones),
            cpu=VALUES(cpu), ram=VALUES(ram), almacenamiento=VALUES(almacenamiento),
            gpu=VALUES(gpu), pantalla=VALUES(pantalla), precio=VALUES(precio), stock=VALUES(stock)
    ");
    foreach ($products as $p) {
        $stmt->execute([
            $p['sku'], $p['name'], $p['title'], $p['catKey'], $p['catLabel'],
            $p['badge'], $p['offer'], $p['img'], $p['specs'],
            $p['cpu'], $p['ram'], $p['storage'], $p['gpu'], $p['screen'],
            $p['price'], $p['stock'],
        ]);
    }
}

function seedCoupons(PDO $pdo, array $coupons): void {
    $stmt = $pdo->prepare("
        INSERT INTO mk_cupones (codigo, tipo, valor, descripcion, activo)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            tipo=VALUES(tipo), valor=VALUES(valor), descripcion=VALUES(descripcion), activo=VALUES(activo)
    ");
    foreach ($coupons as $c) {
        $stmt->execute([$c['code'], $c['type'], $c['value'], $c['label'], (int)$c['active']]);
    }
}

function fetchProducts(PDO $pdo): array {
    $rows = $pdo->query("SELECT * FROM mk_productos ORDER BY FIELD(categoria_key,'laptop','workstation','server','monitor','periferico','otros'), sku")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'sku'      => $r['sku'],
            'name'     => $r['nombre'],
            'title'    => $r['titulo'],
            'catKey'   => $r['categoria_key'],
            'catLabel' => $r['categoria_label'],
            'badge'    => $r['etiqueta'],
            'offer'    => $r['oferta'],
            'img'      => $r['imagen_url'],
            'specs'    => $r['especificaciones'],
            'cpu'      => $r['cpu'],
            'ram'      => $r['ram'],
            'storage'  => $r['almacenamiento'],
            'gpu'      => $r['gpu'],
            'screen'   => $r['pantalla'],
            'price'    => (float)$r['precio'],
            'stock'    => (int)$r['stock'],
        ];
    }
    return $out;
}

function fetchStockMap(PDO $pdo): array {
    $rows = $pdo->query("SELECT sku, stock FROM mk_productos")->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        $map[$r['sku']] = (int)$r['stock'];
    }
    return $map;
}

function fetchCoupons(PDO $pdo): array {
    $rows = $pdo->query("SELECT * FROM mk_cupones ORDER BY codigo")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'code'   => $r['codigo'],
            'type'   => $r['tipo'],
            'value'  => (float)$r['valor'],
            'label'  => $r['descripcion'],
            'active' => ((int)$r['activo']) === 1,
        ];
    }
    return $out;
}

function fetchOrders(PDO $pdo): array {
    $orders = $pdo->query("SELECT * FROM mk_pedidos ORDER BY id DESC")->fetchAll();
    if (!$orders) return [];
    $itemsAll = $pdo->query("SELECT * FROM mk_pedido_detalle ORDER BY id ASC")->fetchAll();
    $byOrder = [];
    foreach ($itemsAll as $it) {
        $byOrder[$it['pedido_id']][] = [
            'sku'   => $it['sku'],
            'name'  => $it['producto_nombre'],
            'price' => (float)$it['precio_unitario'],
            'qty'   => (int)$it['cantidad'],
        ];
    }
    $out = [];
    foreach ($orders as $o) {
        $out[] = [
            'orderNum'     => $o['numero_orden'],
            'invoiceType'  => $o['tipo_comprobante'],
            'invoiceNum'   => $o['serie_sunat'],
            'docType'      => $o['tipo_doc'],
            'docNum'       => $o['num_doc'],
            'customerName' => $o['cliente'],
            'phone'        => $o['celular'],
            'deliveryType' => $o['tipo_entrega'],
            'address'      => $o['direccion'],
            'payMethod'    => $o['metodo_pago'],
            'payRef'       => $o['ref_pago'],
            'installments' => $o['cuotas'],
            'couponCode'   => $o['cupon'],
            'discount'     => (float)$o['descuento'],
            'subtotal'     => (float)$o['subtotal'],
            'igv'          => (float)$o['igv'],
            'total'        => (float)$o['total'],
            'status'       => (int)$o['estado'],
            'statusText'   => $o['estado_texto'],
            'createdAt'    => $o['fecha_creacion'],
            'items'        => $byOrder[$o['id']] ?? [],
        ];
    }
    return $out;
}

function statePayload(PDO $pdo, array $extra = []): array {
    return array_merge([
        'ok'       => true,
        'storage'  => 'mysql',
        'products' => fetchProducts($pdo),
        'coupons'  => fetchCoupons($pdo),
        'stock'    => fetchStockMap($pdo),
        'orders'   => fetchOrders($pdo),
    ], $extra);
}

initSchema($pdo, $initialProducts, $initialCoupons);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $action = $body['action'] ?? $action;

    // =================== PRODUCTOS (ADMIN) ===================
    if ($action === 'save_product') {
        $p = $body['product'] ?? [];
        $sku = strtoupper(preg_replace('/[^A-Za-z0-9\-_]/', '', trim((string)($p['sku'] ?? ''))));
        if ($sku === '') {
            $sku = 'MK-' . rand(60000, 98999);
        }
        $title = trim((string)($p['title'] ?? $p['name'] ?? ''));
        $name  = trim((string)($p['name'] ?? $title));
        if ($title === '') {
            echo json_encode(['ok' => false, 'error' => 'El nombre/título del producto es obligatorio.']);
            exit;
        }
        $catKey = strtolower(trim((string)($p['catKey'] ?? 'laptop')));
        if (!in_array($catKey, ['laptop', 'workstation', 'server', 'monitor', 'periferico', 'otros'], true)) {
            $catKey = 'otros';
        }
        $price = round((float)($p['price'] ?? 0), 2);
        if ($price <= 0) {
            echo json_encode(['ok' => false, 'error' => 'El precio debe ser mayor a S/ 0.']);
            exit;
        }
        $stock    = max(0, (int)($p['stock'] ?? 0));
        $img      = trim((string)($p['img'] ?? '')) ?: $defaultCategoryImages[$catKey];
        $badge    = trim((string)($p['badge'] ?? '')) ?: 'Garantía Oficial';
        $offer    = trim((string)($p['offer'] ?? ''));
        $catLabel = trim((string)($p['catLabel'] ?? '')) ?: $defaultCategoryLabels[$catKey];
        $cpu      = trim((string)($p['cpu'] ?? 'Procesador de Alto Rendimiento'));
        $ram      = trim((string)($p['ram'] ?? '16GB DDR5'));
        $storage  = trim((string)($p['storage'] ?? '1TB SSD NVMe'));
        $gpu      = trim((string)($p['gpu'] ?? 'Gráficos Dedicados'));
        $screen   = trim((string)($p['screen'] ?? 'Pantalla Profesional'));
        $specs    = trim((string)($p['specs'] ?? ''));
        if ($specs === '') {
            $specs = "RAM: {$ram} | SSD: {$storage}\nVideo: {$gpu} | {$screen}";
        }

        $origSku = strtoupper(trim((string)($body['originalSku'] ?? '')));
        if ($origSku !== '' && $origSku !== $sku) {
            $pdo->prepare("DELETE FROM mk_productos WHERE sku = ?")->execute([$origSku]);
        }

        seedProducts($pdo, [[
            'sku' => $sku, 'name' => $name, 'title' => $title,
            'catKey' => $catKey, 'catLabel' => $catLabel, 'badge' => $badge,
            'offer' => $offer, 'img' => $img, 'specs' => $specs,
            'cpu' => $cpu, 'ram' => $ram, 'storage' => $storage,
            'gpu' => $gpu, 'screen' => $screen, 'price' => $price, 'stock' => $stock,
        ]]);
        echo json_encode(statePayload($pdo, ['savedSku' => $sku]), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'delete_product') {
        $sku = strtoupper(trim((string)($body['sku'] ?? '')));
        $stmt = $pdo->prepare("DELETE FROM mk_productos WHERE sku = ?");
        $stmt->execute([$sku]);
        if ($stmt->rowCount() === 0) {
            echo json_encode(['ok' => false, 'error' => 'Producto no encontrado.']);
            exit;
        }
        echo json_encode(statePayload($pdo, ['deletedSku' => $sku]), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'reset_catalog') {
        $pdo->exec("DELETE FROM mk_productos");
        seedProducts($pdo, $initialProducts);
        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }

    // =================== CUPONES (ADMIN) ===================
    if ($action === 'save_coupon') {
        $c = $body['coupon'] ?? [];
        $code = strtoupper(preg_replace('/[^A-Za-z0-9_\-]/', '', trim((string)($c['code'] ?? ''))));
        if ($code === '') {
            echo json_encode(['ok' => false, 'error' => 'El código del cupón es obligatorio.']);
            exit;
        }
        $type = ($c['type'] ?? 'percent') === 'fixed' ? 'fixed' : 'percent';
        $value = round((float)($c['value'] ?? 0), 2);
        if ($type === 'percent' && ($value <= 0 || $value > 95)) {
            echo json_encode(['ok' => false, 'error' => 'El porcentaje debe estar entre 1% y 95%.']);
            exit;
        }
        if ($type === 'fixed' && $value <= 0) {
            echo json_encode(['ok' => false, 'error' => 'El monto fijo debe ser mayor a S/ 0.']);
            exit;
        }
        $label = trim((string)($c['label'] ?? ''));
        if ($label === '') {
            $label = ($type === 'percent') ? ($value . '% Dcto. Promocional') : ('S/ ' . number_format($value, 2) . ' Dcto.');
        }
        $active = isset($c['active']) ? ((bool)$c['active'] ? 1 : 0) : 1;

        $origCode = strtoupper(trim((string)($body['originalCode'] ?? '')));
        if ($origCode !== '' && $origCode !== $code) {
            $pdo->prepare("DELETE FROM mk_cupones WHERE codigo = ?")->execute([$origCode]);
        }
        seedCoupons($pdo, [['code' => $code, 'type' => $type, 'value' => $value, 'label' => $label, 'active' => $active]]);
        echo json_encode(statePayload($pdo, ['savedCode' => $code]), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'toggle_coupon') {
        $code = strtoupper(trim((string)($body['code'] ?? '')));
        $stmt = $pdo->prepare("UPDATE mk_cupones SET activo = IF(activo = 1, 0, 1) WHERE codigo = ?");
        $stmt->execute([$code]);
        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'delete_coupon') {
        $code = strtoupper(trim((string)($body['code'] ?? '')));
        $pdo->prepare("DELETE FROM mk_cupones WHERE codigo = ?")->execute([$code]);
        echo json_encode(statePayload($pdo, ['deletedCode' => $code]), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'reset_coupons') {
        $pdo->exec("DELETE FROM mk_cupones");
        seedCoupons($pdo, $initialCoupons);
        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }

    // =================== PEDIDOS (TRANSACCIÓN ACID EN MYSQL) ===================
    if ($action === 'create_order') {
        $order = $body['order'] ?? [];
        $items = $order['items'] ?? [];
        if (empty($items)) {
            echo json_encode(['ok' => false, 'error' => 'El carrito está vacío.']);
            exit;
        }

        try {
            $pdo->beginTransaction();

            // 1. Verificar y bloquear stock con FOR UPDATE (evita ventas concurrentes sin stock)
            $selStock = $pdo->prepare("SELECT stock FROM mk_productos WHERE sku = ? FOR UPDATE");
            foreach ($items as $it) {
                $sku = $it['sku'] ?? '';
                $qty = max(1, (int)($it['qty'] ?? 1));
                $selStock->execute([$sku]);
                $avail = $selStock->fetchColumn();
                if ($avail === false || (int)$avail < $qty) {
                    $pdo->rollBack();
                    $avNum = $avail === false ? 0 : (int)$avail;
                    echo json_encode(['ok' => false, 'error' => "Stock insuficiente para {$it['name']} (disponible: {$avNum})."]);
                    exit;
                }
            }

            // 2. Descontar stock en mk_productos
            $updStock = $pdo->prepare("UPDATE mk_productos SET stock = GREATEST(0, stock - ?) WHERE sku = ?");
            foreach ($items as $it) {
                $updStock->execute([max(1, (int)($it['qty'] ?? 1)), $it['sku'] ?? '']);
            }

            // 3. Generar correlativo SUNAT seguro
            $docType = ($order['docType'] ?? 'DNI') === 'RUC' ? 'RUC' : 'DNI';
            $corrKey = ($docType === 'RUC') ? 'factura' : 'boleta';
            $selCorr = $pdo->prepare("SELECT siguiente FROM mk_correlativos WHERE clave = ? FOR UPDATE");
            $selCorr->execute([$corrKey]);
            $seq = (int)$selCorr->fetchColumn();
            if ($seq < 1) $seq = 1;
            $pdo->prepare("UPDATE mk_correlativos SET siguiente = ? WHERE clave = ?")->execute([$seq + 1, $corrKey]);

            $invoiceNum  = (($docType === 'RUC') ? 'F001-' : 'B001-') . str_pad((string)$seq, 7, '0', STR_PAD_LEFT);
            $invoiceType = ($docType === 'RUC') ? 'FACTURA ELECTRÓNICA' : 'BOLETA DE VENTA ELECTRÓNICA';

            date_default_timezone_set('America/Lima');
            $orderNum = $order['orderNum'] ?? ('MK-2026-' . rand(1000, 9999));
            $createdAt = date('d/m/Y H:i');

            // 4. Insertar cabecera en mk_pedidos
            $insOrder = $pdo->prepare("
                INSERT INTO mk_pedidos
                (numero_orden, tipo_comprobante, serie_sunat, tipo_doc, num_doc, cliente, celular, tipo_entrega, direccion,
                 metodo_pago, ref_pago, cuotas, cupon, descuento, subtotal, igv, total, estado, estado_texto, fecha_creacion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)
            ");
            $insOrder->execute([
                $orderNum, $invoiceType, $invoiceNum, $docType,
                trim((string)($order['docNum'] ?? '')),
                trim((string)($order['customerName'] ?? '')),
                trim((string)($order['phone'] ?? '')),
                trim((string)($order['deliveryType'] ?? 'Recojo en Tienda')),
                trim((string)($order['address'] ?? '')),
                trim((string)($order['payMethod'] ?? '')),
                trim((string)($order['payRef'] ?? '')),
                trim((string)($order['installments'] ?? 'Pago Directo')),
                trim((string)($order['couponCode'] ?? '')),
                round((float)($order['discount'] ?? 0), 2),
                round((float)($order['subtotal'] ?? 0), 2),
                round((float)($order['igv'] ?? 0), 2),
                round((float)($order['total'] ?? 0), 2),
                $statusLabels[1],
                $createdAt,
            ]);
            $pedidoId = (int)$pdo->lastInsertId();

            // 5. Insertar detalle en mk_pedido_detalle (FK pedido_id)
            $insDet = $pdo->prepare("
                INSERT INTO mk_pedido_detalle (pedido_id, sku, producto_nombre, precio_unitario, cantidad)
                VALUES (?, ?, ?, ?, ?)
            ");
            foreach ($items as $it) {
                $insDet->execute([
                    $pedidoId,
                    $it['sku'] ?? '',
                    $it['name'] ?? '',
                    round((float)($it['price'] ?? 0), 2),
                    max(1, (int)($it['qty'] ?? 1)),
                ]);
            }

            $pdo->commit();

            $newOrder = [
                'orderNum'     => $orderNum,
                'invoiceType'  => $invoiceType,
                'invoiceNum'   => $invoiceNum,
                'docType'      => $docType,
                'docNum'       => trim((string)($order['docNum'] ?? '')),
                'customerName' => trim((string)($order['customerName'] ?? '')),
                'phone'        => trim((string)($order['phone'] ?? '')),
                'deliveryType' => trim((string)($order['deliveryType'] ?? 'Recojo en Tienda')),
                'address'      => trim((string)($order['address'] ?? '')),
                'payMethod'    => trim((string)($order['payMethod'] ?? '')),
                'payRef'       => trim((string)($order['payRef'] ?? '')),
                'installments' => trim((string)($order['installments'] ?? 'Pago Directo')),
                'couponCode'   => trim((string)($order['couponCode'] ?? '')),
                'discount'     => round((float)($order['discount'] ?? 0), 2),
                'subtotal'     => round((float)($order['subtotal'] ?? 0), 2),
                'igv'          => round((float)($order['igv'] ?? 0), 2),
                'total'        => round((float)($order['total'] ?? 0), 2),
                'status'       => 1,
                'statusText'   => $statusLabels[1],
                'createdAt'    => $createdAt,
                'items'        => $items,
            ];
            echo json_encode(statePayload($pdo, ['order' => $newOrder]), JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            echo json_encode(['ok' => false, 'error' => 'Error al registrar pedido en MySQL: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    if ($action === 'update_status') {
        $orderNum = trim((string)($body['orderNum'] ?? ''));
        $newStatus = max(1, min(5, (int)($body['status'] ?? 1)));
        $stmt = $pdo->prepare("SELECT id, estado FROM mk_pedidos WHERE numero_orden = ?");
        $stmt->execute([$orderNum]);
        $ord = $stmt->fetch();
        if (!$ord) {
            echo json_encode(statePayload($pdo, ['ok' => false]), JSON_UNESCAPED_UNICODE);
            exit;
        }
        $prevStatus = (int)$ord['estado'];
        $detStmt = $pdo->prepare("SELECT sku, cantidad FROM mk_pedido_detalle WHERE pedido_id = ?");
        $detStmt->execute([$ord['id']]);
        $items = $detStmt->fetchAll();

        $pdo->beginTransaction();
        if ($prevStatus !== 5 && $newStatus === 5) {
            $upd = $pdo->prepare("UPDATE mk_productos SET stock = stock + ? WHERE sku = ?");
            foreach ($items as $it) $upd->execute([(int)$it['cantidad'], $it['sku']]);
        } elseif ($prevStatus === 5 && $newStatus !== 5) {
            $upd = $pdo->prepare("UPDATE mk_productos SET stock = GREATEST(0, stock - ?) WHERE sku = ?");
            foreach ($items as $it) $upd->execute([(int)$it['cantidad'], $it['sku']]);
        }
        $pdo->prepare("UPDATE mk_pedidos SET estado = ?, estado_texto = ? WHERE id = ?")
            ->execute([$newStatus, $statusLabels[$newStatus] ?? $statusLabels[1], $ord['id']]);
        $pdo->commit();

        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'delete_order') {
        $orderNum = trim((string)($body['orderNum'] ?? ''));
        $stmt = $pdo->prepare("SELECT id, estado FROM mk_pedidos WHERE numero_orden = ?");
        $stmt->execute([$orderNum]);
        $ord = $stmt->fetch();
        if ($ord) {
            $pdo->beginTransaction();
            if ((int)$ord['estado'] !== 5) {
                $detStmt = $pdo->prepare("SELECT sku, cantidad FROM mk_pedido_detalle WHERE pedido_id = ?");
                $detStmt->execute([$ord['id']]);
                $upd = $pdo->prepare("UPDATE mk_productos SET stock = stock + ? WHERE sku = ?");
                foreach ($detStmt->fetchAll() as $it) $upd->execute([(int)$it['cantidad'], $it['sku']]);
            }
            // ON DELETE CASCADE borra automáticamente mk_pedido_detalle
            $pdo->prepare("DELETE FROM mk_pedidos WHERE id = ?")->execute([$ord['id']]);
            $pdo->commit();
        }
        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'clear_orders') {
        $pdo->exec("DELETE FROM mk_pedidos");
        $pdo->exec("UPDATE mk_correlativos SET siguiente = 1");
        foreach ($initialProducts as $sku => $p) {
            $pdo->prepare("UPDATE mk_productos SET stock = ? WHERE sku = ?")->execute([$p['stock'], $sku]);
        }
        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'reset_stock') {
        foreach ($initialProducts as $sku => $p) {
            $pdo->prepare("UPDATE mk_productos SET stock = ? WHERE sku = ?")->execute([$p['stock'], $sku]);
        }
        echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
        exit;
    }
}

if ($action === 'track') {
    $q = strtoupper(trim((string)($_GET['q'] ?? '')));
    $matches = [];
    if ($q !== '') {
        foreach (fetchOrders($pdo) as $ord) {
            if (
                stripos($ord['orderNum'], $q) !== false ||
                stripos($ord['invoiceNum'], $q) !== false ||
                $ord['docNum'] === $q
            ) {
                $matches[] = $ord;
            }
        }
    }
    echo json_encode(['ok' => true, 'query' => $q, 'matches' => $matches], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(statePayload($pdo), JSON_UNESCAPED_UNICODE);
