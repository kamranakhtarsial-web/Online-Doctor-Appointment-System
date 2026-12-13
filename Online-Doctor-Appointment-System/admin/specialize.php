<?php
$pageTitle = 'Departments & Specializations';
$actionButtonHtml = '<a href="addspecialize.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Department</a>';
require_once __DIR__ . '/includes/layout_top.php';

$rows = db_fetch_all('SELECT * FROM specialize ORDER BY specializeid DESC');
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Department Name</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <?php $id = (int)$row['specializeid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td><img src="uploads/specialization/<?= e($row['image'] ?: 'dept-cardiology.jpg') ?>" alt="<?= e($row['name']) ?>" class="portal-avatar"></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td><?= e($row['description']) ?></td>
              <td class="text-nowrap">
                <a href="updatespecialize.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delspecialize.php" method="post" class="d-inline" onsubmit="return confirm('Delete this department?');">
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
