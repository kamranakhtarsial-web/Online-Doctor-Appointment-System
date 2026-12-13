<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$item = db_fetch_one('SELECT * FROM doctorspecialize WHERE dspecializeid = ? LIMIT 1', 'i', [$updateId]);
if (!$item) {
    set_flash('error', 'Record not found.');
    header('Location: doctorspecialize.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $doctorId = (int)($_POST['doctor'] ?? 0);
    $specializeId = (int)($_POST['specialize'] ?? 0);
    if ($doctorId <= 0 || $specializeId <= 0) {
        $error = 'Please choose both a doctor and a department.';
    } else {
        db_exec('UPDATE doctorspecialize SET doctorid = ?, specializeid = ? WHERE dspecializeid = ?', 'iii', [$doctorId, $specializeId, $updateId]);
        set_flash('success', 'Specialization assignment updated.');
        header('Location: doctorspecialize.php');
        exit;
    }
}

$doctors = db_fetch_all('SELECT doctorid, name FROM doctor ORDER BY name');
$specializations = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name');

$pageTitle = 'Update Doctor Specialization';
$actionButtonHtml = '<a href="doctorspecialize.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Doctor Specialization</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Doctor</label>
        <select name="doctor" class="form-control" required>
          <?php foreach ($doctors as $d): ?>
            <option value="<?= (int)$d['doctorid'] ?>" <?= (int)$item['doctorid'] === (int)$d['doctorid'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Department / Specialization</label>
        <select name="specialize" class="form-control" required>
          <?php foreach ($specializations as $sp): ?>
            <option value="<?= (int)$sp['specializeid'] ?>" <?= (int)$item['specializeid'] === (int)$sp['specializeid'] ? 'selected' : '' ?>><?= e($sp['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Assignment</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
