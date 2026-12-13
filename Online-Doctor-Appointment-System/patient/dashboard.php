<?php
require_once __DIR__ . '/../config/auth.php';
$patientSession = require_patient();

$patientId = $patientSession['id'];
$patient = db_fetch_one('SELECT * FROM patient WHERE patientid = ? LIMIT 1', 'i', [$patientId]);
if (!$patient) {
    header('Location: logout.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'book') {
        $doctorId = (int)($_POST['doctor'] ?? 0);
        $specId = (int)($_POST['specialize'] ?? 0) ?: null;
        $date = trim((string)($_POST['date'] ?? ''));
        $time = trim((string)($_POST['time'] ?? ''));

        if ($doctorId <= 0 || $date === '' || $time === '') {
            set_flash('error', 'Please select a doctor, date, and preferred time.');
        } else {
            if ($specId === null) {
                $dRow = db_fetch_one('SELECT specializeid FROM doctor WHERE doctorid = ? LIMIT 1', 'i', [$doctorId]);
                $specId = $dRow ? (int)$dRow['specializeid'] : null;
            }
            db_exec(
                'INSERT INTO appointment (doctorid, patientid, patientname, patientphone, time, date, specializeid, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                'iissssis',
                [$doctorId, $patientId, $patient['name'], $patient['phone'], $time, $date, $specId, 'Pending']
            );
            set_flash('success', 'Your appointment request has been submitted.');
            header('Location: dashboard.php');
            exit;
        }
    } elseif ($action === 'cancel') {
        $apptId = (int)($_POST['appointid'] ?? 0);
        if ($apptId > 0) {
            $affected = db_exec(
                "UPDATE appointment SET status = 'Cancelled' WHERE appointid = ? AND (patientid = ? OR patientphone = ?) AND status = 'Pending'",
                'iis',
                [$apptId, $patientId, $patient['phone']]
            );
            if ($affected > 0) {
                set_flash('success', 'Pending appointment cancelled.');
            } else {
                set_flash('error', 'Only pending appointments belonging to your account can be cancelled.');
            }
            header('Location: dashboard.php');
            exit;
        }
    } elseif ($action === 'profile') {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $reason = trim((string)($_POST['reason'] ?? ''));
        $newPass = (string)($_POST['new_password'] ?? '');

        if ($name === '' || $phone === '') {
            set_flash('error', 'Name and phone number are required.');
        } else {
            $hash = hash_password_if_needed($newPass, $patient['password']);
            $emailVal = $email !== '' ? $email : null;
            db_exec(
                'UPDATE patient SET name = ?, email = ?, phone = ?, address = ?, reason = ?, password = ? WHERE patientid = ?',
                'ssssssi',
                [$name, $emailVal, $phone, $address, $reason, $hash, $patientId]
            );
            $_SESSION['patient_name'] = $name;
            $_SESSION['patient_phone'] = $phone;
            if ($email !== '') {
                $_SESSION['patient_email'] = $email;
            }
            set_flash('success', 'Profile updated successfully.');
            header('Location: dashboard.php');
            exit;
        }
    }
}

$appointments = db_fetch_all(
    'SELECT a.appointid, a.date, a.time, a.status, d.name AS doctor_name, s.name AS dept_name, h.name AS hospital_name
     FROM appointment a
     LEFT JOIN doctor d ON a.doctorid = d.doctorid
     LEFT JOIN specialize s ON a.specializeid = s.specializeid
     LEFT JOIN hospital h ON d.hospitalid = h.hospitalid
     WHERE a.patientid = ? OR a.patientphone = ?
     ORDER BY a.date DESC, a.appointid DESC',
    'is',
    [$patientId, $patient['phone']]
);

$totalCount = count($appointments);
$confirmedCount = count(array_filter($appointments, fn($r) => ($r['status'] ?? '') === 'Confirmed'));
$pendingCount = count(array_filter($appointments, fn($r) => ($r['status'] ?? 'Pending') === 'Pending'));

