<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    start_secure_session();
    $submitted = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    $stored = $_SESSION['_csrf_token'] ?? '';
    return is_string($submitted) && $stored !== '' && hash_equals($stored, $submitted);
}

function require_csrf_post(): void
{
    if (!verify_csrf()) {
        http_response_code(403);
        exit('Invalid or expired security token. Please go back, refresh, and try again.');
    }
}

function require_admin(): array
{
    start_secure_session();
    if (empty($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: index.php');
        exit;
    }
    return [
        'id' => (int)$_SESSION['admin_id'],
        'email' => (string)($_SESSION['admin_email'] ?? ''),
    ];
}

function require_doctor(): array
{
    start_secure_session();
    if (empty($_SESSION['doctor_id']) || ($_SESSION['role'] ?? '') !== 'doctor') {
        header('Location: ../login.php?tab=doctor');
        exit;
    }
    return [
        'id' => (int)$_SESSION['doctor_id'],
        'name' => (string)($_SESSION['doctor_name'] ?? ''),
        'email' => (string)($_SESSION['doctor_email'] ?? ''),
        'image' => (string)($_SESSION['doctor_image'] ?? ''),
    ];
}

function require_patient(): array
{
    start_secure_session();
    if (empty($_SESSION['patient_id']) || ($_SESSION['role'] ?? '') !== 'patient') {
        header('Location: ../login.php?tab=patient');
        exit;
    }
    return [
        'id' => (int)$_SESSION['patient_id'],
        'name' => (string)($_SESSION['patient_name'] ?? ''),
        'email' => (string)($_SESSION['patient_email'] ?? ''),
        'phone' => (string)($_SESSION['patient_phone'] ?? ''),
    ];
}

function set_flash(string $type, string $message): void
{
    start_secure_session();
    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    start_secure_session();
    if (!empty($_SESSION['_flash'])) {
        $flash = $_SESSION['_flash'];
        unset($_SESSION['_flash']);
        return $flash;
    }
    return null;
}

function handle_image_upload(string $field, string $targetDir, string $existingFilename = '', int $maxBytes = 3145728): array
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return ['ok' => true, 'filename' => $existingFilename, 'error' => ''];
    }

    $file = $_FILES[$field];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => $existingFilename, 'error' => ''];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'filename' => $existingFilename, 'error' => 'File upload failed with error code ' . (int)$file['error'] . '.'];
    }

    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        return ['ok' => false, 'filename' => $existingFilename, 'error' => 'Image must be larger than 0 bytes and under 3 MB.'];
    }

    $tmpPath = $file['tmp_name'];
    if (!is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'filename' => $existingFilename, 'error' => 'Invalid upload source.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime]) || @getimagesize($tmpPath) === false) {
        return ['ok' => false, 'filename' => $existingFilename, 'error' => 'Only valid JPG, PNG, or WEBP images are allowed.'];
    }

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'filename' => $existingFilename, 'error' => 'Unable to create upload directory.'];
    }

    $safeName = 'img_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $destPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'filename' => $existingFilename, 'error' => 'Failed to save uploaded image.'];
    }

    return ['ok' => true, 'filename' => $safeName, 'error' => ''];
}

function hash_password_if_needed(string $rawPassword, string $existingHash = ''): string
{
    $trimmed = trim($rawPassword);
    if ($trimmed === '' && $existingHash !== '') {
        return $existingHash;
    }
    return password_hash($trimmed, PASSWORD_BCRYPT);
}
