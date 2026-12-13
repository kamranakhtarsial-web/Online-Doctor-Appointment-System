<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$detailId = (int)($_REQUEST['detail'] ?? 0);
$doc = db_fetch_one(
    'SELECT d.doctorid, d.name AS dname, d.email AS demail, d.image AS dimage, d.address AS daddress,
            d.phone AS dphone, d.status, d.username, s.name AS sname, h.name AS hname, c.name AS cname
     FROM doctor d
     LEFT JOIN specialize s ON d.specializeid = s.specializeid
     LEFT JOIN hospital h ON d.hospitalid = h.hospitalid
     LEFT JOIN city c ON d.cityid = c.cityid
     WHERE d.doctorid = ? LIMIT 1',
    'i',
    [$detailId]
);

$pageTitle = 'Doctor Profile';
$actionButtonHtml = '<a href="doctor.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Doctors</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card">
  <div class="card-body">
    <?php if (!$doc): ?>
      <div class="alert alert-warning mb-0">Doctor record not found.</div>
    <?php else: ?>
      <div class="row align-items-center">
        <div class="col-md-3 text-center mb-3 mb-md-0">
          <img src="uploads/doctor/<?= e($doc['dimage'] ?: 'dr-sarah-mitchell.jpg') ?>" alt="<?= e($doc['dname']) ?>" class="img-fluid rounded shadow-sm" style="max-height:240px;object-fit:cover;object-position:top;">
        </div>
        <div class="col-md-9">
          <h3 class="font-weight-bold mb-1"><?= e($doc['dname']) ?></h3>
          <p class="text-info font-weight-semibold mb-3"><?= e($doc['sname'] ?? 'General Practice') ?></p>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <tr><th>Doctor ID</th><td>#<?= (int)$doc['doctorid'] ?></td><th>Username</th><td><?= e($doc['username']) ?></td></tr>
              <tr><th>Email</th><td><?= e($doc['demail']) ?></td><th>Phone</th><td><?= e($doc['dphone']) ?></td></tr>
              <tr><th>Hospital</th><td><?= e($doc['hname'] ?? '—') ?></td><th>City</th><td><?= e($doc['cname'] ?? '—') ?></td></tr>
              <tr><th>Address</th><td><?= e($doc['daddress']) ?></td><th>Status</th><td><?= (int)$doc['status'] === 1 ? 'Available' : 'Unavailable' ?></td></tr>
            </table>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