$specializations = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name');
$doctors = db_fetch_all(
    'SELECT doctorid, name, specializeid FROM doctor WHERE status = 1 ORDER BY name'
);
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Patient Dashboard | MedCare Clinic</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="../admin/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../admin/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="../css/portal-theme.css">
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand-md navbar-light bg-white">
    <div class="container">
      <a href="../index.php" class="navbar-brand d-flex align-items-center">
        <img src="../img/favicon.png" alt="MedCare" style="height:32px;margin-right:10px;">
        <span class="brand-text font-weight-bold text-dark">MedCare Patient Portal</span>
      </a>
      <div class="ml-auto d-flex align-items-center" style="gap:10px;">
        <a href="../Doctors.php" class="btn btn-sm btn-outline-info d-none d-sm-inline-block"><i class="fas fa-search mr-1"></i> Find Doctors</a>
        <a href="logout.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
      </div>
    </div>
  </nav>

  <div class="content-wrapper py-4">
    <div class="container">
      <?php if ($flash): ?>
        <div id="portalToast" class="portal-toast portal-toast-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
          <i class="fas <?= $flash['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?> mr-2"></i>
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <div class="mb-4">
        <h1 class="h3 font-weight-bold mb-1">Welcome, <?= e($patient['name']) ?></h1>
        <p class="text-muted mb-0">Manage your appointments, book a specialist, and keep your contact details current.</p>
      </div>

      <div class="row mb-3">
        <div class="col-12 col-sm-4 mb-3">
          <div class="portal-kpi-card portal-kpi-navy">
            <div class="kpi-label">Total Appointments</div>
            <div class="kpi-value"><?= $totalCount ?></div>
          </div>
        </div>
        <div class="col-12 col-sm-4 mb-3">
          <div class="portal-kpi-card portal-kpi-teal">
            <div class="kpi-label">Confirmed Visits</div>
            <div class="kpi-value"><?= $confirmedCount ?></div>
          </div>
        </div>
        <div class="col-12 col-sm-4 mb-3">
          <div class="portal-kpi-card portal-kpi-cyan">
            <div class="kpi-label">Pending Requests</div>
            <div class="kpi-value"><?= $pendingCount ?></div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-8 mb-4">
          <div class="card mb-4">
            <div class="card-header bg-white border-bottom">
              <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-calendar-check text-info mr-2"></i>My Appointments</h3>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr>
                      <th>Doctor</th>
                      <th>Department</th>
                      <th>Date</th>
                      <th>Time</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($appointments)): ?>
                      <tr><td colspan="6" class="text-center text-muted py-4">You have not booked any appointments yet.</td></tr>
                    <?php else: ?>
                      <?php foreach ($appointments as $row): ?>
                        <?php
                          $st = $row['status'] ?: 'Pending';
                          $badge = $st === 'Confirmed' ? 'portal-badge-active' : ($st === 'Cancelled' ? 'portal-badge-inactive' : 'portal-badge-pending');
                        ?>
                        <tr>
                          <td>
                            <div class="font-weight-semibold"><?= e($row['doctor_name'] ?? 'Assigned Specialist') ?></div>
                            <small class="text-muted"><?= e($row['hospital_name'] ?? '') ?></small>
                          </td>
                          <td><?= e($row['dept_name'] ?? 'General') ?></td>
                          <td><?= e($row['date']) ?></td>
                          <td><?= e($row['time']) ?></td>
                          <td><span class="portal-badge <?= $badge ?>"><?= e($st) ?></span></td>
                          <td>
                            <?php if ($st === 'Pending'): ?>
                              <form method="post" class="d-inline" onsubmit="return confirm('Cancel this pending appointment?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="cancel">
                                <input type="hidden" name="appointid" value="<?= (int)$row['appointid'] ?>">
                                <button type="submit" class="btn btn-xs btn-outline-danger">Cancel</button>
                              </form>
                            <?php else: ?>
                              <span class="text-muted small">&mdash;</span>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Book a New Appointment</h3></div>
            <form method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="book">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label>Department</label>
                    <select name="specialize" id="patDept" class="form-control">
                      <option value="">All Departments</option>
                      <?php foreach ($specializations as $sp): ?>
                        <option value="<?= (int)$sp['specializeid'] ?>"><?= e($sp['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Doctor *</label>
                    <select name="doctor" id="patDoctor" class="form-control" required>
                      <option value="">Select Doctor</option>
                      <?php foreach ($doctors as $d): ?>
                        <option value="<?= (int)$d['doctorid'] ?>" data-specialize="<?= (int)$d['specializeid'] ?>"><?= e($d['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Preferred Date *</label>
                    <input type="date" name="date" class="form-control" min="<?= date('Y-m-d') ?>" required>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Preferred Time Slot *</label>
                    <select name="time" class="form-control" required>
                      <option value="09:30 AM">09:30 AM</option>
                      <option value="11:00 AM">11:00 AM</option>
                      <option value="02:00 PM">02:00 PM</option>
                      <option value="04:30 PM">04:30 PM</option>
                      <option value="06:00 PM">06:00 PM</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-calendar-plus mr-1"></i> Book Appointment</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-4 mb-4">
          <div class="card">
            <div class="card-header bg-white border-bottom">
              <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-user-edit text-info mr-2"></i>My Profile</h3>
            </div>
            <form method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="profile">
              <div class="card-body">
                <div class="form-group">
                  <label>Full Name</label>
                  <input type="text" name="name" class="form-control" value="<?= e($patient['name']) ?>" required>
                </div>
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" name="email" class="form-control" value="<?= e($patient['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                  <label>Phone</label>
                  <input type="text" name="phone" class="form-control" value="<?= e($patient['phone']) ?>" required>
                </div>
                <div class="form-group">
                  <label>Address</label>
                  <input type="text" name="address" class="form-control" value="<?= e($patient['address']) ?>">
                </div>
                <div class="form-group">
                  <label>Primary Health Reason</label>
                  <input type="text" name="reason" class="form-control" value="<?= e($patient['reason']) ?>">
                </div>
                <div class="form-group mb-0">
                  <label>New Password <small class="text-muted">(optional)</small></label>
                  <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep">
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-block">Save Profile</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="../admin/plugins/jquery/jquery.min.js"></script>
<script src="../admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var dept = document.getElementById('patDept');
  var doc = document.getElementById('patDoctor');
  if (dept && doc) {
    dept.addEventListener('change', function () {
      var val = dept.value;
      Array.from(doc.options).forEach(function (opt) {
        if (!opt.value) return;
        var match = !val || opt.getAttribute('data-specialize') === val;
        opt.hidden = !match;
        opt.disabled = !match;
      });
      if (doc.selectedOptions[0] && doc.selectedOptions[0].disabled) {
        doc.value = '';
      }
    });
  }
  var toast = document.getElementById('portalToast');
  if (toast) {
    setTimeout(function () { toast.style.opacity = '0'; setTimeout(function () { toast.remove(); }, 350); }, 4000);
  }
});
</script>
</body>
</html>
