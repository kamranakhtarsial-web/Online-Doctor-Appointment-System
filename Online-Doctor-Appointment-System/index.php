<?php
$pageTitle = 'MedCare Clinic — Online Doctor Appointment System';
include __DIR__ . '/header.php';

$departments = db_fetch_all('SELECT * FROM specialize ORDER BY specializeid ASC');
$doctors = db_fetch_all(
    'SELECT d.doctorid, d.name AS dname, d.image, d.phone AS dphone, d.specializeid,
            s.name AS sname, h.name AS hname, c.name AS cname
     FROM doctor d
     LEFT JOIN specialize s ON d.specializeid = s.specializeid
     LEFT JOIN hospital h ON d.hospitalid = h.hospitalid
     LEFT JOIN city c ON d.cityid = c.cityid
     WHERE d.status = 1
     ORDER BY d.doctorid ASC'
);
$cities = db_fetch_all('SELECT cityid, name FROM city ORDER BY name ASC');
$recentBlogs = db_fetch_all(
    'SELECT b.bid, b.title, b.thumbnail, b.date, b.author, b.shortdescription, c.name AS category_name
     FROM blog b
     LEFT JOIN blogcategory c ON b.blogid = c.blogid
     ORDER BY b.bid DESC
     LIMIT 3'
);
$hospitalCount = (int)(db_fetch_one('SELECT COUNT(*) AS c FROM hospital WHERE status = 1')['c'] ?? 0);
?>

