<?php
// koneksi.php - Koneksi ke database MySQL
// Konfigurasi koneksi (sesuaikan dengan environment Anda)
$server = "localhost";
$user = "root";
$password = "";          // password root MySQL (kosongkan jika tidak ada password)
$nama_database = "pendaftaran_siswa";

// Membuat koneksi
$db = mysqli_connect($server, $user, $password, $nama_database);

// Cek apakah koneksi berhasil
if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

// Set karakter encoding agar huruf Indonesia/UTF-8 tidak error
mysqli_set_charset($db, "utf8mb4");

// Aktifkan pelaporan error MySQLi agar query yang gagal langsung melapor
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

?>
