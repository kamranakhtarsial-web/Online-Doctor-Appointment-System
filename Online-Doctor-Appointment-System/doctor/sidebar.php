<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$isToday = isset($_GET['today']) && $_GET['today'] === '1';
$docImg = !empty($doctorUser['image']) ? '../admin/uploads/doctor/' . $doctorUser['image'] : '../admin/uploads/doctor/dr-sarah-mitchell.jpg';
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="index.php" class="brand-link border-bottom border-secondary">
    <img src="../img/favicon.png" alt="MedCare" class="brand-image img-circle elevation-2" style="background:#fff;padding:3px;">
    <span class="brand-text font-weight-bold">MedCare Doctor</span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom border-secondary">
      <div class="image">
        <img src="<?= e($docImg) ?>" class="img-circle elevation-2" alt="<?= e($doctorUser['name']) ?>" style="width:38px;height:38px;object-fit:cover;object-position:top;">
      </div>
      <div class="info">
        <a href="index.php" class="d-block font-weight-semibold text-white"><?= e($doctorUser['name']) ?></a>
        <small class="text-info">Physician</small>
      </div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
        <li class="nav-item">
          <a href="index.php" class="nav-link<?= $currentPage === 'index.php' ? ' active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="appointment.php" class="nav-link<?= ($currentPage === 'appointment.php' && !$isToday) || in_array($currentPage, ['addappointment.php', 'updateappoint.php'], true) ? ' active' : '' ?>">
            <i class="nav-icon fas fa-calendar-check"></i><p>My Appointments</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="appointment.php?today=1" class="nav-link<?= $currentPage === 'appointment.php' && $isToday ? ' active' : '' ?>">
            <i class="nav-icon fas fa-clock"></i><p>Today's Schedule</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="doctor.php" class="nav-link<?= $currentPage === 'doctor.php' ? ' active' : '' ?>">
            <i class="nav-icon fas fa-user-md"></i><p>Medical Directory</p>
          </a>
        </li>
        <li class="nav-item mt-3 pt-2 border-top border-secondary">
          <a href="logout.php" class="nav-link text-warning">
            <i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
