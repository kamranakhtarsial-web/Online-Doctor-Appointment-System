<?php
require_once __DIR__ . '/../../config/auth.php';
$adminUser = require_admin();
$pageTitle = $pageTitle ?? 'Admin Portal';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | MedCare Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="../css/portal-theme.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle Menu"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="../index.php" class="nav-link"><i class="fas fa-external-link-alt mr-1"></i> Public Website</a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto align-items-center pr-2">
      <li class="nav-item mr-3 text-muted small d-none d-md-inline">
        <i class="fas fa-user-shield mr-1 text-info"></i> <?= e($adminUser['email']) ?>
      </li>
      <li class="nav-item">
        <a href="logout.php" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
      </li>
    </ul>
  </nav>
  <?php include __DIR__ . '/../sidebar.php'; ?>
  <div class="content-wrapper">
    <section class="content-header pb-1">
      <div class="container-fluid">
        <div class="row mb-2 align-items-center">
          <div class="col-sm-6">
            <h1 class="h4 mb-0 font-weight-bold"><?= e($pageTitle) ?></h1>
          </div>
          <?php if (!empty($actionButtonHtml)): ?>
          <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
            <?= $actionButtonHtml ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <section class="content">
      <div class="container-fluid">
<?php if ($flash): ?>
        <div id="portalToast" class="portal-toast portal-toast-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
          <i class="fas <?= $flash['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?> mr-2"></i>
          <?= e($flash['message']) ?>
        </div>
<?php endif; ?>
