<?php
require_once __DIR__ . '/../includes/auth.php';

function admin_entities(): array
{
    static $entities = null;
    return $entities ??= require __DIR__ . '/entities.php';
}

function admin_entity(string $key): array
{
    $entities = admin_entities();
    if (!isset($entities[$key])) {
        http_response_code(404);
        exit('Unknown section.');
    }
    return $entities[$key];
}

/** Sidebar groups: heading => entity keys (plus 'settings'). */
function admin_nav_groups(): array
{
    return [
        'Catalog'      => ['products', 'categories'],
        'Site content' => ['installations', 'videos', 'video_groups', 'hero', 'sectors', 'supply'],
        'Business'     => ['settings'],
    ];
}

/** Row counts for the sidebar badges (cheap COUNT queries; silent if the DB is down). */
function admin_counts(): array
{
    static $counts = null;
    if ($counts !== null) {
        return $counts;
    }
    $counts = [];
    try {
        foreach (admin_entities() as $key => $ent) {
            $counts[$key] = (int) db()->query('SELECT COUNT(*) FROM ' . $ent['table'])->fetchColumn();
        }
    } catch (Throwable $ignored) {
    }
    return $counts;
}

function admin_initials(string $email): string
{
    return strtoupper(substr(preg_replace('/[^a-z]/i', '', strstr($email, '@', true) ?: $email), 0, 2)) ?: 'AD';
}

function admin_head(string $title): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> · Marian Gas Admin</title>
  <link rel="icon" type="image/png" href="../logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="admin.css?v=2">
</head>
    <?php
}

/**
 * $title: page title shown in the top bar. $active: entity key / 'dashboard' / 'settings'.
 * $crumbs: optional [label => url|null] breadcrumb trail.
 */
function admin_header(string $title, string $active = '', array $crumbs = []): void
{
    $email = current_admin();
    admin_head($title);
    if (!$email) {
        echo '<body class="admin-auth-body">';
        return;
    }
    $entities = admin_entities();
    $counts = admin_counts();
    ?>
<body class="admin-body">
  <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminNav" aria-label="Admin menu">
    <div class="sidebar-brand">
      <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
        <span class="brand-mark"><img src="../logo.png" alt=""></span>
        <span class="lh-sm">
          <span class="d-block brand-name">Marian Gas</span>
          <span class="d-block brand-sub">Admin Panel</span>
        </span>
      </a>
      <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminNav" aria-label="Close"></button>
    </div>
    <nav class="sidebar-nav">
      <a class="sidebar-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="index.php">
        <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
      </a>
      <?php foreach (admin_nav_groups() as $group => $keys): ?>
        <div class="sidebar-heading"><?= e($group) ?></div>
        <?php foreach ($keys as $key): ?>
          <?php if ($key === 'settings'): ?>
            <a class="sidebar-link <?= $active === 'settings' ? 'active' : '' ?>" href="settings.php">
              <i class="bi bi-building-gear"></i><span>Company Details</span>
            </a>
          <?php else: $ent = $entities[$key]; ?>
            <a class="sidebar-link <?= $active === $key ? 'active' : '' ?>" href="list.php?e=<?= e($key) ?>">
              <i class="bi <?= e($ent['icon']) ?>"></i><span><?= e($ent['label']) ?></span>
              <?php if (isset($counts[$key])): ?><span class="sidebar-count"><?= $counts[$key] ?></span><?php endif; ?>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
      <a href="../index.php" target="_blank" rel="noopener" class="sidebar-link"><i class="bi bi-globe2"></i><span>View website</span><i class="bi bi-box-arrow-up-right ms-auto small"></i></a>
    </div>
  </aside>

  <div class="admin-shell">
    <header class="admin-topbar">
      <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminNav" aria-label="Open menu">
        <i class="bi bi-list fs-4"></i>
      </button>
      <div class="me-auto min-w-0">
        <?php if ($crumbs): ?>
          <nav class="topbar-crumbs" aria-label="Breadcrumb">
            <?php $i = 0; foreach ($crumbs as $label => $url): ?>
              <?php if ($i++): ?><i class="bi bi-chevron-right"></i><?php endif; ?>
              <?php if ($url): ?><a href="<?= e($url) ?>"><?= e($label) ?></a><?php else: ?><span><?= e($label) ?></span><?php endif; ?>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
        <div class="topbar-title text-truncate"><?= e($title) ?></div>
      </div>
      <a class="btn btn-light btn-sm d-none d-md-inline-flex align-items-center gap-1 me-2" href="../index.php" target="_blank" rel="noopener">
        <i class="bi bi-globe2"></i> View site
      </a>
      <div class="dropdown">
        <button class="btn user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="user-avatar"><?= e(admin_initials($email)) ?></span>
          <span class="d-none d-sm-inline text-truncate user-email"><?= e($email) ?></span>
          <i class="bi bi-chevron-down small"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
          <div class="px-2 py-1 small text-muted">Signed in as</div>
          <div class="px-2 pb-2 fw-semibold small text-break"><?= e($email) ?></div>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item rounded" href="settings.php"><i class="bi bi-building-gear me-2"></i>Company details</a>
          <form method="post" action="logout.php"><?= csrf_field() ?>
            <button class="dropdown-item rounded text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
          </form>
        </div>
      </div>
    </header>

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
      <?php foreach (take_flashes() as [$type, $msg]): ?>
        <div class="toast admin-toast toast-<?= e($type) ?> border-0 show" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="<?= $type === 'success' ? '1' : '0' ?>">
          <div class="d-flex align-items-start gap-2 p-3">
            <i class="bi <?= $type === 'success' ? 'bi-check-circle-fill' : ($type === 'danger' ? 'bi-x-octagon-fill' : 'bi-exclamation-triangle-fill') ?> fs-5"></i>
            <div class="flex-grow-1 small fw-semibold pt-1"><?= e($msg) ?></div>
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <main class="admin-main">
<?php
}

function admin_footer(): void
{
    $loggedIn = current_admin() !== null;
    if ($loggedIn): ?>
    </main>
  </div>
<?php endif; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="admin.js?v=2"></script>
</body>
</html>
<?php
}

/** Big page heading with optional subtitle and right-side actions HTML. */
function admin_page_head(string $heading, string $subtitle = '', string $actionsHtml = ''): void
{
    ?>
    <div class="page-head">
      <div class="min-w-0">
        <h1 class="page-title"><?= e($heading) ?></h1>
        <?php if ($subtitle !== ''): ?><p class="page-subtitle"><?= e($subtitle) ?></p><?php endif; ?>
      </div>
      <?php if ($actionsHtml !== ''): ?><div class="page-actions"><?= $actionsHtml ?></div><?php endif; ?>
    </div>
    <?php
}

function admin_fatal(Throwable $err): void
{
    error_log('Admin error: ' . $err->getMessage());
    admin_header('Error');
    echo '<div class="empty-state"><div class="empty-icon text-danger"><i class="bi bi-exclamation-octagon"></i></div>'
        . '<h2 class="h5 fw-bold">Something went wrong</h2><p class="text-muted mb-0">' . e($err->getMessage()) . '</p></div>';
    admin_footer();
    exit;
}
