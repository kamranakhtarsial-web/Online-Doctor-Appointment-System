<?php
require_once __DIR__ . '/../config/auth.php';
start_secure_session();

if (!empty($_SESSION['admin_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security token expired. Please try again.';
    } else {
        $emailInput = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($emailInput === '' || $password === '') {
            $error = 'Please enter both email and password.';
        } else {
            $admin = db_fetch_one('SELECT aid, email, password FROM admin WHERE email = ? LIMIT 1', 's', [$emailInput]);
            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['aid'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['user'] = $admin['email'];
                $_SESSION['role'] = 'admin';
                set_flash('success', 'Welcome back to the MedCare Admin Portal.');
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Invalid administrator email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | MedCare Clinic</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../css/modern-theme.css">
</head>
<body>
  <div class="mc-auth-shell">
    <div class="mc-auth-card">
      <div class="mc-auth-aside">
        <div>
          <span class="mc-eyebrow"><i class="fas fa-shield-alt"></i> Secure Admin Portal</span>
          <h2>MedCare Operations Console</h2>
          <p>Manage physicians, departments, hospitals, patient appointments, and health articles from one unified workspace.</p>
        </div>
        <div class="mt-4">
          <a href="../index.php" class="mc-btn mc-btn-ghost-white"><i class="fas fa-arrow-left"></i> Back to Public Site</a>
        </div>
      </div>
      <div class="mc-auth-form-pane">
        <h3 style="font-size:1.5rem;margin-bottom:6px;">Administrator Sign In</h3>
        <p style="font-size:0.92rem;margin-bottom:24px;">Sign in with your administrator credentials.</p>

        <?php if ($error !== ''): ?>
          <div class="mc-alert mc-alert-error"><i class="fas fa-exclamation-circle"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <?= csrf_field() ?>
          <div class="mc-field" style="margin-bottom:16px;">
            <label for="adminEmail">Email Address</label>
            <input id="adminEmail" type="email" name="email" class="mc-input" placeholder="admin@medcare.local" value="<?= e($emailInput) ?>" required>
          </div>
          <div class="mc-field" style="margin-bottom:22px;">
            <label for="adminPassword">Password</label>
            <input id="adminPassword" type="password" name="password" class="mc-input" placeholder="Enter your password" required>
          </div>
          <button type="submit" class="mc-btn mc-btn-primary" style="width:100%;">
            <i class="fas fa-sign-in-alt"></i> Sign In to Dashboard
          </button>
        </form>
        <p style="font-size:0.82rem;margin-top:18px;color:#64748B;">
          Looking for Doctor or Patient login? <a href="../login.php">Go to Portal Login</a>
        </p>
      </div>
    </div>
  </div>
</body>
</html>
