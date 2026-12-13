<?php
$pageTitle = 'Doctor Specializations';
$actionButtonHtml = '<a href="adddspecialize.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Assign Specialization</a>';
require_once __DIR__ . '/includes/layout_top.php';

$rows = db_fetch_all(
    'SELECT ds.dspecializeid, d.name AS dname, s.name AS sname
     FROM doctorspecialize ds
     INNER JOIN doctor d ON ds.doctorid = d.doctorid
     INNER JOIN specialize s ON ds.specializeid = s.specializeid
     ORDER BY ds.dspecializeid DESC'
);
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Doctor Name</th>
            <th>Department / Specialization</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <?php $id = (int)$row['dspecializeid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td class="font-weight-semibold"><?= e($row['dname']) ?></td>
              <td><span class="portal-badge portal-badge-active"><?= e($row['sname']) ?></span></td>
              <td class="text-nowrap">
                <a href="updatedspecialize.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="deldspecialize.php" method="post" class="d-inline" onsubmit="return confirm('Remove this assignment?');">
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
