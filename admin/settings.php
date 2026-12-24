<?php
require_once __DIR__ . '/_layout.php';
require_admin();

// Company details used across the site (header, footer, WhatsApp/call buttons, contact page)
$sections = [
    'Business'   => ['icon' => 'bi-building', 'keys' => ['name', 'tagline', 'founder', 'experienceYears', 'installationsCount', 'gases']],
    'Contact'    => ['icon' => 'bi-telephone', 'keys' => ['phones', 'primaryPhone', 'whatsappNumber', 'email']],
    'Address & links' => ['icon' => 'bi-geo-alt', 'keys' => ['address', 'shortAddress', 'mapsUrl', 'instagramUrl']],
];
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

admin_header('Company details', 'settings', ['Dashboard' => 'index.php', 'Company details' => null]);
admin_page_head('Company details', 'Used in the header, footer, contact page and the Call / WhatsApp buttons.');
?>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <div class="d-flex flex-column gap-4">
    <?php foreach ($sections as $sectionName => $section): ?>
      <div class="panel">
        <div class="panel-head"><h2 class="panel-title"><i class="bi <?= e($section['icon']) ?>"></i> <?= e($sectionName) ?></h2></div>
        <div class="panel-body">
          <div class="row g-3">
            <?php foreach ($section['keys'] as $name): $f = $fields[$name];
                $val = $current[$name] ?? '';
                if (is_array($val)) { $val = implode(', ', $val); } ?>
              <div class="<?= $f['type'] === 'textarea' ? 'col-12' : 'col-md-6' ?>">
                <label class="form-label" for="s_<?= e($name) ?>"><?= e($f['label']) ?></label>
                <?php if ($f['type'] === 'textarea'): ?>
                  <textarea class="form-control" id="s_<?= e($name) ?>" name="<?= e($name) ?>" rows="2" data-autogrow><?= e($val) ?></textarea>
                <?php else: ?>
                  <input class="form-control" id="s_<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>">
                <?php endif; ?>
                <?php if (!empty($f['help'])): ?><div class="form-text"><?= e($f['help']) ?></div><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="save-bar">
    <button class="btn btn-danger px-4" data-submit-label="Saving…"><i class="bi bi-check-lg me-1"></i> Save changes</button>
  </div>
</form>
<?php
admin_footer();
