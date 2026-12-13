<?php
require_once __DIR__ . '/../config/auth.php';
start_secure_session();

if (($_SESSION['role'] ?? '') === 'patient' && !empty($_SESSION['patient_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$form = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'reason' => '',
    'username' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security token expired. Please refresh and try again.';
    } else {
        foreach ($form as $k => $v) {
            $form[$k] = trim((string)($_POST[$k] ?? ''));
        }
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if ($form['name'] === '' || $form['email'] === '' || $form['phone'] === '' || $form['username'] === '' || $password === '') {
            $error = 'Please complete all required fields.';
        } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $error = 'Please provide a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $exists = db_fetch_one(
                'SELECT patientid FROM patient WHERE email = ? OR username = ? LIMIT 1',
                'ss',
                [$form['email'], $form['username']]
            );
            if ($exists) {
                $error = 'An account with this email or username already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                db_exec(
                    'INSERT INTO patient (name, email, phone, address, reason, username, password, status) VALUES (?, ?, ?, ?, ?, ?, ?, 1)',
                    'sssssss',
                    [$form['name'], $form['email'], $form['phone'], $form['address'], $form['reason'], $form['username'], $hash]
                );
                $newId = (int)db()->insert_id;
                session_regenerate_id(true);
                $_SESSION['patient_id'] = $newId;
                $_SESSION['patient_name'] = $form['name'];
                $_SESSION['patient_email'] = $form['email'];
                $_SESSION['patient_phone'] = $form['phone'];
                $_SESSION['role'] = 'patient';
                set_flash('success', 'Account created! Welcome to MedCare Patient Portal.');
                header('Location: dashboard.php');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Patient Registration | MedCare Clinic</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="../css/font-awesome.min.css">
  <link rel="stylesheet" href="../css/modern-theme.css">
</head>
<body>
  <div class="mc-auth-shell">
    <div class="mc-auth-card" style="max-width:980px;">
      <div class="mc-auth-aside">
        <div>
          <span class="mc-eyebrow"><i class="fa fa-user-plus"></i> Patient Registration</span>
          <h2>Join MedCare Online</h2>
          <p>Create your patient account to book specialist consultations, track upcoming appointments, and manage visit details from any device.</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;margin-top:24px;">
          <a href="../login.php?tab=patient" class="mc-btn mc-btn-ghost-white"><i class="fa fa-sign-in"></i> Already Registered? Sign In</a>
          <a href="../index.php" class="mc-btn mc-btn-ghost-white"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
      </div>

      <div class="mc-auth-form-pane">
        <h3 style="font-size:1.45rem;margin-bottom:6px;">Create Patient Account</h3>
        <p style="font-size:0.9rem;margin-bottom:20px;">Fill in your details below to get started.</p>

        <?php if ($error !== ''): ?>
          <div class="mc-alert mc-alert-error"><i class="fa fa-exclamation-circle"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <?= csrf_field() ?>
          <div class="mc-form-grid-2">
            <div class="mc-field">
              <label>Full Name *</label>
              <input type="text" name="name" class="mc-input" value="<?= e($form['name']) ?>" placeholder="Ali Raza" required>
            </div>
            <div class="mc-field">
              <label>Email Address *</label>
              <input type="email" name="email" class="mc-input" value="<?= e($form['email']) ?>" placeholder="ali@example.com" required>
            </div>
            <div class="mc-field">
              <label>Phone Number *</label>
              <input type="text" name="phone" class="mc-input" value="<?= e($form['phone']) ?>" placeholder="+92 300 0000000" required>
            </div>
            <div class="mc-field">
              <label>Username *</label>
              <input type="text" name="username" class="mc-input" value="<?= e($form['username']) ?>" placeholder="ali.raza" required>
            </div>
            <div class="mc-field" style="grid-column:1 / -1;">
              <label>Home Address</label>
              <input type="text" name="address" class="mc-input" value="<?= e($form['address']) ?>" placeholder="City / Street">
            </div>
            <div class="mc-field" style="grid-column:1 / -1;">
              <label>Primary Health Reason (Optional)</label>
              <input type="text" name="reason" class="mc-input" value="<?= e($form['reason']) ?>" placeholder="e.g. Routine checkup">
            </div>
            <div class="mc-field">
              <label>Password *</label>
              <input type="password" name="password" class="mc-input" placeholder="Min 6 characters" required>
            </div>
            <div class="mc-field">
              <label>Confirm Password *</label>
              <input type="password" name="confirm_password" class="mc-input" placeholder="Repeat password" required>
            </div>
          </div>
          <button type="submit" class="mc-btn mc-btn-primary" style="width:100%;margin-top:18px;">
            <i class="fa fa-check-circle"></i> Register &amp; Open Dashboard
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
