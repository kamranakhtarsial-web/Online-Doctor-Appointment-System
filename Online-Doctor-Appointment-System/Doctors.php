<?php
$pageTitle = 'Find Doctors — MedCare Clinic';
include __DIR__ . '/header.php';

$q = trim((string)($_GET['q'] ?? ''));
$deptFilter = (int)($_GET['dept'] ?? 0);
$hospitalFilter = (int)($_GET['hospital'] ?? 0);
$cityFilter = (int)($_GET['city'] ?? 0);

$where = ['d.status = 1'];
$types = '';
$params = [];

if ($q !== '') {
    $where[] = '(d.name LIKE ? OR s.name LIKE ? OR h.name LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'sss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($deptFilter > 0) {
    $where[] = 'd.specializeid = ?';
    $types .= 'i';
    $params[] = $deptFilter;
}
if ($hospitalFilter > 0) {
    $where[] = 'd.hospitalid = ?';
    $types .= 'i';
    $params[] = $hospitalFilter;
}
if ($cityFilter > 0) {
    $where[] = 'd.cityid = ?';
    $types .= 'i';
    $params[] = $cityFilter;
}

$sql = 'SELECT d.doctorid, d.name AS dname, d.email AS demail, d.image, d.phone AS dphone,
               d.specializeid, d.hospitalid, d.cityid,
               s.name AS sname, h.name AS hname, c.name AS cname
        FROM doctor d
        LEFT JOIN specialize s ON d.specializeid = s.specializeid
        LEFT JOIN hospital h ON d.hospitalid = h.hospitalid
        LEFT JOIN city c ON d.cityid = c.cityid
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY d.name ASC';

$doctors = db_fetch_all($sql, $types, $params);
$departments = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name ASC');
$hospitals = db_fetch_all('SELECT hospitalid, name FROM hospital WHERE status = 1 ORDER BY name ASC');
$cities = db_fetch_all('SELECT cityid, name FROM city ORDER BY name ASC');
?>

<section class="mc-page-banner">
  <div class="container">
    <h1>Find Your Doctor</h1>
    <div class="mc-breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Doctors</span>
    </div>
  </div>
</section>

<section class="mc-section">
  <div class="container">
    <form method="get" class="mc-filter-bar" id="doctorFilterForm">
      <div class="mc-filter-grid">
        <div class="mc-field">
          <label for="filterQuery">Search by Name or Specialty</label>
          <input id="filterQuery" type="text" name="q" class="mc-input" placeholder="Search doctor name..." value="<?= e($q) ?>">
        </div>
        <div class="mc-field">
          <label for="filterDept">Department</label>
          <select id="filterDept" name="dept" class="mc-select">
            <option value="">All Departments</option>
            <?php foreach ($departments as $sp): ?>
              <option value="<?= (int)$sp['specializeid'] ?>" <?= $deptFilter === (int)$sp['specializeid'] ? 'selected' : '' ?>><?= e($sp['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mc-field">
          <label for="filterHospital">Hospital</label>
          <select id="filterHospital" name="hospital" class="mc-select">
            <option value="">All Hospitals</option>
            <?php foreach ($hospitals as $hp): ?>
              <option value="<?= (int)$hp['hospitalid'] ?>" <?= $hospitalFilter === (int)$hp['hospitalid'] ? 'selected' : '' ?>><?= e($hp['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mc-field">
          <label for="filterCity">City</label>
          <select id="filterCity" name="city" class="mc-select">
            <option value="">All Cities</option>
            <?php foreach ($cities as $ct): ?>
              <option value="<?= (int)$ct['cityid'] ?>" <?= $cityFilter === (int)$ct['cityid'] ? 'selected' : '' ?>><?= e($ct['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="d-flex" style="gap:8px;">
          <button type="submit" class="mc-btn mc-btn-primary"><i class="fa fa-filter"></i> Filter</button>
          <?php if ($q !== '' || $deptFilter > 0 || $hospitalFilter > 0 || $cityFilter > 0): ?>
            <a href="Doctors.php" class="mc-btn mc-btn-outline">Reset</a>
          <?php endif; ?>
        </div>
      </div>
    </form>

    <?php if (empty($doctors)): ?>
      <div class="mc-empty">
        <h3>No Matching Doctors Found</h3>
        <p>Try clearing one of your filters or browse all active specialists.</p>
        <a href="Doctors.php" class="mc-btn mc-btn-primary">Show All Doctors</a>
      </div>
    <?php else: ?>
      <div class="mc-grid-4" id="doctorsGrid">
        <?php foreach ($doctors as $doc): ?>
          <article class="mc-card mc-doctor-item"
                   data-name="<?= e(strtolower($doc['dname'])) ?>"
                   data-dept="<?= (int)$doc['specializeid'] ?>"
                   data-hospital="<?= (int)$doc['hospitalid'] ?>"
                   data-city="<?= (int)$doc['cityid'] ?>">
            <div class="mc-doc-media">
              <img src="admin/uploads/doctor/<?= e($doc['image'] ?: 'dr-sarah-mitchell.jpg') ?>" alt="<?= e($doc['dname']) ?>">
            </div>
            <div class="mc-card-body">
              <div><span class="mc-badge"><?= e($doc['sname'] ?? 'Specialist') ?></span></div>
              <h3 style="margin-top:10px;margin-bottom:4px;"><?= e($doc['dname']) ?></h3>
              <div class="mc-doc-meta">
                <span><i class="fa fa-hospital-o"></i> <?= e($doc['hname'] ?? 'MedCare Central') ?></span>
                <span><i class="fa fa-map-marker"></i> <?= e($doc['cname'] ?? 'Lahore') ?></span>
                <span><i class="fa fa-phone"></i> <?= e($doc['dphone']) ?></span>
              </div>
              <button type="button" class="mc-btn mc-btn-primary" style="width:100%;margin-top:auto;"
                      data-open-booking
                      data-doctor-id="<?= (int)$doc['doctorid'] ?>"
                      data-dept-id="<?= (int)$doc['specializeid'] ?>">
                Book Appointment
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var qInput = document.getElementById('filterQuery');
  var deptSel = document.getElementById('filterDept');
  var hospSel = document.getElementById('filterHospital');
  var citySel = document.getElementById('filterCity');
  var cards = document.querySelectorAll('.mc-doctor-item');

  function instantFilter() {
    if (!cards.length) return;
    var q = (qInput.value || '').trim().toLowerCase();
    var dept = deptSel.value;
    var hosp = hospSel.value;
    var city = citySel.value;
    cards.forEach(function (card) {
      var matchQ = !q || (card.getAttribute('data-name') || '').indexOf(q) !== -1;
      var matchD = !dept || card.getAttribute('data-dept') === dept;
      var matchH = !hosp || card.getAttribute('data-hospital') === hosp;
      var matchC = !city || card.getAttribute('data-city') === city;
      card.style.display = (matchQ && matchD && matchH && matchC) ? '' : 'none';
    });
  }

  if (qInput) qInput.addEventListener('input', instantFilter);
  [deptSel, hospSel, citySel].forEach(function (el) {
    if (el) el.addEventListener('change', instantFilter);
  });
});
</script>

<?php include __DIR__ . '/footer.php'; ?>
