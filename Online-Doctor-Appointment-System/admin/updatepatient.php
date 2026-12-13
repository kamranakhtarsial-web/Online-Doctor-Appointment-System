<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$patient = db_fetch_one('SELECT * FROM patient WHERE patientid = ? LIMIT 1', 'i', [$updateId]);
if (!$patient) {
    set_flash('error', 'Patient record not found.');
    header('Location: patient.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $reason = trim((string)($_POST['reason'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $rawPassword = (string)($_POST['password'] ?? '');
    $status = (int)($_POST['status'] ?? 1) === 1 ? 1 : 0;

    if ($name === '' || $phone === '') {
        $error = 'Name and phone are required.';
    } else {
        $hash = hash_password_if_needed($rawPassword, $patient['password']);
        $emailVal = $email !== '' ? $email : null;
        db_exec(
            'UPDATE patient SET name = ?, email = ?, phone = ?, address = ?, reason = ?, username = ?, password = ?, status = ? WHERE patientid = ?',
            'sssssssii',
            [$name, $emailVal, $phone, $address, $reason, $username, $hash, $status, $updateId]
        );
        set_flash('success', 'Patient updated successfully.');
        header('Location: patient.php');
        exit;
    }
}

$pageTitle = 'Update Patient';
$actionButtonHtml = '<a href="patient.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Patients</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Patient</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Patient Name</label>
          <input type="text" name="name" class="form-control" value="<?= e($patient['name']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= e($patient['email'] ?? '') ?>">
        </div>
        <div class="col-md-6 form-group">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control" value="<?= e($patient['phone']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Address</label>
          <input type="text" name="address" class="form-control" value="<?= e($patient['address']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Reason for Visit</label>
          <input type="text" name="reason" class="form-control" value="<?= e($patient['reason']) ?>">
        </div>
        <div class="col-md-6 form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" value="<?= e($patient['username']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
          <input type="password" name="password" class="form-control" placeholder="Leave blank to keep unchanged">
        </div>
        <div class="col-md-6 form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="1" <?= (int)$patient['status'] === 1 ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= (int)$patient['status'] === 0 ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Patient</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
