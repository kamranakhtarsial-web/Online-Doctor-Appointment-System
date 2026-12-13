<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') {
        $error = 'Category name is required.';
    } else {
        db_exec('INSERT INTO blogcategory (name) VALUES (?)', 's', [$name]);
        set_flash('success', 'Blog category created.');
        header('Location: blogcategory.php');
        exit;
    }
}

$pageTitle = 'Add Blog Category';
$actionButtonHtml = '<a href="blogcategory.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add Blog Category</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" class="form-control" placeholder="e.g. Heart & Wellness" required>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Category</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
