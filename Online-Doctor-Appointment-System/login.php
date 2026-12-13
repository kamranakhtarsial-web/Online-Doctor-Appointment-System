<?php
require_once __DIR__ . '/config/auth.php';
start_secure_session();

if (($_SESSION['role'] ?? '') === 'doctor' && !empty($_SESSION['doctor_id'])) {
    header('Location: doctor/index.php');
    exit;
}
if (($_SESSION['role'] ?? '') === 'patient' && !empty($_SESSION['patient_id'])) {
    header('Location: patient/dashboard.php');
    exit;
}

$activeTab = ($_GET['tab'] ?? $_POST['role_tab'] ?? 'patient') === 'doctor' ? 'doctor' : 'patient';
$error = '';
$emailInput = '';
$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security token expired. Please refresh and try again.';
    } else {
        $activeTab = ($_POST['role_tab'] ?? 'patient') === 'doctor' ? 'doctor' : 'patient';
        $emailInput = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($emailInput === '' || $password === '') {
            $error = 'Please enter both your email/username and password.';
        } elseif ($activeTab === 'doctor') {
            $doc = db_fetch_one(
                'SELECT doctorid, name, email, image, password, status FROM doctor WHERE email = ? OR username = ? LIMIT 1',
                'ss',
                [$emailInput, $emailInput]
            );
            if ($doc && password_verify($password, $doc['password'])) {
                if ((int)$doc['status'] !== 1) {
                    $error = 'Your physician account is currently inactive. Please contact the clinic administrator.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['doctor_id'] = (int)$doc['doctorid'];
                    $_SESSION['doctor_name'] = $doc['name'];
                    $_SESSION['doctor_email'] = $doc['email'];
                    $_SESSION['doctor_image'] = $doc['image'];
                    $_SESSION['user'] = $doc['email'];
                    $_SESSION['role'] = 'doctor';
                    set_flash('success', 'Welcome back, ' . $doc['name'] . '.');
                    header('Location: doctor/index.php');
                    exit;
                }
            } else {
                $error = 'Invalid doctor email or password.';
            }
        } else {
            $pat = db_fetch_one(
                'SELECT patientid, name, email, phone, password, status FROM patient WHERE email = ? OR username = ? LIMIT 1',
                'ss',
                [$emailInput, $emailInput]
            );
            if ($pat && password_verify($password, $pat['password'])) {
                if ((int)$pat['status'] !== 1) {
                    $error = 'Your patient account is currently inactive.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['patient_id'] = (int)$pat['patientid'];
                    $_SESSION['patient_name'] = $pat['name'];
                    $_SESSION['patient_email'] = $pat['email'] ?: $emailInput;
                    $_SESSION['patient_phone'] = $pat['phone'];
                    $_SESSION['role'] = 'patient';
                    set_flash('success', 'Welcome back, ' . $pat['name'] . '.');
                    header('Location: patient/dashboard.php');
                    exit;
                }
            } else {
                $error = 'Invalid patient email/username or password.';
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
  <title>Portal Login | MedCare Clinic</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/modern-theme.css">
</head>
<body>
  <div class="mc-auth-shell">
    <div class="mc-auth-card">
      <div class="mc-auth-aside">
        <div>
          <span class="mc-eyebrow"><i class="fa fa-heartbeat"></i> MedCare Digital Portal</span>
          <h2>Seamless Healthcare Access</h2>
          <p>Patients can track upcoming visits, book specialists, and manage their medical profile. Physicians can review daily schedules and manage patient appointments.</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;margin-top:24px;">
          <a href="patient/register.php" class="mc-btn mc-btn-ghost-white"><i class="fa fa-user-plus"></i> New Patient? Create Account</a>
          <a href="index.php" class="mc-btn mc-btn-ghost-white"><i class="fa fa-arrow-left"></i> Back to Home</a>
        </div>
      </div>

      <div class="mc-auth-form-pane">
        <h3 style="font-size:1.5rem;margin-bottom:6px;">Sign In to Your Account</h3>
        <p style="font-size:0.92rem;margin-bottom:20px;">Choose your portal role below to continue.</p>

        <div class="mc-tabs" role="tablist">
          <button type="button" class="mc-tab-btn<?= $activeTab === 'patient' ? ' active' : '' ?>" data-role-tab="patient">
            <i class="fa fa-user"></i> Patient Portal
          </button>
          <button type="button" class="mc-tab-btn<?= $activeTab === 'doctor' ? ' active' : '' ?>" data-role-tab="doctor">
            <i class="fa fa-user-md"></i> Doctor Portal
          </button>
        </div>

        <?php if ($flash): ?>
          <div class="mc-alert mc-alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
          <div class="mc-alert mc-alert-error"><i class="fa fa-exclamation-circle"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="role_tab" id="roleTabInput" value="<?= e($activeTab) ?>">
          <div class="mc-field" style="margin-bottom:16px;">
            <label for="loginEmail">Email or Username</label>
            <input id="loginEmail" type="text" name="email" class="mc-input" placeholder="<?= $activeTab === 'doctor' ? 'sarah.mitchell@medcare.local' : 'ali.raza@medcare.local' ?>" value="<?= e($emailInput) ?>" required>
          </div>
          <div class="mc-field" style="margin-bottom:22px;">
            <label for="loginPassword">Password</label>
            <input id="loginPassword" type="password" name="password" class="mc-input" placeholder="Enter your password" required>
          </div>
          <button type="submit" class="mc-btn mc-btn-primary" style="width:100%;">
            <i class="fa fa-sign-in"></i> Sign In
          </button>
        </form>

        <div style="margin-top:20px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;font-size:0.86rem;">
          <a href="patient/register.php">Register as Patient</a>
          <a href="admin/index.php" style="color:#475569;">Admin Login &rarr;</a>
        </div>
      </div>
    </div>
  </div>
  <script>
    document.querySelectorAll('[data-role-tab]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var role = btn.getAttribute('data-role-tab');
        document.getElementById('roleTabInput').value = role;
        document.querySelectorAll('[data-role-tab]').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var emailInput = document.getElementById('loginEmail');
        emailInput.placeholder = role === 'doctor' ? 'sarah.mitchell@medcare.local' : 'ali.raza@medcare.local';
      });
    });
  </script>
</body>
</html>
