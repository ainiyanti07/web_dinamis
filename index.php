<?php
// config/db.php — koneksi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'financeumkm');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
        <h3>❌ Koneksi database gagal</h3>
        <p>' . $conn->connect_error . '</p>
        <p>Pastikan XAMPP MySQL sudah aktif dan database <b>financeumkm</b> sudah diimport.</p>
    </div>');
}
