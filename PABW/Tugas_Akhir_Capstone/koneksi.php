<?php
// koneksi.php - Koneksi ke database MariaDB/MySQL
// Nilai default untuk komputer lokal (XAMPP/Laragon).
// Untuk hosting, salin config.contoh.php menjadi config.local.php
// lalu isi kredensial database dari control panel hosting.
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "wisata_panyaweuyan";

$file_konfigurasi = __DIR__ . '/config.local.php';
if (file_exists($file_konfigurasi)) {
    require $file_konfigurasi;
}

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>
