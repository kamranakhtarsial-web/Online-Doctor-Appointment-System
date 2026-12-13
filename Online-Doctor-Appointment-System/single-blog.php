<?php
$pageTitle = 'Article Details — MedCare Clinic';
include __DIR__ . '/header.php';

$blogId = (int)($_GET['blogid'] ?? 0);
$post = db_fetch_one(
    'SELECT b.*, c.name AS cat_name
     FROM blog b
     LEFT JOIN blogcategory c ON b.blogid = c.blogid
     WHERE b.bid = ? LIMIT 1',
    'i',
    [$blogId]
);

$categories = db_fetch_all(
    'SELECT c.blogid, c.name, COUNT(b.bid) AS post_count
     FROM blogcategory c
     LEFT JOIN blog b ON b.blogid = c.blogid
     GROUP BY c.blogid, c.name
     ORDER BY c.name ASC'
);
$recentPosts = db_fetch_all('SELECT bid, title, date, thumbnail FROM blog ORDER BY bid DESC LIMIT 4');
?>

<section class="mc-page-banner">
  <div class="container">
    <h1><?= $post ? e($post['title']) : 'Article Not Found' ?></h1>
    <div class="mc-breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <a href="blog.php">Blog</a> <span>/</span> <span>Details</span>
    </div>
  </div>
</section>

<section class="mc-section">
  <div class="container">
    <div class="mc-blog-layout">
      <div>
        <?php if (!$post): ?>
          <div class="mc-empty">
            <h3>Article Not Found</h3>
            <p>The requested health article could not be located.</p>
            <a href="blog.php" class="mc-btn mc-btn-primary">Back to Health Blog</a>
          </div>
        <?php else: ?>
          <article class="mc-card">
            <div class="mc-dept-media" style="height:340px;">
              <img src="admin/uploads/thumbnail/<?= e($post['thumbnail'] ?: 'blog-preventive-cardiology.jpg') ?>" alt="<?= e($post['title']) ?>">
            </div>
            <div class="mc-card-body" style="padding:30px;">
              <div class="d-flex flex-wrap align-items-center mb-3" style="gap:12px;">
                <span class="mc-badge"><?= e($post['cat_name'] ?? 'Health') ?></span>
                <small><i class="fa fa-calendar"></i> <?= e($post['date']) ?></small>
                <small><i class="fa fa-user-md"></i> <?= e($post['author']) ?></small>
              </div>
              <h2 style="font-size:1.75rem;margin-bottom:14px;"><?= e($post['title']) ?></h2>
              <p style="font-size:1.04rem;font-weight:500;color:#0F172A;"><?= e($post['shortdescription']) ?></p>
              <div style="background:#F8FAFC;border-left:4px solid #0D9488;padding:18px 20px;border-radius:10px;margin:18px 0;">
                <?= nl2br(e($post['longdescription'])) ?>
              </div>
              <div class="mt-3">
                <a href="blog.php" class="mc-btn mc-btn-outline">&larr; Back to All Articles</a>
              </div>
            </div>
          </article>
        <?php endif; ?>
      </div>

      <aside class="mc-blog-sidebar">
        <div class="mc-widget">
          <h4>Search Articles</h4>
          <form method="get" action="blog.php">
            <div class="d-flex" style="gap:8px;">
              <input type="text" name="q" class="mc-input" placeholder="Search keyword...">
              <button type="submit" class="mc-btn mc-btn-primary" style="padding:0 16px;" aria-label="Search"><i class="fa fa-search"></i></button>
            </div>
          </form>
        </div>

        <div class="mc-widget">
          <h4>Categories</h4>
          <ul class="mc-cat-list">
            <?php foreach ($categories as $cat): ?>
              <li>
                <a href="blog.php?cat=<?= (int)$cat['blogid'] ?>">
                  <span><?= e($cat['name']) ?></span>
                  <span>(<?= (int)$cat['post_count'] ?>)</span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="mc-widget">
          <h4>Recent Articles</h4>
          <div style="display:flex;flex-direction:column;gap:14px;">
            <?php foreach ($recentPosts as $rp): ?>
              <a href="single-blog.php?blogid=<?= (int)$rp['bid'] ?>" class="d-flex align-items-center" style="gap:12px;color:inherit;">
                <img src="admin/uploads/thumbnail/<?= e($rp['thumbnail'] ?: 'blog-preventive-cardiology.jpg') ?>" alt="<?= e($rp['title']) ?>" style="width:68px;height:52px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                <div>
                  <div style="font-weight:600;font-size:0.9rem;line-height:1.3;"><?= e($rp['title']) ?></div>
                  <small style="color:#64748B;"><?= e($rp['date']) ?></small>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
