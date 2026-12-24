<?php
/**
 * Builds the site catalog (same shape as the old assets/js/data.js) from the database
 * and prints it for the front-end scripts as window.MARIAN_DATA.
 * If the database is unreachable, falls back to database/seed.json so the site stays up.
 */
require_once __DIR__ . '/bootstrap.php';

function build_catalog(): array
{
    $pdo = db();

    $company = [];
    foreach ($pdo->query('SELECT k, v FROM settings') as $row) {
        if (strpos($row['k'], 'company.') === 0) {
            $company[substr($row['k'], 8)] = json_decode($row['v'], true);
        }
    }

    $heroSlides = $pdo->query('SELECT image, badge, title, subtitle FROM hero_slides WHERE active = 1 ORDER BY sort_order, id')->fetchAll();
    $supplyRange = $pdo->query('SELECT name, category FROM supply_range ORDER BY sort_order, id')->fetchAll();
    $productCategories = $pdo->query('SELECT name FROM product_categories ORDER BY sort_order, id')->fetchAll(PDO::FETCH_COLUMN);

    $products = [];
    $sql = 'SELECT p.name, c.name AS category, p.image, p.tag, p.description, p.featured
            FROM products p JOIN product_categories c ON c.id = p.category_id
            WHERE p.active = 1 ORDER BY p.sort_order, p.id';
    foreach ($pdo->query($sql) as $r) {
        $item = ['name' => $r['name'], 'category' => $r['category'], 'image' => $r['image']];
        if ($r['tag'] !== '') {
            $item['tag'] = $r['tag'];
        }
        if ($r['description'] !== '') {
            $item['desc'] = $r['description'];
        }
        if ((int) $r['featured'] === 1) {
            $item['featured'] = true;
        }
        $products[] = $item;
    }

    $installationSectors = [];
    foreach ($pdo->query('SELECT title, description, icon FROM installation_sectors ORDER BY sort_order, id') as $r) {
        $installationSectors[] = ['title' => $r['title'], 'desc' => $r['description'], 'icon' => $r['icon']];
    }

    $installations = $pdo->query('SELECT title, sector, location, image, description FROM installations WHERE active = 1 ORDER BY sort_order, id')->fetchAll();

    $videoGroups = [];
    $groups = $pdo->query('SELECT id, slug, heading, icon, description FROM video_groups ORDER BY sort_order, id')->fetchAll();
    $videoStmt = $pdo->prepare('SELECT title, src, tag, description, portrait FROM videos WHERE group_id = ? AND active = 1 ORDER BY sort_order, id');
    foreach ($groups as $g) {
        $videoStmt->execute([$g['id']]);
        $videos = [];
        foreach ($videoStmt->fetchAll() as $v) {
            $video = ['title' => $v['title'], 'src' => $v['src'], 'tag' => $v['tag']];
            if ($v['description'] !== '') {
                $video['desc'] = $v['description'];
            }
            if ((int) $v['portrait'] === 1) {
                $video['portrait'] = true;
            }
            $videos[] = $video;
        }
        if ($videos) {
            $videoGroups[] = ['id' => $g['slug'], 'heading' => $g['heading'], 'icon' => $g['icon'], 'description' => $g['description'], 'videos' => $videos];
        }
    }

    return compact('company', 'heroSlides', 'supplyRange', 'productCategories', 'products', 'installationSectors', 'installations', 'videoGroups');
}

function load_catalog(): array
{
    try {
        return build_catalog();
    } catch (Throwable $err) {
        error_log('Catalog DB error, using seed.json: ' . $err->getMessage());
        return json_decode((string) file_get_contents(APP_ROOT . '/database/seed.json'), true) ?: [];
    }
}

/** Print <script>window.MARIAN_DATA = {...}</script> — safe against </script> injection. */
function catalog_script(): void
{
    $json = json_encode(load_catalog(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    echo '<script>window.MARIAN_DATA = ' . $json . ';</script>';
}
