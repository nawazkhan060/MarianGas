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

admin_header($ent['label'], $key);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 fw-bold mb-0"><?= e($ent['label']) ?> <span class="badge bg-secondary-subtle text-secondary fs-6 align-middle"><?= count($rows) ?></span></h1>
  <a href="edit.php?e=<?= e($key) ?>" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Add <?= e(strtolower($ent['singular'])) ?></a>
</div>

<form class="row g-2 mb-3" method="get">
  <input type="hidden" name="e" value="<?= e($key) ?>">
  <div class="col-md">
    <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Search <?= e(strtolower($ent['label'])) ?>…">
  </div>
  <?php if ($filterCol): ?>
    <div class="col-md-4">
      <select class="form-select" name="f" onchange="this.form.submit()">
        <option value="0">All <?= e(strtolower($fields[$filterCol]['label'])) ?>s</option>
        <?php foreach ($lookups[$filterCol] as $id => $label): ?>
          <option value="<?= (int) $id ?>" <?= $filterVal === (int) $id ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>
  <div class="col-auto"><button class="btn btn-outline-secondary"><i class="bi bi-search"></i> Search</button></div>
  <?php if ($q !== '' || $filterVal || !empty($_GET['nodesc'])): ?>
    <div class="col-auto"><a class="btn btn-link" href="list.php?e=<?= e($key) ?>">Clear</a></div>
  <?php endif; ?>
</form>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 admin-table">
      <thead class="table-light">
        <tr>
          <?php foreach ($ent['list'] as $col): ?>
            <th><?= $col === 'image' ? 'Photo' : e($fields[$col]['label'] ?? ucfirst($col)) ?></th>
          <?php endforeach; ?>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="<?= count($ent['list']) + 1 ?>" class="text-center text-muted py-5">Nothing found.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
          <tr>
            <?php foreach ($ent['list'] as $col): $type = $fields[$col]['type'] ?? 'text'; $val = $row[$col]; ?>
              <td>
                <?php if ($type === 'image'): ?>
                  <img src="../<?= e(media_url((string) $val)) ?>" alt="" class="admin-thumb" loading="lazy">
                <?php elseif ($type === 'checkbox'): ?>
                  <?= (int) $val ? '<span class="badge bg-success-subtle text-success">Yes</span>' : '<span class="badge bg-secondary-subtle text-secondary">No</span>' ?>
                <?php elseif ($type === 'select'): ?>
                  <?= e($lookups[$col][$val] ?? '—') ?>
                <?php else: ?>
                  <a href="edit.php?e=<?= e($key) ?>&amp;id=<?= (int) $row['id'] ?>" class="fw-semibold text-dark text-decoration-none"><?= e($val) ?></a>
                  <?php if ($col === ($ent['list'][1] ?? '') && isset($row['description']) && $row['description'] !== ''): ?>
                    <div class="small text-muted text-truncate" style="max-width: 420px;"><?= e($row['description']) ?></div>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
            <td class="text-end text-nowrap">
              <a href="edit.php?e=<?= e($key) ?>&amp;id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
              <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this <?= e(strtolower($ent['singular'])) ?>? This cannot be undone.');">
                <?= csrf_field() ?>
                <input type="hidden" name="e" value="<?= e($key) ?>">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" aria-label="Delete"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
admin_footer();
