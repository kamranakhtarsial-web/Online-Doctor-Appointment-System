<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$city = db_fetch_one('SELECT * FROM city WHERE cityid = ? LIMIT 1', 'i', [$updateId]);
if (!$city) {
    set_flash('error', 'City not found.');
    header('Location: city.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') {
        $error = 'City name is required.';
    } else {
        db_exec('UPDATE city SET name = ? WHERE cityid = ?', 'si', [$name, $updateId]);
        set_flash('success', 'City updated.');
        header('Location: city.php');
        exit;
    }
}

$pageTitle = 'Update City';
$actionButtonHtml = '<a href="city.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Cities</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit City</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>City Name</label>
        <input type="text" name="name" class="form-control" value="<?= e($city['name']) ?>" required>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update City</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
