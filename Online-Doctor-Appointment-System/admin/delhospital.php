<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Invalid delete request.');
    header('Location: hospital.php');
    exit;
}

$deleteId = (int)($_POST['delete'] ?? 0);
if ($deleteId > 0) {
    db_exec('DELETE FROM hospital WHERE hospitalid = ?', 'i', [$deleteId]);
    set_flash('success', 'Hospital deleted.');
}
header('Location: hospital.php');
exit;
