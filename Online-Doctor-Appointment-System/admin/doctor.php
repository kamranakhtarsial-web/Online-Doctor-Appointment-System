<?php
$pageTitle = 'Doctors';
$actionButtonHtml = '<a href="adddoctor.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Doctor</a>';
require_once __DIR__ . '/includes/layout_top.php';

$doctors = db_fetch_all(
    'SELECT d.doctorid, d.name AS dname, d.email AS demail, d.image, d.phone AS dphone, d.status,
            s.name AS sname, h.name AS hname, c.name AS cname
     FROM doctor d
     LEFT JOIN specialize s ON d.specializeid = s.specializeid
     LEFT JOIN hospital h ON d.hospitalid = h.hospitalid
     LEFT JOIN city c ON d.cityid = c.cityid
     ORDER BY d.doctorid DESC'
);
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Hospital / City</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($doctors as $row): ?>
            <?php $id = (int)$row['doctorid']; ?>
            <tr>
              <td><img src="uploads/doctor/<?= e($row['image'] ?: 'dr-sarah-mitchell.jpg') ?>" alt="<?= e($row['dname']) ?>" class="portal-avatar"></td>
              <td class="font-weight-semibold"><?= e($row['dname']) ?></td>
              <td><?= e($row['demail']) ?></td>
              <td><?= e($row['sname'] ?? 'Unassigned') ?></td>
              <td><?= e($row['hname'] ?? '—') ?><br><small class="text-muted"><?= e($row['cname'] ?? '—') ?></small></td>
              <td><?= e($row['dphone']) ?></td>
              <td>
                <span class="portal-badge <?= (int)$row['status'] === 1 ? 'portal-badge-active' : 'portal-badge-inactive' ?>">
                  <?= (int)$row['status'] === 1 ? 'Available' : 'Unavailable' ?>
                </span>
              </td>
              <td class="text-nowrap">
                <a href="detail.php?detail=<?= $id ?>" class="btn btn-xs btn-outline-info">Details</a>
                <a href="updatedoctor.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="deldoctor.php" method="post" class="d-inline" onsubmit="return confirm('Delete this doctor?');">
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
