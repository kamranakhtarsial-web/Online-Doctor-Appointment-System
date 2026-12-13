<?php
$pageTitle = 'Staff Users';
$actionButtonHtml = '<a href="adduser.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add User</a>';
require_once __DIR__ . '/includes/layout_top.php';

$users = db_fetch_all('SELECT userid, name, email FROM user ORDER BY userid DESC');
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $row): ?>
            <?php $id = (int)$row['userid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td><?= e($row['email']) ?></td>
              <td class="text-nowrap">
                <a href="updateuser.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="deluser.php" method="post" class="d-inline" onsubmit="return confirm('Delete this user?');">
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
