<?php
require_once __DIR__ . '/config/auth.php';
start_secure_session();

$siteSetting = db_fetch_one('SELECT * FROM setting ORDER BY sid ASC LIMIT 1') ?? [
    'name' => 'MedCare Clinic',
    'email' => 'care@medcareclinic.local',
    'phone' => '+92 42 3576 1900',
    'address' => '42 Gulberg III, Main Boulevard, Lahore',
    'logo' => 'medcare-logo.png',
    'facebook' => '#',
    'linkdin' => '#',
    'google' => '#',
    'insta' => '#',
];

$headerDepts = db_fetch_all('SELECT specializeid, name FROM specialize ORDER BY name ASC');
$headerDoctors = db_fetch_all(
    'SELECT doctorid, name, specializeid FROM doctor WHERE status = 1 ORDER BY name ASC'
);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment_submit'])) {
    if (!verify_csrf()) {
        set_flash('error', 'Security token expired. Please try booking again.');
    } else {
        $date = trim((string)($_POST['date'] ?? ''));
        $time = trim((string)($_POST['time'] ?? ''));
        $specialize = (int)($_POST['specialize'] ?? 0) ?: null;
        $doctor = (int)($_POST['doctor'] ?? 0) ?: null;
        $patientName = trim((string)($_POST['name'] ?? ''));
        $patientPhone = trim((string)($_POST['phone'] ?? ''));
        $patientId = (($_SESSION['role'] ?? '') === 'patient' && !empty($_SESSION['patient_id']))
            ? (int)$_SESSION['patient_id']
            : null;

        if ($date === '' || $time === '' || !$doctor || $patientName === '' || $patientPhone === '') {
            set_flash('error', 'Please fill in all appointment fields before submitting.');
        } else {
            if ($specialize === null) {
                $docRow = db_fetch_one('SELECT specializeid FROM doctor WHERE doctorid = ? LIMIT 1', 'i', [$doctor]);
                $specialize = $docRow ? (int)$docRow['specializeid'] : null;
            }
            db_exec(
                'INSERT INTO appointment (doctorid, patientid, patientname, patientphone, time, date, specializeid, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                'iissssis',
                [$doctor, $patientId, $patientName, $patientPhone, $time, $date, $specialize, 'Pending']
            );
            set_flash('success', 'Appointment request submitted for ' . $date . ' at ' . $time . '.');
        }
    }
    $redirectTarget = strtok($_SERVER['REQUEST_URI'] ?? 'index.php', "\r\n");
    header('Location: ' . ($redirectTarget ?: 'index.php'));
    exit;
}

$currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$flash = get_flash();
$pageTitle = $pageTitle ?? ($siteSetting['name'] . ' — Online Doctor Appointment');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link rel="shortcut icon" type="image/png" href="img/favicon.png?v=<?= (int)@filemtime(__DIR__ . '/img/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/modern-theme.css?v=<?= (int)@filemtime(__DIR__ . '/css/modern-theme.css') ?>">
</head>
<body>

<div class="mc-topbar">
  <div class="container">
    <div class="mc-topbar-inner">
      <div class="mc-topbar-contact">
        <a href="mailto:<?= e($siteSetting['email']) ?>"><i class="fa fa-envelope"></i> <?= e($siteSetting['email']) ?></a>
        <a href="tel:<?= e(preg_replace('/\s+/', '', $siteSetting['phone'])) ?>"><i class="fa fa-phone"></i> <?= e($siteSetting['phone']) ?></a>
        <span><i class="fa fa-map-marker"></i> <?= e($siteSetting['address']) ?></span>
      </div>
      <div class="mc-topbar-social">
        <a href="<?= e($siteSetting['facebook'] ?: '#') ?>" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
        <a href="<?= e($siteSetting['linkdin'] ?: '#') ?>" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
        <a href="<?= e($siteSetting['insta'] ?: '#') ?>" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
      </div>
    </div>
  </div>
</div>

