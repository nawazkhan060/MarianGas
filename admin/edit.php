<?php
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/../includes/uploads.php';
require_admin();

$key = (string) ($_GET['e'] ?? '');
$ent = admin_entity($key);
$fields = $ent['fields'];
$id = (int) ($_GET['id'] ?? 0);
$errors = [];

try {
    $pdo = db();

    $options = [];
    foreach ($fields as $name => $f) {
        if ($f['type'] === 'select') {
            $s = $f['source'];
            $rows = $pdo->query("SELECT id, {$s['label']} AS label FROM {$s['table']} ORDER BY {$s['order']}")->fetchAll();
            $options[$name] = array_column($rows, 'label', 'id');
        }
    }

    $row = [];
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM {$ent['table']} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            flash($ent['singular'] . ' not found.', 'warning');
            header('Location: list.php?e=' . urlencode($key));
            exit;
        }
    } else {
        foreach ($fields as $name => $f) {
            $row[$name] = $f['default'] ?? ($f['type'] === 'checkbox' || $f['type'] === 'number' ? 0 : '');
        }
        if (isset($fields['sort_order'])) {
            $row['sort_order'] = (int) $pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 10 FROM {$ent['table']}")->fetchColumn();
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $values = [];
        foreach ($fields as $name => $f) {
            $label = $f['label'];
            switch ($f['type']) {
                case 'checkbox':
                    $values[$name] = isset($_POST[$name]) ? 1 : 0;
                    break;
                case 'number':
                    $values[$name] = (int) ($_POST[$name] ?? 0);
                    break;
                case 'select':
                    $v = (int) ($_POST[$name] ?? 0);
                    if (!isset($options[$name][$v])) {
                        $errors[] = "Please choose a $label.";
                    }
                    $values[$name] = $v;
                    break;
                case 'image':
                case 'video':
                    $file = $_FILES[$name] ?? null;
                    if (upload_was_sent($file)) {
                        try {
                            $values[$name] = $f['type'] === 'image' ? save_uploaded_image($file, $f['dir']) : save_uploaded_video($file);
                        } catch (RuntimeException $err) {
                            $errors[] = "$label: " . $err->getMessage();
                        }
                    } elseif (!empty($row[$name])) {
                        $values[$name] = $row[$name];
                    } elseif (!empty($f['required'])) {
                        $errors[] = "Please upload a $label.";
                    } else {
                        $values[$name] = '';
                    }
                    break;
                default:
                    $v = trim(str_replace("\r\n", "\n", (string) ($_POST[$name] ?? '')));
                    if (!empty($f['required']) && $v === '') {
                        $errors[] = "$label is required.";
                    }
                    if ($v !== '' && !empty($f['pattern']) && !preg_match($f['pattern'], $v)) {
                        $errors[] = "$label has invalid characters.";
                    }
                    $values[$name] = $v;
            }
        }

        if (!$errors) {
            $cols = array_keys($values);
            try {
                if ($id > 0) {
                    $set = implode(', ', array_map(fn($c) => "$c = ?", $cols));
                    $pdo->prepare("UPDATE {$ent['table']} SET $set WHERE id = ?")->execute([...array_values($values), $id]);
                } else {
                    $ph = implode(', ', array_fill(0, count($cols), '?'));
                    $pdo->prepare("INSERT INTO {$ent['table']} (" . implode(', ', $cols) . ") VALUES ($ph)")->execute(array_values($values));
                    $id = (int) $pdo->lastInsertId();
                }
                flash($ent['singular'] . ' saved.');
                header('Location: ' . (isset($_POST['save_new']) ? 'edit.php?e=' . urlencode($key) : 'list.php?e=' . urlencode($key)));
                exit;
            } catch (PDOException $err) {
                $errors[] = $err->getCode() === '23000' ? 'That name is already used. Please choose a different one.' : 'Could not save: ' . $err->getMessage();
            }
        }
        $row = array_merge($row, $values);
    }
} catch (Throwable $err) {
    admin_fatal($err);
}