<section class="mc-hero">
  <div class="container">
    <div class="mc-hero-grid">
      <div>
        <span class="mc-eyebrow"><i class="fa fa-shield"></i> Trusted Multi-Specialty Care</span>
        <h1>Book Verified Doctors Online in Seconds</h1>
        <p>Connect with experienced specialists across Cardiology, Neurology, Orthopedics, Pediatrics, Dermatology, and Dental Care without waiting room delays.</p>
        <div class="mc-hero-cta">
          <button type="button" class="mc-btn mc-btn-primary" data-open-booking>
            <i class="fa fa-calendar-plus-o"></i> Make an Appointment
          </button>
          <a href="Doctors.php" class="mc-btn mc-btn-ghost-white">
            <i class="fa fa-search"></i> Browse Specialists
          </a>
        </div>
        <div class="mc-hero-stats">
          <div class="mc-stat-pill">
            <strong><?= count($doctors) ?>+</strong>
            <span>Active Specialists</span>
          </div>
          <div class="mc-stat-pill">
            <strong><?= count($departments) ?></strong>
            <span>Medical Departments</span>
          </div>
          <div class="mc-stat-pill">
            <strong><?= $hospitalCount ?></strong>
            <span>Partner Hospitals</span>
          </div>
        </div>
      </div>

      <div class="mc-hero-card">
        <h3>Find Your Specialist</h3>
        <p>Filter doctors immediately by specialty, city, or physician name.</p>
        <form action="Doctors.php" method="get">
          <div class="mc-field" style="margin-bottom:14px;">
            <label for="heroSearch">Doctor Name</label>
            <input id="heroSearch" type="text" name="q" class="mc-input" placeholder="e.g. Sarah Mitchell">
          </div>
          <div class="mc-form-grid-2" style="margin-bottom:16px;">
            <div class="mc-field">
              <label for="heroDept">Department</label>
              <select id="heroDept" name="dept" class="mc-select">
                <option value="">All Departments</option>
                <?php foreach ($departments as $dp): ?>
                  <option value="<?= (int)$dp['specializeid'] ?>"><?= e($dp['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mc-field">
              <label for="heroCity">City</label>
              <select id="heroCity" name="city" class="mc-select">
                <option value="">All Cities</option>
                <?php foreach ($cities as $ct): ?>
                  <option value="<?= (int)$ct['cityid'] ?>"><?= e($ct['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <button type="submit" class="mc-btn mc-btn-navy" style="width:100%;">
            <i class="fa fa-search"></i> Search Available Doctors
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="mc-section mc-section-white">
  <div class="container">
    <div class="mc-section-head">
      <div>
        <span class="mc-section-kicker">Clinical Excellence</span>
        <h2>Our Medical Departments</h2>
        <p class="mb-0">Choose a department to explore specialist services and book a visit.</p>
      </div>
      <a href="Department.php" class="mc-btn mc-btn-outline">All Departments &rarr;</a>
    </div>

    <div class="mc-grid-3">
      <?php foreach ($departments as $dept): ?>
        <article class="mc-card">
          <div class="mc-dept-media">
            <img src="admin/uploads/specialization/<?= e($dept['image'] ?: 'dept-cardiology.jpg') ?>" alt="<?= e($dept['name']) ?>">
          </div>
          <div class="mc-card-body">
            <h3><?= e($dept['name']) ?></h3>
            <p><?= e($dept['description']) ?></p>
            <div class="d-flex justify-content-between align-items-center" style="gap:10px;">
              <a href="Doctors.php?dept=<?= (int)$dept['specializeid'] ?>" class="mc-btn mc-btn-outline" style="flex:1;padding:8px 12px;min-height:40px;">Specialists</a>
              <button type="button" class="mc-btn mc-btn-primary" style="flex:1;padding:8px 12px;min-height:40px;" data-open-booking data-dept-id="<?= (int)$dept['specializeid'] ?>">Book</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="mc-section">
  <div class="container">
    <div class="mc-section-head">
      <div>
        <span class="mc-section-kicker">Medical Team</span>
        <h2>Expert Physicians</h2>
        <p class="mb-0">Board-certified doctors dedicated to attentive, evidence-based care.</p>
      </div>
      <a href="Doctors.php" class="mc-btn mc-btn-outline">Search All Doctors &rarr;</a>
    </div>

    <div class="mc-grid-4">
      <?php foreach ($doctors as $doc): ?>
        <article class="mc-card">
          <div class="mc-doc-media">
            <img src="admin/uploads/doctor/<?= e($doc['image'] ?: 'dr-sarah-mitchell.jpg') ?>" alt="<?= e($doc['dname']) ?>">
          </div>
          <div class="mc-card-body">
            <div>
              <span class="mc-badge"><?= e($doc['sname'] ?? 'Specialist') ?></span>
            </div>
            <h3 style="margin-top:10px;margin-bottom:4px;"><?= e($doc['dname']) ?></h3>
            <div class="mc-doc-meta">
              <span><i class="fa fa-hospital-o"></i> <?= e($doc['hname'] ?? 'MedCare Hospital') ?></span>
              <span><i class="fa fa-map-marker"></i> <?= e($doc['cname'] ?? 'Lahore') ?></span>
              <span><i class="fa fa-phone"></i> <?= e($doc['dphone']) ?></span>
            </div>
            <button type="button" class="mc-btn mc-btn-primary" style="width:100%;margin-top:auto;" data-open-booking data-doctor-id="<?= (int)$doc['doctorid'] ?>" data-dept-id="<?= (int)$doc['specializeid'] ?>">
              Book with Doctor
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (!empty($recentBlogs)): ?>
<section class="mc-section mc-section-white">
  <div class="container">
    <div class="mc-section-head">
      <div>
        <span class="mc-section-kicker">Patient Education</span>
        <h2>Latest from Our Health Blog</h2>
        <p class="mb-0">Practical clinical insights written by our medical team.</p>
      </div>
      <a href="blog.php" class="mc-btn mc-btn-outline">Read All Articles &rarr;</a>
    </div>

    <div class="mc-grid-3">
      <?php foreach ($recentBlogs as $post): ?>
        <article class="mc-card">
          <div class="mc-dept-media">
            <img src="admin/uploads/thumbnail/<?= e($post['thumbnail'] ?: 'blog-preventive-cardiology.jpg') ?>" alt="<?= e($post['title']) ?>">
          </div>
          <div class="mc-card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="mc-badge mc-badge-navy"><?= e($post['category_name'] ?? 'Health') ?></span>
              <small><?= e($post['date']) ?></small>
            </div>
            <h3><a href="single-blog.php?blogid=<?= (int)$post['bid'] ?>" style="color:inherit;"><?= e($post['title']) ?></a></h3>
            <p><?= e($post['shortdescription']) ?></p>
            <a href="single-blog.php?blogid=<?= (int)$post['bid'] ?>" class="mc-btn mc-btn-outline" style="width:100%;">Read Article</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="mc-section">
  <div class="container">
    <div class="mc-cta-banner">
      <div>
        <h2>Need to Schedule a Specialist Consultation?</h2>
        <p>Register as a patient to track appointments online, or book instantly with our on-call doctors.</p>
      </div>
      <div class="d-flex flex-wrap" style="gap:12px;">
        <a href="patient/register.php" class="mc-btn mc-btn-ghost-white">Create Patient Account</a>
        <button type="button" class="mc-btn mc-btn-primary" data-open-booking>Make an Appointment</button>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
