<?php
require_once __DIR__ . '/_layout.php';
require_admin();

$key = (string) ($_GET['e'] ?? '');
$ent = admin_entity($key);
$fields = $ent['fields'];

try {
    $pdo = db();

    // Lookup labels for select fields (e.g. category names)
    $lookups = [];
    foreach ($fields as $name => $f) {
        if ($f['type'] === 'select') {
            $s = $f['source'];
            $rows = $pdo->query("SELECT id, {$s['label']} AS label FROM {$s['table']} ORDER BY {$s['order']}")->fetchAll();
            $lookups[$name] = array_column($rows, 'label', 'id');
        }
    }

    $where = [];
    $params = [];
    $q = trim((string) ($_GET['q'] ?? ''));
    if ($q !== '') {
        $like = [];
        foreach ($ent['search'] as $col) {
            $like[] = "$col LIKE ?";
            $params[] = '%' . $q . '%';
        }
        $where[] = '(' . implode(' OR ', $like) . ')';
    }
    $filterCol = $ent['filter'] ?? null;
    $filterVal = $filterCol ? (int) ($_GET['f'] ?? 0) : 0;
    if ($filterCol && $filterVal > 0) {
        $where[] = "$filterCol = ?";
        $params[] = $filterVal;
    }
    if ($key === 'products' && !empty($_GET['nodesc'])) {
        $where[] = "description = ''";
    }
    $sql = "SELECT * FROM {$ent['table']}" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY {$ent['order']}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
} catch (Throwable $err) {
    admin_fatal($err);
}

$singular = strtolower($ent['singular']);
$titleCol = null;
foreach ($ent['list'] as $col) {
    if (($fields[$col]['type'] ?? 'text') === 'text') { $titleCol = $col; break; }
}
$shortLabels = ['image' => 'Photo', 'featured' => 'Featured', 'active' => 'Status', 'portrait' => 'Vertical',
                'category_id' => 'Category', 'group_id' => 'Section', 'sort_order' => 'Order', 'sector' => 'Sector'];
$isFiltered = $q !== '' || $filterVal || !empty($_GET['nodesc']);

admin_header($ent['label'], $key, ['Dashboard' => 'index.php', $ent['label'] => null]);
admin_page_head(
    $ent['label'],
    count($rows) . ' ' . (count($rows) === 1 ? $singular : strtolower($ent['label'])) . ($isFiltered ? ' found' : ' in total'),
    '<a href="edit.php?e=' . e($key) . '" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i> Add ' . e($singular) . '</a>'
);
?>
<div class="panel">
  <form class="toolbar" method="get">
    <input type="hidden" name="e" value="<?= e($key) ?>">
    <div class="search-box">
      <i class="bi bi-search"></i>
      <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Search <?= e(strtolower($ent['label'])) ?>…" aria-label="Search">
    </div>
    <?php if ($filterCol): ?>
      <select class="form-select" name="f" onchange="this.form.submit()" aria-label="Filter">
        <option value="0"><?= e($ent['filter_all'] ?? 'All') ?></option>
        <?php foreach ($lookups[$filterCol] as $id => $label): ?>
          <option value="<?= (int) $id ?>" <?= $filterVal === (int) $id ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    <?php endif; ?>
    <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Apply</button>
    <?php if ($isFiltered): ?>
      <a class="btn btn-link text-decoration-none" href="list.php?e=<?= e($key) ?>"><i class="bi bi-x-circle"></i> Clear</a>
    <?php endif; ?>
  </form>

  <?php if (!empty($_GET['nodesc'])): ?>
    <div class="px-3 pt-3"><span class="chip"><i class="bi bi-filter"></i> Showing products without a description</span></div>
  <?php endif; ?>

  <?php if (!$rows): ?>
    <div class="empty-state">
      <div class="empty-icon"><i class="bi <?= e($ent['icon']) ?>"></i></div>
      <h2 class="h5 fw-bold"><?= $isFiltered ? 'Nothing matches your search' : 'No ' . e(strtolower($ent['label'])) . ' yet' ?></h2>
      <p class="text-muted"><?= $isFiltered ? 'Try a different word or clear the filters.' : 'Add the first one to get started.' ?></p>
      <a href="edit.php?e=<?= e($key) ?>" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i> Add <?= e($singular) ?></a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table admin-table align-middle">
        <thead>
          <tr>
            <?php foreach ($ent['list'] as $col): ?>
              <th><?= e($shortLabels[$col] ?? ($fields[$col]['label'] ?? ucfirst($col))) ?></th>
            <?php endforeach; ?>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): $editUrl = 'edit.php?e=' . e($key) . '&amp;id=' . (int) $row['id']; ?>
            <tr>
              <?php foreach ($ent['list'] as $col): $type = $fields[$col]['type'] ?? 'text'; $val = $row[$col]; ?>
                <?php if ($type === 'image'): ?>
                  <td class="cell-thumb" style="width:76px"><a href="<?= $editUrl ?>"><img src="../<?= e(media_url((string) $val)) ?>" alt="" class="admin-thumb" loading="lazy"></a></td>
                <?php elseif ($type === 'checkbox'): ?>
                  <td class="cell-meta"><?= (int) $val
                      ? '<span class="pill pill-on">' . ($col === 'active' ? 'Visible' : 'Yes') . '</span>'
                      : '<span class="pill pill-off">' . ($col === 'active' ? 'Hidden' : 'No') . '</span>' ?></td>
                <?php elseif ($type === 'select'): ?>
                  <td class="cell-meta"><span class="pill pill-tag"><?= e($lookups[$col][$val] ?? '—') ?></span></td>
                <?php elseif ($col === $titleCol): ?>
                  <td>
                    <a href="<?= $editUrl ?>" class="row-title"><?= e($val) ?></a>
                    <?php if (array_key_exists('description', $row)): ?>
                      <?php if ($row['description'] !== ''): ?>
                        <div class="row-desc"><?= e($row['description']) ?></div>
                      <?php elseif ($key === 'products' || $key === 'installations'): ?>
                        <div class="row-desc missing">No description yet</div>
                      <?php endif; ?>
                    <?php endif; ?>
                  </td>
                <?php else: ?>
                  <td class="cell-meta text-muted small"><?= e($val) ?></td>
                <?php endif; ?>
              <?php endforeach; ?>
              <td class="cell-actions text-end text-nowrap">
                <a href="<?= $editUrl ?>" class="btn btn-icon" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this <?= e($singular) ?>? This cannot be undone.');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="e" value="<?= e($key) ?>">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button class="btn btn-icon danger" title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php
admin_footer();
