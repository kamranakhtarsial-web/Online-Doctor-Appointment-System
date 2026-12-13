<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$dept = db_fetch_one('SELECT * FROM specialize WHERE specializeid = ? LIMIT 1', 'i', [$updateId]);
if (!$dept) {
    set_flash('error', 'Department not found.');
    header('Location: specialize.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));

    $upload = handle_image_upload('image', __DIR__ . '/uploads/specialization', $dept['image']);
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $description === '') {
        $error = 'Department name and description are required.';
    } else {
        db_exec(
            'UPDATE specialize SET name = ?, description = ?, image = ? WHERE specializeid = ?',
            'sssi',
            [$name, $description, $upload['filename'], $updateId]
        );
        set_flash('success', 'Department updated successfully.');
        header('Location: specialize.php');
        exit;
    }
}

$pageTitle = 'Update Department';
$actionButtonHtml = '<a href="specialize.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Departments</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Department</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Department Name</label>
        <input type="text" name="name" class="form-control" value="<?= e($dept['name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3" required><?= e($dept['description']) ?></textarea>
      </div>
      <div class="form-group">
        <label>Department Photo <small class="text-muted">(current: <?= e($dept['image']) ?>)</small></label>
        <div class="custom-file">
          <input type="file" name="image" class="custom-file-input" id="deptImg" accept="image/*">
          <label class="custom-file-label" for="deptImg">Choose new image (optional)</label>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Department</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
