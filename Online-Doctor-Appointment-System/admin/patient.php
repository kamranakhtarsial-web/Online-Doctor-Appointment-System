<?php
$pageTitle = 'Patients';
$actionButtonHtml = '<a href="addpatient.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Patient</a>';
require_once __DIR__ . '/includes/layout_top.php';

$patients = db_fetch_all('SELECT patientid, name, email, phone, address, reason, username, status FROM patient ORDER BY patientid DESC');
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email / Username</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($patients as $row): ?>
            <?php $id = (int)$row['patientid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td><?= e($row['email'] ?: '—') ?><br><small class="text-muted"><?= e($row['username']) ?></small></td>
              <td><?= e($row['phone']) ?></td>
              <td><?= e($row['address']) ?></td>
              <td><?= e($row['reason']) ?></td>
              <td>
                <span class="portal-badge <?= (int)$row['status'] === 1 ? 'portal-badge-active' : 'portal-badge-inactive' ?>">
                  <?= (int)$row['status'] === 1 ? 'Active' : 'Inactive' ?>
                </span>
              </td>
              <td class="text-nowrap">
                <a href="updatepatient.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delpatient.php" method="post" class="d-inline" onsubmit="return confirm('Delete this patient?');">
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
