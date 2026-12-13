<?php
$pageTitle = 'Site Settings';
$actionButtonHtml = '<a href="addsetting.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Setting</a>';
require_once __DIR__ . '/includes/layout_top.php';

$settings = db_fetch_all('SELECT * FROM setting ORDER BY sid DESC');
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Logo</th>
            <th>Clinic Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Address</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($settings as $row): ?>
            <?php $id = (int)$row['sid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td><img src="uploads/setting/<?= e($row['logo'] ?: 'medcare-logo.png') ?>" alt="<?= e($row['name']) ?>" class="portal-avatar" style="object-fit:contain;background:#fff;"></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td><?= e($row['phone']) ?></td>
              <td><?= e($row['email']) ?></td>
              <td><?= e($row['address']) ?></td>
              <td class="text-nowrap">
                <a href="updatesetting.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delsetting.php" method="post" class="d-inline" onsubmit="return confirm('Delete this setting row?');">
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
