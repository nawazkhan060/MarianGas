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
admin_header(ucfirst($title), $key);
?>
<nav class="small mb-2"><a href="list.php?e=<?= e($key) ?>" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to <?= e(strtolower($ent['label'])) ?></a></nav>
<h1 class="h3 fw-bold mb-3"><?= e(ucfirst($title)) ?></h1>

<?php if ($errors): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm">
  <div class="card-body p-3 p-md-4">
    <?= csrf_field() ?>
    <div class="row g-3">
      <?php foreach ($fields as $name => $f): $val = $row[$name] ?? ''; $idAttr = 'f_' . $name; ?>
        <?php $wide = in_array($f['type'], ['textarea', 'image', 'video'], true) || $name === 'name' || $name === 'title' || $name === 'heading'; ?>
        <div class="<?= $wide ? 'col-12' : 'col-md-6' ?>">
          <?php if ($f['type'] === 'checkbox'): ?>
            <div class="form-check form-switch mt-md-4">
              <input class="form-check-input" type="checkbox" role="switch" id="<?= $idAttr ?>" name="<?= e($name) ?>" value="1" <?= (int) $val ? 'checked' : '' ?>>
              <label class="form-check-label fw-semibold" for="<?= $idAttr ?>"><?= e($f['label']) ?></label>
            </div>
          <?php else: ?>
            <label class="form-label fw-semibold" for="<?= $idAttr ?>"><?= e($f['label']) ?><?= !empty($f['required']) ? ' <span class="text-danger">*</span>' : '' ?></label>
            <?php if ($f['type'] === 'textarea'): ?>
              <textarea class="form-control" id="<?= $idAttr ?>" name="<?= e($name) ?>" rows="<?= (int) ($f['rows'] ?? 4) ?>"><?= e($val) ?></textarea>
            <?php elseif ($f['type'] === 'select'): ?>
              <select class="form-select" id="<?= $idAttr ?>" name="<?= e($name) ?>" <?= !empty($f['required']) ? 'required' : '' ?>>
                <option value="">— Choose —</option>
                <?php foreach ($options[$name] as $optId => $optLabel): ?>
                  <option value="<?= (int) $optId ?>" <?= (int) $val === (int) $optId ? 'selected' : '' ?>><?= e($optLabel) ?></option>
                <?php endforeach; ?>
              </select>
            <?php elseif ($f['type'] === 'image'): ?>
              <div class="d-flex flex-wrap gap-3 align-items-start">
                <img src="<?= $val ? '../' . e(media_url((string) $val)) : '' ?>" alt="" class="admin-preview <?= $val ? '' : 'd-none' ?>" data-preview-for="<?= $idAttr ?>">
                <div class="flex-grow-1">
                  <input class="form-control" type="file" id="<?= $idAttr ?>" name="<?= e($name) ?>" accept="image/jpeg,image/png,image/webp" data-preview-input>
                  <div class="form-text"><?= $val ? 'Leave empty to keep the current photo. ' : '' ?>JPG, PNG or WEBP. It is resized automatically for the website.</div>
                </div>
              </div>
            <?php elseif ($f['type'] === 'video'): ?>
              <?php if ($val): ?>
                <video src="../<?= e(media_url((string) $val)) ?>" class="admin-preview-video mb-2" controls preload="metadata"></video>
              <?php endif; ?>
              <input class="form-control" type="file" id="<?= $idAttr ?>" name="<?= e($name) ?>" accept="video/mp4">
              <div class="form-text"><?= $val ? 'Leave empty to keep the current video. ' : '' ?>MP4 only. Large videos can take a while to upload.</div>
            <?php else: ?>
              <input class="form-control" type="<?= $f['type'] === 'number' ? 'number' : 'text' ?>" id="<?= $idAttr ?>" name="<?= e($name) ?>" value="<?= e($val) ?>" <?= !empty($f['required']) ? 'required' : '' ?>>
            <?php endif; ?>
            <?php if (!empty($f['help'])): ?><div class="form-text"><?= e($f['help']) ?></div><?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card-footer bg-white d-flex flex-wrap gap-2 p-3">
    <button class="btn btn-danger" data-submit-label="Saving…"><i class="bi bi-check-lg"></i> Save</button>
    <?php if ($id === 0): ?>
      <button class="btn btn-outline-danger" name="save_new" value="1" data-submit-label="Saving…"><i class="bi bi-plus-lg"></i> Save &amp; add another</button>
    <?php endif; ?>
    <a href="list.php?e=<?= e($key) ?>" class="btn btn-link ms-auto">Cancel</a>
  </div>
</form>
<?php
admin_footer();
