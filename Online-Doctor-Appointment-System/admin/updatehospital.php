<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$hospital = db_fetch_one('SELECT * FROM hospital WHERE hospitalid = ? LIMIT 1', 'i', [$updateId]);
if (!$hospital) {
    set_flash('error', 'Hospital not found.');
    header('Location: hospital.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $status = (int)($_POST['status'] ?? 1) === 1 ? 1 : 0;

    $upload = handle_image_upload('logo', __DIR__ . '/uploads/hospital', $hospital['logo']);
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $phone === '' || $address === '') {
        $error = 'Hospital name, phone, and address are required.';
    } else {
        db_exec(
            'UPDATE hospital SET name = ?, phone = ?, address = ?, logo = ?, status = ? WHERE hospitalid = ?',
            'ssssii',
            [$name, $phone, $address, $upload['filename'], $status, $updateId]
        );
        set_flash('success', 'Hospital updated successfully.');
        header('Location: hospital.php');
        exit;
    }
}

$pageTitle = 'Update Hospital';
$actionButtonHtml = '<a href="hospital.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Hospitals</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Hospital</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Hospital Name</label>
          <input type="text" name="name" class="form-control" value="<?= e($hospital['name']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Phone Number</label>
          <input type="text" name="phone" class="form-control" value="<?= e($hospital['phone']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Address</label>
          <input type="text" name="address" class="form-control" value="<?= e($hospital['address']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Status</label>
          <select class="form-control" name="status">
            <option value="1" <?= (int)$hospital['status'] === 1 ? 'selected' : '' ?>>Active</option>
            <option value="0" <?= (int)$hospital['status'] === 0 ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Hospital Photo / Logo <small class="text-muted">(current: <?= e($hospital['logo']) ?>)</small></label>
          <div class="custom-file">
            <input type="file" name="logo" class="custom-file-input" id="hospLogo" accept="image/*">
            <label class="custom-file-label" for="hospLogo">Choose new image (optional)</label>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Hospital</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
