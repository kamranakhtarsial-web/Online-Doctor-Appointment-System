<?php
$pageTitle = 'Patient Feedback';
require_once __DIR__ . '/includes/layout_top.php';

$feedbacks = db_fetch_all('SELECT * FROM feedback ORDER BY fid DESC');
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
            <th>Subject</th>
            <th>Message</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($feedbacks as $row): ?>
            <?php $id = (int)$row['fid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td class="font-weight-semibold"><?= e($row['name']) ?></td>
              <td><?= e($row['email']) ?></td>
              <td><?= e($row['subject']) ?></td>
              <td><?= e($row['feedback']) ?></td>
              <td>
                <form action="delfeedback.php" method="post" class="d-inline" onsubmit="return confirm('Delete this feedback message?');">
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
