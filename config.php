<?php
// Konfigurasi koneksi database Permana Net.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>$secure]);
    session_start();
}
mysqli_report(MYSQLI_REPORT_OFF);
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'permananet';
$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_errno) {
    http_response_code(500);
    if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error'=>'Database belum siap. Import database.sql dan periksa config.php.']);
    } else {
        echo '<h1>Koneksi database gagal</h1><p>Pastikan MySQL aktif dan database permananet sudah di-import dari database.sql.</p>';
    }
    exit;
}
$conn->set_charset('utf8mb4');
