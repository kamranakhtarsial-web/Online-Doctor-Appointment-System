<?php
require_once __DIR__ . '/../config/auth.php';
$doctorUser = require_doctor();

$updateId = (int)($_REQUEST['update'] ?? 0);
$appt = db_fetch_one('SELECT * FROM appointment WHERE appointid = ? AND doctorid = ? LIMIT 1', 'ii', [$updateId, $doctorUser['id']]);
if (!$appt) {
    set_flash('error', 'Appointment not found or access denied.');
    header('Location: appointment.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $specialize = (int)($_POST['specialize'] ?? 0) ?: null;
    $patient = trim((string)($_POST['patient'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $time = trim((string)($_POST['time'] ?? ''));
    $date = trim((string)($_POST['date'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'Confirmed'));

    if ($patient === '' || $phone === '' || $date === '' || $time === '') {
        $error = 'All appointment fields are required.';
    } else {
        db_exec(
            'UPDATE appointment SET patientname = ?, patientphone = ?, time = ?, date = ?, specializeid = ?, status = ? WHERE appointid = ? AND doctorid = ?',
            'ssssisii',
            [$patient, $phone, $time, $date, $specialize, $status, $updateId, $doctorUser['id']]
        );
        set_flash('success', 'Appointment updated.');
        header('Location: appointment.php');
        exit;
    }
}

$specializations = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name');
$pageTitle = 'Update Appointment';
$actionButtonHtml = '<a href="appointment.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Appointments</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Appointment #<?= (int)$appt['appointid'] ?></h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Department</label>
          <select name="specialize" class="form-control">
            <option value="">Select Department</option>
            <?php foreach ($specializations as $sp): ?>
              <option value="<?= (int)$sp['specializeid'] ?>" <?= (int)$appt['specializeid'] === (int)$sp['specializeid'] ? 'selected' : '' ?>><?= e($sp['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <?php foreach (['Pending', 'Confirmed', 'Completed', 'Cancelled'] as $st): ?>
              <option value="<?= $st ?>" <?= ($appt['status'] ?? 'Pending') === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Patient Name</label>
          <input type="text" name="patient" class="form-control" value="<?= e($appt['patientname']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Patient Phone</label>
          <input type="text" name="phone" class="form-control" value="<?= e($appt['patientphone']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Date</label>
          <input type="date" name="date" class="form-control" value="<?= e($appt['date']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Time</label>
          <input type="text" name="time" class="form-control" value="<?= e($appt['time']) ?>" required>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Appointment</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
