<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$navItems = [
    ['dashboard.php', 'fa-tachometer-alt', 'Dashboard', ['dashboard.php']],
    ['appointment.php', 'fa-calendar-check', 'Appointments', ['appointment.php', 'addappointment.php', 'updateappoint.php']],
    ['doctor.php', 'fa-user-md', 'Doctors', ['doctor.php', 'adddoctor.php', 'updatedoctor.php', 'detail.php']],
    ['patient.php', 'fa-procedures', 'Patients', ['patient.php', 'addpatient.php', 'updatepatient.php']],
    ['specialize.php', 'fa-stethoscope', 'Departments', ['specialize.php', 'addspecialize.php', 'updatespecialize.php']],
    ['doctorspecialize.php', 'fa-tags', 'Doctor Specialties', ['doctorspecialize.php', 'adddspecialize.php', 'updatedspecialize.php']],
    ['hospital.php', 'fa-hospital', 'Hospitals', ['hospital.php', 'addhospital.php', 'updatehospital.php']],
    ['city.php', 'fa-city', 'Cities', ['city.php', 'addcity.php', 'updatecity.php']],
    ['blog.php', 'fa-newspaper', 'Health Blog', ['blog.php', 'addblog.php', 'updateblog.php']],
    ['blogcategory.php', 'fa-folder', 'Blog Categories', ['blogcategory.php', 'addblogc.php', 'updateblogc.php']],
    ['user.php', 'fa-users-cog', 'Staff Users', ['user.php', 'adduser.php', 'updateuser.php']],
    ['feedback.php', 'fa-comments', 'Patient Feedback', ['feedback.php']],
    ['setting.php', 'fa-sliders-h', 'Site Settings', ['setting.php', 'addsetting.php', 'updatesetting.php']],
];
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="dashboard.php" class="brand-link border-bottom border-secondary">
    <img src="../img/favicon.png" alt="MedCare" class="brand-image img-circle elevation-2" style="background:#fff;padding:3px;">
    <span class="brand-text font-weight-bold">MedCare Admin</span>
  </a>
  <div class="sidebar">
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        <?php foreach ($navItems as [$href, $icon, $label, $activeList]): ?>
          <?php $isActive = in_array($currentPage, $activeList, true); ?>
          <li class="nav-item">
            <a href="<?= e($href) ?>" class="nav-link<?= $isActive ? ' active' : '' ?>">
              <i class="nav-icon fas <?= e($icon) ?>"></i>
              <p><?= e($label) ?></p>
            </a>
          </li>
        <?php endforeach; ?>
        <li class="nav-item mt-3 pt-2 border-top border-secondary">
          <a href="logout.php" class="nav-link text-warning">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
