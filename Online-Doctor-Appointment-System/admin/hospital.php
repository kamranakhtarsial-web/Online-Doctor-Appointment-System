<?php
$pageTitle = 'Hospitals';
$actionButtonHtml = '<a href="addhospital.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Hospital</a>';
require_once __DIR__ . '/includes/layout_top.php';

$hospitals = db_fetch_all('SELECT * FROM hospital ORDER BY hospitalid DESC');
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Logo</th>
            <th>Hospital Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($hospitals as $row): ?>
            <?php $id = (int)$row['hospitalid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td><img src="uploads/hospital/<?= e($row['logo'] ?: 'hospital-medcare-central.jpg') ?>" alt="<?= e($row['name']) ?>" class="portal-avatar"></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td><?= e($row['phone']) ?></td>
              <td><?= e($row['address']) ?></td>
              <td>
                <span class="portal-badge <?= (int)$row['status'] === 1 ? 'portal-badge-active' : 'portal-badge-inactive' ?>">
                  <?= (int)$row['status'] === 1 ? 'Active' : 'Inactive' ?>
                </span>
              </td>
              <td class="text-nowrap">
                <a href="updatehospital.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delhospital.php" method="post" class="d-inline" onsubmit="return confirm('Delete this hospital?');">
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
