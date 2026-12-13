<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $title = trim((string)($_POST['title'] ?? ''));
    $author = trim((string)($_POST['author'] ?? ''));
    $date = trim((string)($_POST['date'] ?? ''));
    $short = trim((string)($_POST['short'] ?? ''));
    $long = trim((string)($_POST['long'] ?? ''));
    $blogCat = (int)($_POST['blog'] ?? 0) ?: null;

    $upload = handle_image_upload('thumbnail', __DIR__ . '/uploads/thumbnail', '');
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($title === '' || $author === '' || $date === '' || $short === '') {
        $error = 'Title, author, date, and summary are required.';
    } else {
        db_exec(
            'INSERT INTO blog (thumbnail, date, title, author, shortdescription, longdescription, blogid) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'ssssssi',
            [$upload['filename'], $date, $title, $author, $short, $long, $blogCat]
        );
        set_flash('success', 'Blog post published.');
        header('Location: blog.php');
        exit;
    }
}

$categories = db_fetch_all('SELECT blogid, name FROM blogcategory ORDER BY name');
$pageTitle = 'Add Blog Post';
$actionButtonHtml = '<a href="blog.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Blog</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Publish Health Article</h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Title</label>
          <input type="text" name="title" class="form-control" placeholder="Article title" required>
        </div>
        <div class="col-md-3 form-group">
          <label>Author</label>
          <input type="text" name="author" class="form-control" placeholder="e.g. Dr. Sarah Mitchell" required>
        </div>
        <div class="col-md-3 form-group">
          <label>Publish Date</label>
          <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Category</label>
          <select name="blog" class="form-control">
            <option value="">Select Category</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int)$c['blogid'] ?>"><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Thumbnail Image</label>
          <div class="custom-file">
            <input type="file" name="thumbnail" class="custom-file-input" id="blogThumb" accept="image/*">
            <label class="custom-file-label" for="blogThumb">Choose thumbnail</label>
          </div>
        </div>
        <div class="col-12 form-group">
          <label>Short Description</label>
          <textarea name="short" class="form-control" rows="2" placeholder="Brief summary" required></textarea>
        </div>
        <div class="col-12 form-group">
          <label>Full Content</label>
          <textarea name="long" class="form-control" rows="5" placeholder="Detailed article text"></textarea>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Publish Post</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
