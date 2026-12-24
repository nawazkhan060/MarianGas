<?php
require_once __DIR__ . '/_layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
csrf_check();

$key = (string) ($_POST['e'] ?? '');
$ent = admin_entity($key);
$id = (int) ($_POST['id'] ?? 0);

try {
    db()->prepare("DELETE FROM {$ent['table']} WHERE id = ?")->execute([$id]);
    flash($ent['singular'] . ' deleted.');
} catch (PDOException $err) {
    // Foreign key: e.g. a category that still has products
    flash($err->getCode() === '23000'
        ? 'This ' . strtolower($ent['singular']) . ' is still in use. Move or delete the items inside it first.'
        : 'Could not delete: ' . $err->getMessage(), 'danger');
}
header('Location: list.php?e=' . urlencode($key));