<?php
$logoFile = $siteSetting['logo'] ?: 'medcare-logo.png';
$logoVer = (int)@filemtime(__DIR__ . '/admin/uploads/setting/' . $logoFile);
?>
<header class="mc-header">
  <div class="container">
    <div class="mc-nav-wrap">
      <a href="index.php" class="mc-brand">
        <img src="admin/uploads/setting/<?= e($logoFile) ?>?v=<?= $logoVer ?>" alt="<?= e($siteSetting['name']) ?>">
        <span><?= e($siteSetting['name']) ?></span>
      </a>

      <ul class="mc-nav-links">
        <li><a href="index.php" class="<?= $currentScript === 'index.php' ? 'active' : '' ?>">Home</a></li>
        <li><a href="Department.php" class="<?= $currentScript === 'Department.php' ? 'active' : '' ?>">Departments</a></li>
        <li><a href="Doctors.php" class="<?= $currentScript === 'Doctors.php' ? 'active' : '' ?>">Doctors</a></li>
        <li><a href="blog.php" class="<?= in_array($currentScript, ['blog.php', 'single-blog.php'], true) ? 'active' : '' ?>">Health Blog</a></li>
        <li><a href="about.php" class="<?= $currentScript === 'about.php' ? 'active' : '' ?>">About</a></li>
        <li><a href="contact.php" class="<?= $currentScript === 'contact.php' ? 'active' : '' ?>">Contact</a></li>
      </ul>

      <div class="mc-nav-actions">
        <?php if (($_SESSION['role'] ?? '') === 'patient' && !empty($_SESSION['patient_id'])): ?>
          <a href="patient/dashboard.php" class="mc-btn mc-btn-outline"><i class="fa fa-user"></i> My Portal</a>
        <?php elseif (($_SESSION['role'] ?? '') === 'doctor' && !empty($_SESSION['doctor_id'])): ?>
          <a href="doctor/index.php" class="mc-btn mc-btn-outline"><i class="fa fa-user-md"></i> Doctor Panel</a>
        <?php else: ?>
          <a href="login.php" class="mc-btn mc-btn-outline"><i class="fa fa-sign-in"></i> Portal Login</a>
        <?php endif; ?>
        <button type="button" class="mc-btn mc-btn-primary" data-open-booking>
          <i class="fa fa-calendar-plus-o"></i> Book Appointment
        </button>
      </div>

      <button type="button" id="mcBurger" class="mc-burger" aria-label="Open menu">
        <i class="fa fa-bars"></i>
      </button>
    </div>
  </div>
</header>

<div id="mcDrawerBackdrop" class="mc-drawer-backdrop"></div>
<aside id="mcDrawer" class="mc-drawer" aria-label="Mobile navigation">
  <div class="mc-drawer-head">
    <span class="mc-brand" style="font-size:1.05rem;">
      <img src="admin/uploads/setting/<?= e($logoFile) ?>?v=<?= $logoVer ?>" alt="<?= e($siteSetting['name']) ?>" style="height:32px;">
      <span><?= e($siteSetting['name']) ?></span>
    </span>
    <button type="button" id="mcDrawerClose" class="mc-drawer-close" aria-label="Close menu"><i class="fa fa-times"></i></button>
  </div>
  <nav class="mc-drawer-nav">
    <a href="index.php" class="<?= $currentScript === 'index.php' ? 'active' : '' ?>">Home</a>
    <a href="Department.php" class="<?= $currentScript === 'Department.php' ? 'active' : '' ?>">Departments</a>
    <a href="Doctors.php" class="<?= $currentScript === 'Doctors.php' ? 'active' : '' ?>">Doctors</a>
    <a href="blog.php" class="<?= in_array($currentScript, ['blog.php', 'single-blog.php'], true) ? 'active' : '' ?>">Health Blog</a>
    <a href="about.php" class="<?= $currentScript === 'about.php' ? 'active' : '' ?>">About</a>
    <a href="contact.php" class="<?= $currentScript === 'contact.php' ? 'active' : '' ?>">Contact</a>
  </nav>
  <div class="mc-drawer-actions">
    <?php if (($_SESSION['role'] ?? '') === 'patient' && !empty($_SESSION['patient_id'])): ?>
      <a href="patient/dashboard.php" class="mc-btn mc-btn-outline">My Patient Portal</a>
    <?php elseif (($_SESSION['role'] ?? '') === 'doctor' && !empty($_SESSION['doctor_id'])): ?>
      <a href="doctor/index.php" class="mc-btn mc-btn-outline">Doctor Panel</a>
    <?php else: ?>
      <a href="login.php" class="mc-btn mc-btn-outline">Portal Login</a>
    <?php endif; ?>
    <button type="button" class="mc-btn mc-btn-primary" data-open-booking>Book Appointment</button>
  </div>
</aside>
