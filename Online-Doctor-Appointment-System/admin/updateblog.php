<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

$updateId = (int)($_REQUEST['update'] ?? 0);
$post = db_fetch_one('SELECT * FROM blog WHERE bid = ? LIMIT 1', 'i', [$updateId]);
if (!$post) {
    set_flash('error', 'Blog post not found.');
    header('Location: blog.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();
    $title = trim((string)($_POST['title'] ?? ''));
    $author = trim((string)($_POST['author'] ?? ''));
    $date = trim((string)($_POST['date'] ?? ''));
    $short = trim((string)($_POST['short'] ?? ''));
    $long = trim((string)($_POST['long'] ?? ''));
    $blogCat = (int)($_POST['blog'] ?? 0) ?: null;

    $upload = handle_image_upload('thumbnail', __DIR__ . '/uploads/thumbnail', $post['thumbnail']);
    if (!$upload['ok']) {
        $error = $upload['error'];
    } elseif ($title === '' || $author === '' || $date === '' || $short === '') {
        $error = 'Title, author, date, and summary are required.';
    } else {
        db_exec(
            'UPDATE blog SET thumbnail = ?, date = ?, title = ?, author = ?, shortdescription = ?, longdescription = ?, blogid = ? WHERE bid = ?',
            'ssssssii',
            [$upload['filename'], $date, $title, $author, $short, $long, $blogCat, $updateId]
        );
        set_flash('success', 'Blog post updated.');
        header('Location: blog.php');
        exit;
    }
}

$categories = db_fetch_all('SELECT blogid, name FROM blogcategory ORDER BY name');
$pageTitle = 'Update Blog Post';
$actionButtonHtml = '<a href="blog.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Back to Blog</a>';
require_once __DIR__ . '/includes/layout_top.php';
?>
<div class="card card-primary">
  <div class="card-header"><h3 class="card-title">Edit Article #<?= (int)$post['bid'] ?></h3></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="card-body">
      <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <div class="row">
        <div class="col-md-6 form-group">
          <label>Title</label>
          <input type="text" name="title" class="form-control" value="<?= e($post['title']) ?>" required>
        </div>
        <div class="col-md-3 form-group">
          <label>Author</label>
          <input type="text" name="author" class="form-control" value="<?= e($post['author']) ?>" required>
        </div>
        <div class="col-md-3 form-group">
          <label>Publish Date</label>
          <input type="date" name="date" class="form-control" value="<?= e($post['date']) ?>" required>
        </div>
        <div class="col-md-6 form-group">
          <label>Category</label>
          <select name="blog" class="form-control">
            <option value="">Select Category</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int)$c['blogid'] ?>" <?= (int)$post['blogid'] === (int)$c['blogid'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 form-group">
          <label>Thumbnail <small class="text-muted">(current: <?= e($post['thumbnail']) ?>)</small></label>
          <div class="custom-file">
            <input type="file" name="thumbnail" class="custom-file-input" id="blogThumb" accept="image/*">
            <label class="custom-file-label" for="blogThumb">Choose new image (optional)</label>
          </div>
        </div>
        <div class="col-12 form-group">
          <label>Short Description</label>
          <textarea name="short" class="form-control" rows="2" required><?= e($post['shortdescription']) ?></textarea>
        </div>
        <div class="col-12 form-group">
          <label>Full Content</label>
          <textarea name="long" class="form-control" rows="5"><?= e($post['longdescription']) ?></textarea>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="submit" class="btn btn-primary">Update Post</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/includes/layout_bottom.php'; ?>
