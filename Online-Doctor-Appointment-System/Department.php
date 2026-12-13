<?php
$pageTitle = 'Medical Departments — MedCare Clinic';
include __DIR__ . '/header.php';

$departments = db_fetch_all(
    'SELECT s.*, COUNT(d.doctorid) AS doc_count
     FROM specialize s
     LEFT JOIN doctor d ON d.specializeid = s.specializeid AND d.status = 1
     GROUP BY s.specializeid
     ORDER BY s.name ASC'
);
?>

<section class="mc-page-banner">
  <div class="container">
    <h1>Medical Departments</h1>
    <div class="mc-breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Departments</span>
    </div>
  </div>
</section>

<section class="mc-section mc-section-white">
  <div class="container">
    <div class="mc-grid-3" style="margin-bottom:48px;">
      <div class="mc-card" style="padding:26px;">
        <span class="mc-badge mb-2"><i class="fa fa-stethoscope"></i> Outpatient Clinics</span>
        <h3>Specialized Consultations</h3>
        <p class="mb-0">Direct access to department specialists with transparent appointment slots and digital records.</p>
      </div>
      <div class="mc-card" style="padding:26px;">
        <span class="mc-badge mb-2"><i class="fa fa-ambulance"></i> Urgent Triage</span>
        <h3>Rapid Emergency Care</h3>
        <p class="mb-0">24/7 clinical support backed by coordinated diagnostic labs and multi-specialty hospital teams.</p>
      </div>
      <div class="mc-card" style="padding:26px;">
        <span class="mc-badge mb-2"><i class="fa fa-heart"></i> Preventive Screenings</span>
        <h3>Proactive Health Plans</h3>
        <p class="mb-0">Routine checkups, cardiac risk panels, and family wellness check-ins tailored to every stage of life.</p>
      </div>
    </div>

    <div class="mc-section-head">
      <div>
        <span class="mc-section-kicker">All Clinical Units</span>
        <h2>Explore Our Departments</h2>
      </div>
    </div>

    <div class="mc-grid-3">
      <?php foreach ($departments as $dept): ?>
        <article class="mc-card">
          <div class="mc-dept-media">
            <img src="admin/uploads/specialization/<?= e($dept['image'] ?: 'dept-cardiology.jpg') ?>" alt="<?= e($dept['name']) ?>">
          </div>
          <div class="mc-card-body">
            <div class="mb-2">
              <span class="mc-badge"><?= (int)$dept['doc_count'] ?> Specialist<?= (int)$dept['doc_count'] === 1 ? '' : 's' ?></span>
            </div>
            <h3><?= e($dept['name']) ?></h3>
            <p><?= e($dept['description']) ?></p>
            <div class="d-flex" style="gap:10px;">
              <a href="Doctors.php?dept=<?= (int)$dept['specializeid'] ?>" class="mc-btn mc-btn-outline" style="flex:1;padding:8px 12px;min-height:40px;">View Doctors</a>
              <button type="button" class="mc-btn mc-btn-primary" style="flex:1;padding:8px 12px;min-height:40px;" data-open-booking data-dept-id="<?= (int)$dept['specializeid'] ?>">Book Visit</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
