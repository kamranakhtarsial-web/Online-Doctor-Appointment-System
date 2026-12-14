<?php
$host = getenv('MYSQLHOST');
if (!$host) {
    fwrite(STDERR, "[init_db] MYSQLHOST not set; skipping automatic SQL import.\n");
    exit(0);
}
$port = (int)(getenv('MYSQLPORT') ?: 3306);
$user = getenv('MYSQLUSER') ?: 'root';
$pass = getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '';

$conn = null;
for ($i = 0; $i < 15; $i++) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @new mysqli($host, $user, $pass, '', $port);
    if ($conn && !$conn->connect_error) {
        break;
    }
    fwrite(STDERR, "[init_db] Waiting for MySQL at {$host}:{$port}...\n");
    sleep(2);
}

if (!$conn || $conn->connect_error) {
    fwrite(STDERR, "[init_db] Could not connect to MySQL: " . ($conn ? $conn->connect_error : 'unknown') . "\n");
    exit(0);
}
$conn->set_charset('utf8mb4');

$check = $conn->query("SELECT 1 FROM information_schema.tables WHERE table_schema = 'doctor' AND table_name = 'admin' LIMIT 1");
if (!$check || $check->num_rows === 0) {
    $path = '/var/www/html/admin/Database/doctor.sql';
    $sql = is_file($path) ? file_get_contents($path) : false;
    if ($sql !== false && trim($sql) !== '') {
        if (!$conn->multi_query($sql)) {
            fwrite(STDERR, "[init_db] Error importing {$path}: {$conn->error}\n");
        } else {
            do {
                if ($res = $conn->store_result()) {
                    $res->free();
                }
            } while ($conn->more_results() && $conn->next_result());
            if ($conn->errno) {
                fwrite(STDERR, "[init_db] Warning after {$path}: {$conn->error}\n");
            } else {
                echo "[init_db] Imported {$path}\n";
            }
        }
    }
} else {
    echo "[init_db] doctor database already initialized.\n";
}

$conn->close();
