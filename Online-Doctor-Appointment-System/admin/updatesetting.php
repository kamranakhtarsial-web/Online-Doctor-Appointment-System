<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$setting = db_fetch_one('SELECT * FROM setting WHERE sid = ? LIMIT 1', 'i', [$updateId]);
if (!$setting) {
    set_flash('error', 'Setting not found.');
    header('Location: setting.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $facebook = trim((string)($_POST['facebook'] ?? ''));
    $linkdin = trim((string)($_POST['linkdin'] ?? ''));
    $google = trim((string)($_POST['google'] ?? ''));
    $insta = trim((string)($_POST['insta'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));

    $upload = handle_image_upload('logo', __DIR__ . '/uploads/setting', $setting['logo']);
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $phone === '' || $email === '' || $address === '') {
        $error = 'Clinic name, phone, email, and address are required.';
    } else {
        db_exec(
            'UPDATE setting SET phone = ?, email = ?, logo = ?, name = ?, facebook = ?, linkdin = ?, google = ?, insta = ?, address = ? WHERE sid = ?',
            'sssssssssi',
            [$phone, $email, $upload['filename'], $name, $facebook, $linkdin, $google, $insta, $address, $updateId]
        );
        set_flash('success', 'Settings updated.');
        header('Location: setting.php');
        exit;
    }
}

$pageTitle = 'Update Site Setting';
$actionButtonHtml = '<a href="setting.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Site Setting</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group"><label>Clinic Name</label><input type="text" name="name" class="form-control" value="<?= e($setting['name']) ?>" required></div>
        <div class="col-md-6 form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?= e($setting['phone']) ?>" required></div>
        <div class="col-md-6 form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($setting['email']) ?>" required></div>
        <div class="col-md-6 form-group"><label>Address</label><input type="text" name="address" class="form-control" value="<?= e($setting['address']) ?>" required></div>
        <div class="col-md-6 form-group"><label>Facebook URL</label><input type="text" name="facebook" class="form-control" value="<?= e($setting['facebook']) ?>"></div>
        <div class="col-md-6 form-group"><label>LinkedIn URL</label><input type="text" name="linkdin" class="form-control" value="<?= e($setting['linkdin']) ?>"></div>
        <div class="col-md-6 form-group"><label>Website / Google URL</label><input type="text" name="google" class="form-control" value="<?= e($setting['google']) ?>"></div>
        <div class="col-md-6 form-group"><label>Instagram URL</label><input type="text" name="insta" class="form-control" value="<?= e($setting['insta']) ?>"></div>
        <div class="col-md-6 form-group">
          <label>Logo Image <small class="text-muted">(current: <?= e($setting['logo']) ?>)</small></label>
          <div class="custom-file">
            <input type="file" name="logo" class="custom-file-input" id="setLogo" accept="image/*">
            <label class="custom-file-label" for="setLogo">Choose new logo (optional)</label>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Setting</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
