<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $doctor = (int)($_POST['doctor'] ?? 0) ?: null;
    $specialize = (int)($_POST['specialize'] ?? 0) ?: null;
    $patient = trim((string)($_POST['patient'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $time = trim((string)($_POST['time'] ?? ''));
    $date = trim((string)($_POST['date'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'Confirmed'));

    if ($patient === '' || $phone === '' || $date === '' || $time === '' || !$doctor) {
        $error = 'Doctor, patient name, phone, date, and time are required.';
    } else {
        db_exec(
            'INSERT INTO appointment (doctorid, patientname, patientphone, time, date, specializeid, status) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'issssis',
            [$doctor, $patient, $phone, $time, $date, $specialize, $status]
        );
        set_flash('success', 'Appointment created.');
        header('Location: appointment.php');
        exit;
    }
}

$doctors = db_fetch_all('SELECT doctorid, name FROM doctor ORDER BY name');
$specializations = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name');

$pageTitle = 'Add Appointment';
$actionButtonHtml = '<a href="appointment.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Appointments</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Schedule Appointment</h3></div>
  <form method="post">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Doctor</label>
          <select name="doctor" class="form-control" required>
            <option value="">Select Doctor</option>
            <?php foreach ($doctors as $d): ?>
              <option value="<?= (int)$d['doctorid'] ?>"><?= e($d['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Department</label>
          <select name="specialize" class="form-control">
            <option value="">Select Department</option>
            <?php foreach ($specializations as $sp): ?>
              <option value="<?= (int)$sp['specializeid'] ?>"><?= e($sp['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Patient Name</label>
          <input type="text" name="patient" class="form-control" placeholder="Patient full name" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Patient Phone</label>
          <input type="text" name="phone" class="form-control" placeholder="+92 300 0000000" required>
        </div>
        <div class="col-md-4 form-group">
          <label>Date</label>
          <input type="date" name="date" class="form-control" required>
        </div>
        <div class="col-md-4 form-group">
          <label>Time</label>
          <input type="text" name="time" class="form-control" placeholder="e.g. 10:30 AM" required>
        </div>
        <div class="col-md-4 form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="Confirmed">Confirmed</option>
            <option value="Pending">Pending</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Save Appointment</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
