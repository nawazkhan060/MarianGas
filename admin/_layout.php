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

function admin_header(string $title, string $active = ''): void
{
    $email = current_admin();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> · Marian Gas Admin</title>
  <link rel="icon" type="image/png" href="../logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<?php if ($email): ?>
  <nav class="navbar navbar-dark admin-topbar px-3">
    <button class="btn btn-sm btn-outline-light d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminNav" aria-label="Menu">
      <i class="bi bi-list"></i>
    </button>
    <a class="navbar-brand fw-bold me-auto" href="index.php"><i class="bi bi-fire text-danger"></i> Marian Gas Admin</a>
    <span class="text-white-50 small d-none d-md-inline me-3"><?= e($email) ?></span>
    <a class="btn btn-sm btn-outline-light me-2" href="../index.php" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> <span class="d-none d-sm-inline">View site</span></a>
    <form method="post" action="logout.php" class="d-inline"><?= csrf_field() ?>
      <button class="btn btn-sm btn-danger"><i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Log out</span></button>
    </form>
  </nav>
  <div class="d-flex">
    <div class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminNav">
      <div class="offcanvas-header d-lg-none">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminNav" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body p-0">
        <nav class="nav flex-column w-100 py-2">
          <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
          <?php foreach (admin_entities() as $key => $ent): ?>
            <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="list.php?e=<?= e($key) ?>"><i class="bi <?= e($ent['icon']) ?>"></i> <?= e($ent['label']) ?></a>
          <?php endforeach; ?>
          <a class="nav-link <?= $active === 'settings' ? 'active' : '' ?>" href="settings.php"><i class="bi bi-building-gear"></i> Company Details</a>
        </nav>
      </div>
    </div>
    <main class="admin-main flex-grow-1 p-3 p-md-4">
      <?php foreach (take_flashes() as [$type, $msg]): ?>
        <div class="alert alert-<?= e($type) ?> alert-dismissible fade show" role="alert">
          <?= e($msg) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endforeach; ?>
<?php else: ?>
  <main class="admin-auth-wrap">
<?php endif;
}

function admin_footer(): void
{
    $loggedIn = current_admin() !== null;
    ?>
    </main>
<?php if ($loggedIn): ?>
  </div>
<?php endif; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="admin.js"></script>
</body>
</html>
<?php
}

function admin_fatal(Throwable $err): void
{
    error_log('Admin error: ' . $err->getMessage());
    admin_header('Error');
    echo '<div class="alert alert-danger"><strong>Something went wrong.</strong><br>' . e($err->getMessage()) . '</div>';
    admin_footer();
    exit;
}
