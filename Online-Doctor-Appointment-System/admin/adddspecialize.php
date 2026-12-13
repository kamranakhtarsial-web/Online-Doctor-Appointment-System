<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $doctorId = (int)($_POST['doctor'] ?? 0);
    $specializeId = (int)($_POST['specialize'] ?? 0);
    if ($doctorId <= 0 || $specializeId <= 0) {
        $error = 'Please choose both a doctor and a department.';
    } else {
        db_exec('INSERT INTO doctorspecialize (doctorid, specializeid) VALUES (?, ?)', 'ii', [$doctorId, $specializeId]);
        set_flash('success', 'Doctor specialization assigned.');
        header('Location: doctorspecialize.php');
        exit;
    }
}

$doctors = db_fetch_all('SELECT doctorid, name FROM doctor ORDER BY name');
$specializations = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name');

$pageTitle = 'Assign Doctor Specialization';
$actionButtonHtml = '<a href="doctorspecialize.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Assign Doctor Specialization</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="form-group">
        <label>Doctor</label>
        <select name="doctor" class="form-control" required>
          <option value="">Select Doctor</option>
          <?php foreach ($doctors as $d): ?>
            <option value="<?= (int)$d['doctorid'] ?>"><?= e($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Department / Specialization</label>
        <select name="specialize" class="form-control" required>
          <option value="">Select Specialization</option>
          <?php foreach ($specializations as $sp): ?>
            <option value="<?= (int)$sp['specializeid'] ?>"><?= e($sp['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Assignment</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
