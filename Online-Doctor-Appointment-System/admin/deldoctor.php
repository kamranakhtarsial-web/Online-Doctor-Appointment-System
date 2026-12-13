<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Invalid delete request.');
    header('Location: doctor.php');
    exit;
}

$deleteId = (int)($_POST['delete'] ?? 0);
if ($deleteId > 0) {
    db_exec('DELETE FROM doctor WHERE doctorid = ?', 'i', [$deleteId]);
    set_flash('success', 'Doctor deleted.');
}
header('Location: doctor.php');
exit;
