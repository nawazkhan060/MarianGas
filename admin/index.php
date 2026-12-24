<?php
require_once __DIR__ . '/_layout.php';
require_admin();

try {
    $pdo = db();
    $counts = admin_counts();
    $totalProducts = $counts['products'] ?? 0;
    $withDesc = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE description <> ''")->fetchColumn();
    $hidden = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE active = 0')->fetchColumn();
    $featured = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE featured = 1 AND active = 1')->fetchColumn();
    $recent = $pdo->query('SELECT p.id, p.name, p.image, p.updated_at, c.name AS category
                           FROM products p JOIN product_categories c ON c.id = p.category_id
                           ORDER BY p.updated_at DESC, p.id DESC LIMIT 6')->fetchAll();
    $recentInst = $pdo->query('SELECT id, title, image, updated_at FROM installations ORDER BY updated_at DESC, id DESC LIMIT 4')->fetchAll();
} catch (Throwable $err) {
    admin_fatal($err);
}

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$pct = $totalProducts ? (int) round($withDesc / $totalProducts * 100) : 0;
$tones = ['products' => 'tone-red', 'categories' => 'tone-orange', 'installations' => 'tone-blue', 'videos' => 'tone-violet',
          'video_groups' => 'tone-pink', 'hero' => 'tone-amber', 'sectors' => 'tone-green', 'supply' => 'tone-slate'];

function time_ago(string $ts): string
{
    $d = time() - strtotime($ts);
    if ($d < 60) return 'just now';
    if ($d < 3600) return floor($d / 60) . ' min ago';
    if ($d < 86400) return floor($d / 3600) . ' hr ago';
    if ($d < 86400 * 30) return floor($d / 86400) . ' days ago';
    return date('j M Y', strtotime($ts));
}

admin_header('Dashboard', 'dashboard');
?>
<div class="welcome-card mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative" style="z-index:1">
    <div>
      <div class="small fw-semibold text-white-50 mb-1"><?= e(date('l, j F Y')) ?></div>
      <h1><?= e($greeting) ?> 👋</h1>
      <p>Here's what's on your website right now. Changes you save go live instantly.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="edit.php?e=products" class="btn btn-light"><i class="bi bi-plus-lg me-1"></i> Add product</a>
      <a href="edit.php?e=installations" class="btn btn-outline-light"><i class="bi bi-plus-lg me-1"></i> Add installation</a>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <?php foreach (admin_entities() as $key => $ent): ?>
    <div class="col-6 col-md-4 col-xl-3">
      <a href="list.php?e=<?= e($key) ?>" class="panel stat-card">
        <span class="stat-icon <?= $tones[$key] ?? 'tone-slate' ?>"><i class="bi <?= e($ent['icon']) ?>"></i></span>
        <div class="stat-value"><?= (int) ($counts[$key] ?? 0) ?></div>
        <div class="stat-label"><?= e($ent['label']) ?></div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <div class="panel h-100">
      <div class="panel-head">
        <h2 class="panel-title"><i class="bi bi-clock-history"></i> Recently updated products</h2>
        <a href="list.php?e=products" class="small fw-semibold text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
      </div>
      <?php foreach ($recent as $r): ?>
        <a class="recent-item" href="edit.php?e=products&amp;id=<?= (int) $r['id'] ?>">
          <img src="../<?= e(media_url($r['image'])) ?>" alt="" loading="lazy">
          <div class="min-w-0 flex-grow-1">
            <div class="fw-bold text-truncate"><?= e($r['name']) ?></div>
            <div class="small text-muted"><?= e($r['category']) ?></div>
          </div>
          <span class="small text-muted text-nowrap"><?= e(time_ago($r['updated_at'])) ?></span>
          <i class="bi bi-chevron-right text-muted"></i>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="col-xl-4 d-flex flex-column gap-4">
    <div class="panel">
      <div class="panel-head"><h2 class="panel-title"><i class="bi bi-card-text"></i> Product descriptions</h2></div>
      <div class="panel-body">
        <div class="d-flex align-items-end justify-content-between mb-2">
          <div><span class="stat-value"><?= $pct ?>%</span> <span class="text-muted small">complete</span></div>
          <span class="small text-muted"><?= $withDesc ?> / <?= $totalProducts ?></span>
        </div>
        <div class="progress progress-thin mb-3"><div class="progress-bar" style="width: <?= $pct ?>%"></div></div>
        <?php if ($totalProducts - $withDesc > 0): ?>
          <a href="list.php?e=products&amp;nodesc=1" class="chip"><i class="bi bi-pencil-square"></i> <?= $totalProducts - $withDesc ?> still need a description</a>
        <?php else: ?>
          <span class="chip" style="background:#ecfdf5;color:#059669"><i class="bi bi-check2-circle"></i> All products have descriptions</span>
        <?php endif; ?>
        <div class="d-flex gap-3 mt-3 small text-muted">
          <span><i class="bi bi-star-fill text-warning"></i> <?= $featured ?> featured</span>
          <span><i class="bi bi-eye-slash"></i> <?= $hidden ?> hidden</span>
        </div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head"><h2 class="panel-title"><i class="bi bi-lightning-charge"></i> Quick actions</h2></div>
      <div class="panel-body d-grid gap-2">
        <a class="quick-action" href="edit.php?e=videos"><span class="stat-icon tone-violet"><i class="bi bi-camera-video"></i></span><span><span class="d-block qa-title">Upload a video</span><span class="qa-sub">Add a site video to a section</span></span></a>
        <a class="quick-action" href="edit.php?e=hero"><span class="stat-icon tone-amber"><i class="bi bi-images"></i></span><span><span class="d-block qa-title">Add a home slide</span><span class="qa-sub">Change the big home banner</span></span></a>
        <a class="quick-action" href="settings.php"><span class="stat-icon tone-green"><i class="bi bi-telephone"></i></span><span><span class="d-block qa-title">Phone &amp; WhatsApp</span><span class="qa-sub">Update company contact details</span></span></a>
      </div>
    </div>
  </div>

  <?php if ($recentInst): ?>
  <div class="col-12">
    <div class="panel">
      <div class="panel-head">
        <h2 class="panel-title"><i class="bi bi-gear-wide-connected"></i> Latest installations</h2>
        <a href="list.php?e=installations" class="small fw-semibold text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="panel-body">
        <div class="row g-3">
          <?php foreach ($recentInst as $r): ?>
            <div class="col-6 col-lg-3">
              <a href="edit.php?e=installations&amp;id=<?= (int) $r['id'] ?>" class="text-decoration-none text-dark d-block">
                <img src="../<?= e(media_url($r['image'])) ?>" alt="" loading="lazy" class="w-100 rounded-3 mb-2" style="aspect-ratio:4/3;object-fit:cover;background:#f3f4f6">
                <div class="small fw-bold lh-sm" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?= e($r['title']) ?></div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php
admin_footer();
