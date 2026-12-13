<?php
$pageTitle = 'Health Blog Posts';
$actionButtonHtml = '<a href="addblog.php" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Blog Post</a>';
require_once __DIR__ . '/includes/layout_top.php';

$blogs = db_fetch_all(
    'SELECT b.bid, b.thumbnail, b.date, b.title, b.author, b.shortdescription, c.name AS category_name
     FROM blog b
     LEFT JOIN blogcategory c ON b.blogid = c.blogid
     ORDER BY b.bid DESC'
);
?>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table id="dataTable" class="table table-hover table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Thumbnail</th>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($blogs as $row): ?>
            <?php $id = (int)$row['bid']; ?>
            <tr>
              <td>#<?= $id ?></td>
              <td><img src="uploads/thumbnail/<?= e($row['thumbnail'] ?: 'blog-preventive-cardiology.jpg') ?>" alt="<?= e($row['title']) ?>" class="portal-avatar"></td>
              <td>
                <div class="font-weight-semibold"><?= e($row['title']) ?></div>
                <small class="text-muted"><?= e(mb_strimwidth($row['shortdescription'], 0, 75, '...')) ?></small>
              </td>
              <td><span class="portal-badge portal-badge-active"><?= e($row['category_name'] ?? 'General') ?></span></td>
              <td><?= e($row['author']) ?></td>
              <td><?= e($row['date']) ?></td>
              <td class="text-nowrap">
                <a href="updateblog.php?update=<?= $id ?>" class="btn btn-xs btn-outline-primary">Edit</a>
                <form action="delblog.php" method="post" class="d-inline" onsubmit="return confirm('Delete this blog post?');">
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
