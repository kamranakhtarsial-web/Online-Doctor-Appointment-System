<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $reason = trim((string)($_POST['reason'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $status = (int)($_POST['status'] ?? 1) === 1 ? 1 : 0;

    if ($name === '' || $phone === '' || $password === '') {
        $error = 'Name, phone, and password are required.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $emailVal = $email !== '' ? $email : null;
        try {
            db_exec(
                'INSERT INTO patient (name, email, phone, address, reason, username, password, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                'sssssssi',
                [$name, $emailVal, $phone, $address, $reason, $username, $hash, $status]
            );
            set_flash('success', 'Patient added successfully.');
            header('Location: patient.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = 'Unable to add patient (email may already exist).';
        }
    }
}

$pageTitle = 'Add Patient';
$actionButtonHtml = '<a href="patient.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Patients</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add Patient</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Patient Name</label>
          <input type="text" name="name" class="form-control" placeholder="Full name" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" placeholder="patient@example.com">
        </div>
        <div class="col-md-6 form-group">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control" placeholder="+92 300 0000000" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Address</label>
          <input type="text" name="address" class="form-control" placeholder="Home address" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Reason for Visit</label>
          <input type="text" name="reason" class="form-control" placeholder="Consultation reason">
        </div>
        <div class="col-md-6 form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Patient</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