$title = ($id > 0 ? 'Edit ' : 'Add ') . strtolower($ent['singular']);

// Split fields: media, switches and sort order go in the side column.
$mainFields = $sideMedia = $sideToggles = $sideMeta = [];
foreach ($fields as $name => $f) {
    if (in_array($f['type'], ['image', 'video'], true)) {
        $sideMedia[$name] = $f;
    } elseif ($f['type'] === 'checkbox') {
        $sideToggles[$name] = $f;
    } elseif ($name === 'sort_order') {
        $sideMeta[$name] = $f;
    } else {
        $mainFields[$name] = $f;
    }
}
$heading = $id > 0 ? (string) ($row['name'] ?? $row['title'] ?? $row['heading'] ?? ucfirst($title)) : ucfirst($title);

function render_label(string $idAttr, array $f): void
{
    echo '<label class="form-label" for="' . e($idAttr) . '">' . e($f['label'])
        . (!empty($f['required']) ? ' <span class="text-danger">*</span>' : '') . '</label>';
}

admin_header(ucfirst($title), $key, ['Dashboard' => 'index.php', $ent['label'] => 'list.php?e=' . $key, ucfirst($title) => null]);
admin_page_head($heading, $id > 0 ? $ent['singular'] . ' #' . $id : 'Fill in the details below and press Save.');
?>
<?php if ($errors): ?>
  <div class="alert alert-danger auth-alert mb-4"><i class="bi bi-exclamation-octagon-fill"></i>
    <div><strong>Please fix the following:</strong><ul class="mb-0 mt-1 ps-3"><?php foreach ($errors as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?></ul></div>
  </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>
  <div class="row g-4">
    <div class="<?= ($sideMedia || $sideToggles || $sideMeta) ? 'col-lg-8' : 'col-12' ?>">
      <div class="panel">
        <div class="panel-head"><h2 class="panel-title"><i class="bi bi-pencil-square"></i> Details</h2></div>
        <div class="panel-body">
          <div class="row g-3">
            <?php foreach ($mainFields as $name => $f): $val = $row[$name] ?? ''; $idAttr = 'f_' . $name;
                $wide = $f['type'] === 'textarea' || in_array($name, ['name', 'title', 'heading'], true); ?>
              <div class="<?= $wide ? 'col-12' : 'col-md-6' ?>">
                <?php if ($f['type'] === 'textarea'): ?>
                  <div class="d-flex justify-content-between align-items-end">
                    <?php render_label($idAttr, $f); ?>
                    <span class="char-count mb-1" data-count-for="<?= $idAttr ?>"></span>
                  </div>
                  <textarea class="form-control" id="<?= $idAttr ?>" name="<?= e($name) ?>" rows="<?= (int) ($f['rows'] ?? 4) ?>" data-autogrow><?= e($val) ?></textarea>
                <?php elseif ($f['type'] === 'select'): ?>
                  <?php render_label($idAttr, $f); ?>
                  <select class="form-select" id="<?= $idAttr ?>" name="<?= e($name) ?>" <?= !empty($f['required']) ? 'required' : '' ?>>
                    <option value="">— Choose —</option>
                    <?php foreach ($options[$name] as $optId => $optLabel): ?>
                      <option value="<?= (int) $optId ?>" <?= (int) $val === (int) $optId ? 'selected' : '' ?>><?= e($optLabel) ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  <?php render_label($idAttr, $f); ?>
                  <input class="form-control <?= in_array($name, ['name', 'title', 'heading'], true) ? 'form-control-lg fw-semibold' : '' ?>" type="<?= $f['type'] === 'number' ? 'number' : 'text' ?>" id="<?= $idAttr ?>" name="<?= e($name) ?>" value="<?= e($val) ?>" <?= !empty($f['required']) ? 'required' : '' ?>>
                <?php endif; ?>
                <?php if (!empty($f['help'])): ?><div class="form-text"><?= e($f['help']) ?></div><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <?php if ($sideMedia || $sideToggles || $sideMeta): ?>
    <div class="col-lg-4 d-flex flex-column gap-4">
      <?php foreach ($sideMedia as $name => $f): $val = (string) ($row[$name] ?? ''); $idAttr = 'f_' . $name; ?>
        <div class="panel">
          <div class="panel-head"><h2 class="panel-title"><i class="bi <?= $f['type'] === 'image' ? 'bi-image' : 'bi-film' ?>"></i> <?= e($f['label']) ?><?= !empty($f['required']) ? ' <span class="text-danger">*</span>' : '' ?></h2></div>
          <div class="panel-body">
            <?php if ($f['type'] === 'image'): ?>
              <label class="dropzone" data-dropzone>
                <img src="<?= $val ? '../' . e(media_url($val)) : '' ?>" alt="" class="dropzone-preview <?= $val ? '' : 'd-none' ?>" data-preview-for="<?= $idAttr ?>">
                <div class="dropzone-empty <?= $val ? 'd-none' : '' ?>" data-empty-for="<?= $idAttr ?>">
                  <i class="bi bi-cloud-arrow-up"></i>
                  <div class="fw-semibold text-dark">Drop a photo here</div>
                  <div class="small">or click to choose</div>
                </div>
                <div class="dropzone-hint"><?= $val ? '<strong>Click or drop</strong> to replace the photo' : 'JPG, PNG or WEBP · resized automatically' ?></div>
                <input type="file" id="<?= $idAttr ?>" name="<?= e($name) ?>" accept="image/jpeg,image/png,image/webp" data-preview-input>
              </label>
            <?php else: ?>
              <?php if ($val): ?><video src="../<?= e(media_url($val)) ?>" class="admin-preview-video mb-3" controls preload="metadata"></video><?php endif; ?>
              <label class="dropzone" data-dropzone>
                <div class="dropzone-empty">
                  <i class="bi bi-camera-reels"></i>
                  <div class="fw-semibold text-dark" data-file-name-for="<?= $idAttr ?>"><?= $val ? 'Replace video' : 'Drop an MP4 here' ?></div>
                  <div class="small">or click to choose</div>
                </div>
                <div class="dropzone-hint">MP4 only · big files can take a while</div>
                <input type="file" id="<?= $idAttr ?>" name="<?= e($name) ?>" accept="video/mp4" data-file-input>
              </label>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <?php if ($sideToggles || $sideMeta): ?>
        <div class="panel">
          <div class="panel-head"><h2 class="panel-title"><i class="bi bi-sliders"></i> Settings</h2></div>
          <div class="panel-body py-2">
            <?php foreach ($sideToggles as $name => $f): $idAttr = 'f_' . $name; ?>
              <div class="toggle-row form-switch ps-0">
                <label for="<?= $idAttr ?>"><?= e($f['label']) ?></label>
                <input class="form-check-input" type="checkbox" role="switch" id="<?= $idAttr ?>" name="<?= e($name) ?>" value="1" <?= (int) ($row[$name] ?? 0) ? 'checked' : '' ?>>
              </div>
            <?php endforeach; ?>
            <?php foreach ($sideMeta as $name => $f): $idAttr = 'f_' . $name; ?>
              <div class="py-3">
                <label class="form-label" for="<?= $idAttr ?>"><?= e($f['label']) ?></label>
                <input class="form-control" type="number" id="<?= $idAttr ?>" name="<?= e($name) ?>" value="<?= e($row[$name] ?? 0) ?>">
                <?php if (!empty($f['help'])): ?><div class="form-text"><?= e($f['help']) ?></div><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="save-bar">
    <button class="btn btn-danger px-4" data-submit-label="Saving…"><i class="bi bi-check-lg me-1"></i> Save</button>
    <?php if ($id === 0): ?>
      <button class="btn btn-outline-danger" name="save_new" value="1" data-submit-label="Saving…"><i class="bi bi-plus-lg me-1"></i> Save &amp; add another</button>
    <?php endif; ?>
    <a href="list.php?e=<?= e($key) ?>" class="btn btn-link text-decoration-none text-muted ms-auto">Cancel</a>
  </div>
</form>
<?php
admin_footer();
