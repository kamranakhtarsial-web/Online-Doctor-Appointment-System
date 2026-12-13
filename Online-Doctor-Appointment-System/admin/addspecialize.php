<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));

    $upload = handle_image_upload('image', __DIR__ . '/uploads/specialization', '');
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $description === '') {
        $error = 'Department name and description are required.';
    } else {
        db_exec(
            'INSERT INTO specialize (name, description, image) VALUES (?, ?, ?)',
            'sss',
            [$name, $description, $upload['filename']]
        );
        set_flash('success', 'Department added successfully.');
        header('Location: specialize.php');
        exit;
    }
}

$pageTitle = 'Add Department';
$actionButtonHtml = '<a href="specialize.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Departments</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add Department</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Department Name</label>
        <input type="text" name="name" class="form-control" placeholder="e.g. Cardiology" required>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Brief clinical description" required></textarea>
      </div>
      <div class="form-group">
        <label>Department Photo</label>
        <div class="custom-file">
          <input type="file" name="image" class="custom-file-input" id="deptImg" accept="image/*">
          <label class="custom-file-label" for="deptImg">Choose file</label>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Department</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
