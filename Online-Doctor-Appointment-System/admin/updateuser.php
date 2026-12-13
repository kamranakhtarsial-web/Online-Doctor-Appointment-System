<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$userRow = db_fetch_one('SELECT * FROM user WHERE userid = ? LIMIT 1', 'i', [$updateId]);
if (!$userRow) {
    set_flash('error', 'User not found.');
    header('Location: user.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $rawPassword = (string)($_POST['password'] ?? '');

    if ($name === '' || $email === '') {
        $error = 'Name and email are required.';
    } else {
        $hash = hash_password_if_needed($rawPassword, $userRow['password']);
        db_exec('UPDATE user SET name = ?, email = ?, password = ? WHERE userid = ?', 'sssi', [$name, $email, $hash, $updateId]);
        set_flash('success', 'User updated.');
        header('Location: user.php');
        exit;
    }
}

$pageTitle = 'Update Staff User';
$actionButtonHtml = '<a href="user.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Staff User</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" value="<?= e($userRow['name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= e($userRow['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
        <input type="password" name="password" class="form-control" placeholder="Leave blank to keep unchanged">
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update User</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
