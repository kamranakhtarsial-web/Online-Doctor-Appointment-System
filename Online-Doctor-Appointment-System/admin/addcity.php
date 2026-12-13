<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') {
        $error = 'City name is required.';
    } else {
        try {
            db_exec('INSERT INTO city (name) VALUES (?)', 's', [$name]);
            set_flash('success', 'City added successfully.');
            header('Location: city.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = 'City already exists.';
        }
    }
}

$pageTitle = 'Add City';
$actionButtonHtml = '<a href="city.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Cities</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add City</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>City Name</label>
        <input type="text" name="name" class="form-control" placeholder="e.g. Lahore" required>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save City</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
