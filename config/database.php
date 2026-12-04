<?php
// Koneksi ke database. Nilai diambil dari .env oleh bootstrap.php.

$db_host = getenv('DB_HOST');
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME');

$db_kosong = array_keys(array_filter(
    ['DB_HOST' => $db_host, 'DB_USER' => $db_user, 'DB_NAME' => $db_name],
    static fn($v) => $v === false || $v === ''
));

if ($db_kosong) {
    http_response_code(500);
    exit(
        "<h1>Konfigurasi database belum lengkap</h1>\n" .
        "<p>Variabel berikut belum terisi di <code>.env</code>: " .
        htmlspecialchars(implode(', ', $db_kosong)) . "</p>\n"
    );
}

try {
    $db = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    mysqli_set_charset($db, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit(
        "<h1>Gagal terhubung ke database</h1>\n" .
        "<p>" . htmlspecialchars($e->getMessage()) . "</p>\n" .
        "<p>Periksa server database dan nilai <code>DB_HOST</code>, " .
        "<code>DB_USER</code>, <code>DB_PASS</code>, <code>DB_NAME</code> di <code>.env</code>.</p>\n"
    );
}