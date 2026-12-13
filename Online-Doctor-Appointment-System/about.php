<?php
$pageTitle = 'About Us — MedCare Clinic';
include __DIR__ . '/header.php';

$doctors = db_fetch_all(
    'SELECT d.doctorid, d.name AS dname, d.image, d.phone AS dphone, d.specializeid, s.name AS sname, h.name AS hname, c.name AS cname
     FROM doctor d
     LEFT JOIN specialize s ON d.specializeid = s.specializeid
     LEFT JOIN hospital h ON d.hospitalid = h.hospitalid
     LEFT JOIN city c ON d.cityid = c.cityid
     WHERE d.status = 1
     ORDER BY d.doctorid ASC
     LIMIT 4'
);
?>

<section class="mc-page-banner">
  <div class="container">
    <h1>About MedCare Clinic</h1>
    <div class="mc-breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>About Us</span>
    </div>
  </div>
</section>

<section class="mc-section mc-section-white">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <span class="mc-section-kicker">Patient-First Digital Care</span>
        <h2>Streamlined Clinical Access for Every Family</h2>
        <p>MedCare Clinic bridges the gap between patients and specialist physicians across leading regional hospitals. Our platform eliminates manual paper queues by letting patients filter doctors by department, hospital, and city, then reserve confirmed time slots online.</p>
        <ul style="list-style:none;padding:0;display:flex;flex-direction:column;gap:10px;margin:20px 0 26px;">
          <li><i class="fa fa-check-circle text-info mr-2"></i> Verified specialists across 6 core medical departments</li>
          <li><i class="fa fa-check-circle text-info mr-2"></i> Dedicated portals for Patients, Doctors, and Clinic Administrators</li>
          <li><i class="fa fa-check-circle text-info mr-2"></i> Transparent scheduling with instant appointment tracking</li>
        </ul>
        <button type="button" class="mc-btn mc-btn-primary" data-open-booking>Book a Consultation</button>
      </div>
      <div class="col-lg-6">
        <div class="mc-card">
          <img src="admin/uploads/hospital/hospital-medcare-central.jpg" alt="MedCare Central Hospital" style="width:100%;height:360px;object-fit:cover;">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mc-section">
  <div class="container">
    <div class="mc-section-head">
      <div>
        <span class="mc-section-kicker">Leadership &amp; Specialists</span>
        <h2>Featured Physicians</h2>
      </div>
      <a href="Doctors.php" class="mc-btn mc-btn-outline">View All Doctors &rarr;</a>
    </div>
    <div class="mc-grid-4">
      <?php foreach ($doctors as $doc): ?>
        <article class="mc-card">
          <div class="mc-doc-media">
            <img src="admin/uploads/doctor/<?= e($doc['image'] ?: 'dr-sarah-mitchell.jpg') ?>" alt="<?= e($doc['dname']) ?>">
          </div>
          <div class="mc-card-body">
            <div><span class="mc-badge"><?= e($doc['sname'] ?? 'Specialist') ?></span></div>
            <h3 style="margin-top:10px;margin-bottom:4px;"><?= e($doc['dname']) ?></h3>
            <div class="mc-doc-meta">
              <span><i class="fa fa-hospital-o"></i> <?= e($doc['hname'] ?? 'MedCare Hospital') ?></span>
              <span><i class="fa fa-map-marker"></i> <?= e($doc['cname'] ?? 'Lahore') ?></span>
            </div>
            <button type="button" class="mc-btn mc-btn-primary" style="width:100%;margin-top:auto;" data-open-booking data-doctor-id="<?= (int)$doc['doctorid'] ?>" data-dept-id="<?= (int)$doc['specializeid'] ?>">Book Visit</button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
