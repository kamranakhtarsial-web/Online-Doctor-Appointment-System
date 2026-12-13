<?php
$pageTitle = 'Cities';
$actionButtonHtml = '<a href="addcity.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add City</a>';
require_once __DIR__ . '/includes/layout_top.php';

$cities = db_fetch_all('SELECT * FROM city ORDER BY cityid DESC');
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>City Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cities as $row): ?>
            <?php $id = (int)$row['cityid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td class="text-nowrap">
                <a href="updatecity.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delcity.php" method="post" class="d-inline" onsubmit="return confirm('Delete this city?');">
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
