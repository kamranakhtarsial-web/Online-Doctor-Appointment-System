<?php
$pageTitle = 'Health Blog — MedCare Clinic';
include __DIR__ . '/header.php';

$search = trim((string)($_GET['q'] ?? ''));
$catFilter = (int)($_GET['cat'] ?? 0);

$where = [];
$types = '';
$params = [];

if ($search !== '') {
    $where[] = '(b.title LIKE ? OR b.shortdescription LIKE ? OR b.author LIKE ?)';
    $like = '%' . $search . '%';
    $types .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($catFilter > 0) {
    $where[] = 'b.blogid = ?';
    $types .= 'i';
    $params[] = $catFilter;
}

$sql = 'SELECT b.bid, b.thumbnail, b.date, b.title, b.author, b.shortdescription, c.name AS cat_name
        FROM blog b
        LEFT JOIN blogcategory c ON b.blogid = c.blogid';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.bid DESC';

$posts = db_fetch_all($sql, $types, $params);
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
    <h1>Health &amp; Wellness Blog</h1>
    <div class="mc-breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Health Blog</span>
    </div>
  </div>
</section>

<section class="mc-section">
  <div class="container">
    <div class="mc-blog-layout">
      <div style="display:flex;flex-direction:column;gap:24px;">
        <?php if (empty($posts)): ?>
          <div class="mc-empty">
            <h3>No Articles Found</h3>
            <p>No blog posts matched your search criteria.</p>
            <a href="blog.php" class="mc-btn mc-btn-primary">View All Articles</a>
          </div>
        <?php else: ?>
          <?php foreach ($posts as $post): ?>
            <article class="mc-card">
              <div class="mc-dept-media" style="height:280px;">
                <img src="admin/uploads/thumbnail/<?= e($post['thumbnail'] ?: 'blog-preventive-cardiology.jpg') ?>" alt="<?= e($post['title']) ?>">
              </div>
              <div class="mc-card-body">
                <div class="d-flex flex-wrap align-items-center mb-2" style="gap:10px;">
                  <span class="mc-badge"><?= e($post['cat_name'] ?? 'General') ?></span>
                  <small><i class="fa fa-calendar"></i> <?= e($post['date']) ?></small>
                  <small><i class="fa fa-user-md"></i> <?= e($post['author']) ?></small>
                </div>
                <h2 style="font-size:1.45rem;margin-bottom:10px;">
                  <a href="single-blog.php?blogid=<?= (int)$post['bid'] ?>" style="color:inherit;"><?= e($post['title']) ?></a>
                </h2>
                <p><?= e($post['shortdescription']) ?></p>
                <a href="single-blog.php?blogid=<?= (int)$post['bid'] ?>" class="mc-btn mc-btn-primary" style="align-self:flex-start;">
                  Read Full Article &rarr;
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <aside class="mc-blog-sidebar">
        <div class="mc-widget">
          <h4>Search Articles</h4>
          <form method="get" action="blog.php">
            <div class="d-flex" style="gap:8px;">
              <input type="text" name="q" class="mc-input" placeholder="Search keyword..." value="<?= e($search) ?>">
              <button type="submit" class="mc-btn mc-btn-primary" style="padding:0 16px;" aria-label="Search"><i class="fa fa-search"></i></button>
            </div>
          </form>
        </div>

        <div class="mc-widget">
          <h4>Categories</h4>
          <ul class="mc-cat-list">
            <li>
              <a href="blog.php" class="<?= $catFilter === 0 ? 'active' : '' ?>">
                <span>All Categories</span>
                <span><?= count($recentPosts) ?>+</span>
              </a>
            </li>
            <?php foreach ($categories as $cat): ?>
              <li>
                <a href="blog.php?cat=<?= (int)$cat['blogid'] ?>" class="<?= $catFilter === (int)$cat['blogid'] ? 'active' : '' ?>">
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
