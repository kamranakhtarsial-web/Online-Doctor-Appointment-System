<?php
$pageTitle = 'Appointments';
$actionButtonHtml = '<a href="addappointment.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Appointment</a>';
require_once __DIR__ . '/includes/layout_top.php';

$appointments = db_fetch_all(
    'SELECT a.appointid, a.date, a.time, a.patientname, a.patientphone, a.status,
            d.name AS dname, s.name AS sname
     FROM appointment a
     LEFT JOIN doctor d ON a.doctorid = d.doctorid
     LEFT JOIN specialize s ON a.specializeid = s.specializeid
     ORDER BY a.appointid DESC'
);
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Time</th>
            <th>Department</th>
            <th>Doctor</th>
            <th>Patient</th>
            <th>Patient Phone</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($appointments as $row): ?>
            <?php
              $id = (int)$row['appointid'];
              $st = $row['status'] ?: 'Pending';
              $badge = $st === 'Confirmed' ? 'portal-badge-active' : ($st === 'Cancelled' ? 'portal-badge-inactive' : 'portal-badge-pending');
            ?>
            <tr>
              <td>#<?= $id ?></td>
              <td><?= e($row['date']) ?></td>
              <td><?= e($row['time']) ?></td>
              <td><?= e($row['sname'] ?? '—') ?></td>
              <td><?= e($row['dname'] ?? '—') ?></td>
              <td class="font-weight-semibold"><?= e($row['patientname']) ?></td>
              <td><?= e($row['patientphone']) ?></td>
              <td><span class="portal-badge <?= $badge ?>"><?= e($st) ?></span></td>
              <td class="text-nowrap">
                <a href="updateappoint.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delappoint.php" method="post" class="d-inline" onsubmit="return confirm('Delete this appointment?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="delete" value="<?= $id ?>">
                  <button type="submit" class="btn btn-xs btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
