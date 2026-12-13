<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('error', 'Invalid delete request.');
    header('Location: setting.php');
    exit;
}

$deleteId = (int)($_POST['delete'] ?? 0);
if ($deleteId > 0) {
    db_exec('DELETE FROM setting WHERE sid = ?', 'i', [$deleteId]);
    set_flash('success', 'Setting deleted.');
}
header('Location: setting.php');
exit;
