<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$cat = db_fetch_one('SELECT * FROM blogcategory WHERE blogid = ? LIMIT 1', 'i', [$updateId]);
if (!$cat) {
    set_flash('error', 'Category not found.');
    header('Location: blogcategory.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') {
        $error = 'Category name is required.';
    } else {
        db_exec('UPDATE blogcategory SET name = ? WHERE blogid = ?', 'si', [$name, $updateId]);
        set_flash('success', 'Blog category updated.');
        header('Location: blogcategory.php');
        exit;
    }
}

$pageTitle = 'Update Blog Category';
$actionButtonHtml = '<a href="blogcategory.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Blog Category</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" class="form-control" value="<?= e($cat['name']) ?>" required>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Category</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
