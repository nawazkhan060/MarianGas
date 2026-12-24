<?php
/**
 * One-time installer: creates the tables and imports the current catalog from database/seed.json.
 * Run once by visiting /install.php?key=YOUR_INSTALL_KEY (from config.php).
 * It refuses to run again after the catalog has been imported, so existing data is never overwritten.
 */
require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (!config_loaded()) {
    exit("config.php is missing. Copy config.sample.php to config.php and fill in your database details first.\n");
}
$key = (string) ($_GET['key'] ?? ($argv[1] ?? ''));
$expected = (string) config('install_key', '');
if ($expected === '' || $expected === 'change-this-to-a-long-random-string' || !hash_equals($expected, $key)) {
    http_response_code(403);
    exit("Forbidden. Set a real install_key in config.php and open install.php?key=THAT_KEY\n");
}

$pdo = db();
$schema = preg_replace('/^\s*--.*$/m', '', (string) file_get_contents(__DIR__ . '/database/schema.sql'));
foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) {
    $pdo->exec($statement);
}
echo "Tables ready.\n";

$installed = $pdo->query("SELECT v FROM settings WHERE k = 'installed_at'")->fetchColumn();
if ($installed !== false) {
    exit("Catalog was already imported on " . json_decode($installed) . ". Nothing changed.\n");
}

$data = json_decode((string) file_get_contents(__DIR__ . '/database/seed.json'), true);
if (!is_array($data)) {
    exit("database/seed.json could not be read.\n");
}

$pdo->beginTransaction();
try {
    $setting = $pdo->prepare('REPLACE INTO settings (k, v) VALUES (?, ?)');
    foreach ($data['company'] as $k => $v) {
        $setting->execute(['company.' . $k, json_encode($v, JSON_UNESCAPED_UNICODE)]);
    }

    $stmt = $pdo->prepare('INSERT INTO hero_slides (image, badge, title, subtitle, sort_order) VALUES (?, ?, ?, ?, ?)');
    foreach ($data['heroSlides'] as $i => $s) {
        $stmt->execute([$s['image'], $s['badge'] ?? '', $s['title'], $s['subtitle'] ?? '', ($i + 1) * 10]);
    }

    $stmt = $pdo->prepare('INSERT INTO supply_range (name, category, sort_order) VALUES (?, ?, ?)');
    foreach ($data['supplyRange'] as $i => $s) {
        $stmt->execute([$s['name'], $s['category'] ?? '', ($i + 1) * 10]);
    }

    $catIds = [];
    $stmt = $pdo->prepare('INSERT INTO product_categories (name, sort_order) VALUES (?, ?)');
    foreach ($data['productCategories'] as $i => $name) {
        $stmt->execute([$name, ($i + 1) * 10]);
        $catIds[$name] = (int) $pdo->lastInsertId();
    }

    $stmt = $pdo->prepare('INSERT INTO products (category_id, name, image, tag, description, featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)');
    foreach ($data['products'] as $i => $p) {
        if (!isset($catIds[$p['category']])) {
            $pdo->prepare('INSERT INTO product_categories (name, sort_order) VALUES (?, 999)')->execute([$p['category']]);
            $catIds[$p['category']] = (int) $pdo->lastInsertId();
        }
        $stmt->execute([$catIds[$p['category']], $p['name'], $p['image'], $p['tag'] ?? '', $p['desc'] ?? '', empty($p['featured']) ? 0 : 1, ($i + 1) * 10]);
    }

    $stmt = $pdo->prepare('INSERT INTO installation_sectors (title, description, icon, sort_order) VALUES (?, ?, ?, ?)');
    foreach ($data['installationSectors'] as $i => $s) {
        $stmt->execute([$s['title'], $s['desc'] ?? '', $s['icon'] ?? 'bi-gear', ($i + 1) * 10]);
    }

    $stmt = $pdo->prepare('INSERT INTO installations (title, sector, location, image, description, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($data['installations'] as $i => $s) {
        $stmt->execute([$s['title'], $s['sector'], $s['location'] ?? '', $s['image'], $s['description'] ?? '', ($i + 1) * 10]);
    }

    $g = $pdo->prepare('INSERT INTO video_groups (slug, heading, icon, description, sort_order) VALUES (?, ?, ?, ?, ?)');
    $v = $pdo->prepare('INSERT INTO videos (group_id, title, src, tag, description, portrait, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)');
    foreach ($data['videoGroups'] as $i => $group) {
        $g->execute([$group['id'], $group['heading'], $group['icon'] ?? 'bi-camera-video', $group['description'] ?? '', ($i + 1) * 10]);
        $gid = (int) $pdo->lastInsertId();
        foreach ($group['videos'] as $j => $video) {
            $v->execute([$gid, $video['title'], $video['src'], $video['tag'] ?? '', $video['desc'] ?? '', empty($video['portrait']) ? 0 : 1, ($j + 1) * 10]);
        }
    }

    $setting->execute(['installed_at', json_encode(date('Y-m-d H:i:s'))]);
    $pdo->commit();
} catch (Throwable $err) {
    $pdo->rollBack();
    http_response_code(500);
    exit('Import failed: ' . $err->getMessage() . "\n");
}

printf("Imported %d products, %d installations, %d video groups.\nDone. You can now log in at /admin/\n",
    count($data['products']), count($data['installations']), count($data['videoGroups']));
