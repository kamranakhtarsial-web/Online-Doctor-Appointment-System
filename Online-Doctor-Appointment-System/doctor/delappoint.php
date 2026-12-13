<?php
require_once __DIR__ . '/../config/auth.php';
$doctorUser = require_doctor();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Invalid delete request.');
    header('Location: appointment.php');
    exit;
}

$deleteId = (int)($_POST['delete'] ?? 0);
if ($deleteId > 0) {
    db_exec('DELETE FROM appointment WHERE appointid = ? AND doctorid = ?', 'ii', [$deleteId, $doctorUser['id']]);
    set_flash('success', 'Appointment deleted.');
}
header('Location: appointment.php');
exit;
