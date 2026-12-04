<?php
// Titik muat tunggal: .env -> fungsi database -> fungsi pencarian.
// Dipakai oleh entry point yang butuh data: public/index2.php dan public/search/dx.php,
// supaya path selalu berbasis __DIR__ dan .env selalu termuat.

require_once __DIR__ . '/../src/dotenv.php';

use DevCoder\DotEnv;

$fileEnv = dirname(__DIR__) . '/.env';

if (!is_readable($fileEnv)) {
    http_response_code(500);
    exit(
        "<h1>Konfigurasi database belum diatur</h1>\n" .
        "<p>Berkas <code>" . htmlspecialchars($fileEnv) . "</code> tidak ditemukan atau tidak terbaca.</p>\n" .
        "<p>Perbaiki dengan menyalin berkas contoh lalu mengisinya:</p>\n" .
        "<pre>cp .env.example .env</pre>\n"
    );
}

(new DotEnv($fileEnv))->load();

require_once __DIR__ . '/../search/functions.php';