<?php
// koneksi.php - Koneksi ke database MariaDB/MySQL
// Konfigurasi koneksi (sesuaikan dengan environment Anda)
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "wisata_panyaweuyan";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>
