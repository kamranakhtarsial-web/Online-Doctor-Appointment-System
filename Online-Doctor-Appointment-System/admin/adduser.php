<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        try {
            db_exec('INSERT INTO user (name, email, password) VALUES (?, ?, ?)', 'sss', [$name, $email, $hash]);
            set_flash('success', 'User added.');
            header('Location: user.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = 'Email already exists.';
        }
    }
}

$pageTitle = 'Add Staff User';
$actionButtonHtml = '<a href="user.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add Staff User</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Staff member name" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" placeholder="staff@medcare.local" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save User</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
