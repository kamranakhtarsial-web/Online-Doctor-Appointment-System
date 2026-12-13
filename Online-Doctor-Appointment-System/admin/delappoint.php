<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Invalid delete request.');
    header('Location: appointment.php');
    exit;
}

$deleteId = (int)($_POST['delete'] ?? 0);
if ($deleteId > 0) {
    db_exec('DELETE FROM appointment WHERE appointid = ?', 'i', [$deleteId]);
    set_flash('success', 'Appointment deleted.');
}
header('Location: appointment.php');
exit;
