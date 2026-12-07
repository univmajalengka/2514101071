<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Status Pendaftaran | SMK Coding</title>
</head>
<body>
<header>
<h3>Hasil Pendaftaran</h3>
</header>

<?php
$status = $_GET['status'] ?? '';
$pesan = $_GET['pesan'] ?? '';

if ($status === 'sukses') {
    echo "<p style='color:green;'><strong>Pendaftaran berhasil!</strong> Data siswa telah tersimpan.</p>";
} elseif ($status === 'gagal') {
    echo "<p style='color:red;'><strong>Pendaftaran gagal.</strong>";
    if (!empty($pesan)) {
        $pesan = str_replace('_', ' ', htmlspecialchars($pesan));
        echo " Alasan: $pesan";
    }
    echo "</p>";
} else {
    echo "<p>Halaman diakses secara langsung.</p>";
}
?>

<p><a href="Form-daftar.php">Kembali ke Formulir Pendaftaran</a></p>

</body>
</html>
