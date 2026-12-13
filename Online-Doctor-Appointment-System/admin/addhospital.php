<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $status = (int)($_POST['status'] ?? 1) === 1 ? 1 : 0;

    $upload = handle_image_upload('logo', __DIR__ . '/uploads/hospital', '');
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $phone === '' || $address === '') {
        $error = 'Hospital name, phone, and address are required.';
    } else {
        db_exec(
            'INSERT INTO hospital (name, phone, address, logo, status) VALUES (?, ?, ?, ?, ?)',
            'ssssi',
            [$name, $phone, $address, $upload['filename'], $status]
        );
        set_flash('success', 'Hospital added successfully.');
        header('Location: hospital.php');
        exit;
    }
}

$pageTitle = 'Add Hospital';
$actionButtonHtml = '<a href="hospital.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Hospitals</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add Hospital</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Hospital Name</label>
          <input type="text" name="name" class="form-control" placeholder="Hospital name" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Phone Number</label>
          <input type="text" name="phone" class="form-control" placeholder="+92 42 0000000" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Address</label>
          <input type="text" name="address" class="form-control" placeholder="Street & city" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Status</label>
          <select class="form-control" name="status">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Hospital Photo / Logo</label>
          <div class="custom-file">
            <input type="file" name="logo" class="custom-file-input" id="hospLogo" accept="image/*">
            <label class="custom-file-label" for="hospLogo">Choose file</label>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Hospital</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
