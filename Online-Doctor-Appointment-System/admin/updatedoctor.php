<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$doctor = db_fetch_one('SELECT * FROM doctor WHERE doctorid = ? LIMIT 1', 'i', [$updateId]);
if (!$doctor) {
    set_flash('error', 'Doctor record not found.');
    header('Location: doctor.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $specialize = (int)($_POST['specialize'] ?? 0) ?: null;
    $hospital = (int)($_POST['hospital'] ?? 0) ?: null;
    $city = (int)($_POST['city'] ?? 0) ?: null;
    $username = trim((string)($_POST['username'] ?? ''));
    $rawPassword = (string)($_POST['password'] ?? '');
    $status = (int)($_POST['status'] ?? 1) === 1 ? 1 : 0;

    $upload = handle_image_upload('image', __DIR__ . '/uploads/doctor', $doctor['image']);
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $email === '') {
        $error = 'Doctor name and email are required.';
    } else {
        $passwordHash = hash_password_if_needed($rawPassword, $doctor['password']);
        db_exec(
            'UPDATE doctor SET name = ?, email = ?, image = ?, address = ?, phone = ?, specializeid = ?, hospitalid = ?, cityid = ?, username = ?, password = ?, status = ?
             WHERE doctorid = ?',
            'sssssiiissii',
            [$name, $email, $upload['filename'], $address, $phone, $specialize, $hospital, $city, $username, $passwordHash, $status, $updateId]
        );
        set_flash('success', 'Doctor updated successfully.');
        header('Location: doctor.php');
        exit;
    }
}

$specializations = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name');
$hospitals = db_fetch_all('SELECT hospitalid, name FROM hospital ORDER BY name');
$cities = db_fetch_all('SELECT cityid, name FROM city ORDER BY name');

$pageTitle = 'Update Doctor';
$actionButtonHtml = '<a href="doctor.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Doctors</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Doctor Profile</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Doctor Name</label>
          <input type="text" name="name" class="form-control" value="<?= e($doctor['name']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= e($doctor['email']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control" value="<?= e($doctor['phone']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Address</label>
          <input type="text" name="address" class="form-control" value="<?= e($doctor['address']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" value="<?= e($doctor['username']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
          <input type="password" name="password" class="form-control" placeholder="Leave blank to keep unchanged">
        </div>
        <div class="col-md-3 form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="1" <?= (int)$doctor['status'] === 1 ? 'selected' : '' ?>>Available (Active)</option>
            <option value="0" <?= (int)$doctor['status'] === 0 ? 'selected' : '' ?>>Unavailable (Inactive)</option>
          </select>
        </div>
        <div class="col-md-3 form-group">
          <label>Department</label>
          <select name="specialize" class="form-control">
            <option value="">Select Department</option>
            <?php foreach ($specializations as $sp): ?>
              <option value="<?= (int)$sp['specializeid'] ?>" <?= (int)$doctor['specializeid'] === (int)$sp['specializeid'] ? 'selected' : '' ?>><?= e($sp['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 form-group">
          <label>Hospital</label>
          <select name="hospital" class="form-control">
            <option value="">Select Hospital</option>
            <?php foreach ($hospitals as $hp): ?>
              <option value="<?= (int)$hp['hospitalid'] ?>" <?= (int)$doctor['hospitalid'] === (int)$hp['hospitalid'] ? 'selected' : '' ?>><?= e($hp['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 form-group">
          <label>City</label>
          <select name="city" class="form-control">
            <option value="">Select City</option>
            <?php foreach ($cities as $ct): ?>
              <option value="<?= (int)$ct['cityid'] ?>" <?= (int)$doctor['cityid'] === (int)$ct['cityid'] ? 'selected' : '' ?>><?= e($ct['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Portrait Photo <small class="text-muted">(current: <?= e($doctor['image']) ?>)</small></label>
          <div class="custom-file">
            <input type="file" name="image" class="custom-file-input" id="docImage" accept="image/*">
            <label class="custom-file-label" for="docImage">Choose new image (optional)</label>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Doctor</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
