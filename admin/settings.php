<?php
require_once __DIR__ . '/_layout.php';
require_admin();

// Company details used across the site (header, footer, WhatsApp/call buttons, contact page)
$fields = [
    'name'               => ['label' => 'Company name', 'type' => 'text'],
    'tagline'            => ['label' => 'Tagline', 'type' => 'text'],
    'founder'            => ['label' => 'Founder', 'type' => 'text'],
    'phones'             => ['label' => 'Phone numbers', 'type' => 'list', 'help' => 'Separate with commas. Used by the "Call Now" picker.'],
    'primaryPhone'       => ['label' => 'Primary phone (with country code)', 'type' => 'text', 'help' => 'e.g. +919370707073'],
    'whatsappNumber'     => ['label' => 'WhatsApp number (digits only, with country code)', 'type' => 'text', 'help' => 'e.g. 919370707073 — all "Inquire Now" messages go here.'],
    'email'              => ['label' => 'Contact email', 'type' => 'text'],
    'address'            => ['label' => 'Full address', 'type' => 'textarea'],
    'shortAddress'       => ['label' => 'Short address', 'type' => 'text'],
    'mapsUrl'            => ['label' => 'Google Maps link', 'type' => 'text'],
    'instagramUrl'       => ['label' => 'Instagram link', 'type' => 'text'],
    'experienceYears'    => ['label' => 'Years of experience', 'type' => 'text'],
    'installationsCount' => ['label' => 'Installations count', 'type' => 'text'],
    'gases'              => ['label' => 'Gases', 'type' => 'list', 'help' => 'Separate with commas.'],
];

try {
    $pdo = db();
    $current = [];
    foreach ($pdo->query("SELECT k, v FROM settings WHERE k LIKE 'company.%'") as $r) {
        $current[substr($r['k'], 8)] = json_decode($r['v'], true);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $stmt = $pdo->prepare('REPLACE INTO settings (k, v) VALUES (?, ?)');
        foreach ($fields as $name => $f) {
            $raw = trim(str_replace("\r\n", "\n", (string) ($_POST[$name] ?? '')));
            $value = $f['type'] === 'list' ? array_values(array_filter(array_map('trim', explode(',', $raw)), 'strlen')) : $raw;
            $stmt->execute(['company.' . $name, json_encode($value, JSON_UNESCAPED_UNICODE)]);
        }
        flash('Company details saved.');
        header('Location: settings.php');
        exit;
    }
} catch (Throwable $err) {
    admin_fatal($err);
}

admin_header('Company details', 'settings');
?>
<h1 class="h3 fw-bold mb-1">Company details</h1>
<p class="text-muted mb-3">Used in the header, footer, contact page and WhatsApp/Call buttons.</p>
<form method="post" class="card border-0 shadow-sm">
  <div class="card-body p-3 p-md-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <?php foreach ($fields as $name => $f):
          $val = $current[$name] ?? '';
          if (is_array($val)) { $val = implode(', ', $val); } ?>
        <div class="<?= $f['type'] === 'textarea' ? 'col-12' : 'col-md-6' ?>">
          <label class="form-label fw-semibold" for="s_<?= e($name) ?>"><?= e($f['label']) ?></label>
          <?php if ($f['type'] === 'textarea'): ?>
            <textarea class="form-control" id="s_<?= e($name) ?>" name="<?= e($name) ?>" rows="2"><?= e($val) ?></textarea>
          <?php else: ?>
            <input class="form-control" id="s_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>">
          <?php endif; ?>
          <?php if (!empty($f['help'])): ?><div class="form-text"><?= e($f['help']) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card-footer bg-white p-3">
    <button class="btn btn-danger"><i class="bi bi-check-lg"></i> Save</button>
  </div>
</form>
<?php
admin_footer();
