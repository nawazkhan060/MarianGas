<?php
require_once __DIR__ . '/_layout.php';
require_admin();

try {
    $counts = [];
    foreach (admin_entities() as $key => $ent) {
        $counts[$key] = (int) db()->query('SELECT COUNT(*) FROM ' . $ent['table'])->fetchColumn();
    }
    $hiddenProducts = (int) db()->query('SELECT COUNT(*) FROM products WHERE active = 0')->fetchColumn();
    $noDesc = (int) db()->query("SELECT COUNT(*) FROM products WHERE description = ''")->fetchColumn();
} catch (Throwable $err) {
    admin_fatal($err);
}

admin_header('Dashboard', 'dashboard');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Dashboard</h1>
    <p class="text-muted mb-0">Everything you change here shows on the website straight away.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="edit.php?e=products" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Add product</a>
    <a href="edit.php?e=installations" class="btn btn-outline-danger"><i class="bi bi-plus-lg"></i> Add installation</a>
  </div>
</div>

<div class="row g-3">
  <?php foreach (admin_entities() as $key => $ent): ?>
    <div class="col-6 col-md-4 col-xl-3">
      <a href="list.php?e=<?= e($key) ?>" class="card stat-card h-100 text-decoration-none border-0 shadow-sm">
        <div class="card-body">
          <div class="stat-icon"><i class="bi <?= e($ent['icon']) ?>"></i></div>
          <div class="fs-3 fw-bold text-dark"><?= $counts[$key] ?></div>
          <div class="text-muted small"><?= e($ent['label']) ?></div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<?php if ($hiddenProducts || $noDesc): ?>
  <div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
      <h2 class="h6 fw-bold">Needs attention</h2>
      <ul class="mb-0 small">
        <?php if ($noDesc): ?><li><a href="list.php?e=products&amp;nodesc=1"><?= $noDesc ?> products have no description yet</a></li><?php endif; ?>
        <?php if ($hiddenProducts): ?><li><?= $hiddenProducts ?> products are hidden from the website</li><?php endif; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>
<?php
admin_footer();
