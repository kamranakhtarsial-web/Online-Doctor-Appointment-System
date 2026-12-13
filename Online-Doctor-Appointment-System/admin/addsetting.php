<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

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

    $upload = handle_image_upload('logo', __DIR__ . '/uploads/setting', '');
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($name === '' || $phone === '' || $email === '' || $address === '') {
        $error = 'Clinic name, phone, email, and address are required.';
    } else {
        db_exec(
            'INSERT INTO setting (phone, email, logo, name, facebook, linkdin, google, insta, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'sssssssss',
            [$phone, $email, $upload['filename'], $name, $facebook, $linkdin, $google, $insta, $address]
        );
        set_flash('success', 'Settings saved.');
        header('Location: setting.php');
        exit;
    }
}

$pageTitle = 'Add Site Setting';
$actionButtonHtml = '<a href="setting.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Add Site Setting</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group"><label>Clinic Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-6 form-group"><label>Phone</label><input type="text" name="phone" class="form-control" required></div>
        <div class="col-md-6 form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6 form-group"><label>Address</label><input type="text" name="address" class="form-control" required></div>
        <div class="col-md-6 form-group"><label>Facebook URL</label><input type="text" name="facebook" class="form-control"></div>
        <div class="col-md-6 form-group"><label>LinkedIn URL</label><input type="text" name="linkdin" class="form-control"></div>
        <div class="col-md-6 form-group"><label>Website / Google URL</label><input type="text" name="google" class="form-control"></div>
        <div class="col-md-6 form-group"><label>Instagram URL</label><input type="text" name="insta" class="form-control"></div>
        <div class="col-md-6 form-group">
          <label>Logo Image</label>
          <div class="custom-file">
            <input type="file" name="logo" class="custom-file-input" id="setLogo" accept="image/*">
            <label class="custom-file-label" for="setLogo">Choose logo</label>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Setting</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
