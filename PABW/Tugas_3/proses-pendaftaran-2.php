<?php
// proses-pendaftaran-2.php - Penyimpanan data pendaftaran ke database
include("koneksi.php");

// Cek apakah tombol daftar sudah diklik
if (isset($_POST['daftar'])) {

    // Ambil dan bersihkan data dari formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah_asal = trim($_POST['sekolah_asal'] ?? '');

    // Validasi semua field wajib diisi
    if ($nama === '' || $alamat === '' || $jk === '' || $agama === '' || $sekolah_asal === '') {
        header('Location: index.php?status=gagal&pesan=Semua_field_wajib_diisi');
        exit;
    }

    // Validasi jenis kelamin
    if (!in_array($jk, ['laki-laki', 'perempuan'], true)) {
        header('Location: index.php?status=gagal&pesan=Jenis_kelamin_tidak_valid');
        exit;
    }

    // Buat query dengan prepared statement (mencegah SQL Injection)
    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);

    if ($stmt === false) {
        die("Error menyiapkan query: " . mysqli_error($db));
    }

    // Bind parameter: s = string (5 kolom string)
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah_asal);

    // Eksekusi query
    if (mysqli_stmt_execute($stmt)) {
        // Berhasil: alihkan ke index.php dengan status=sukses
        header('Location: index.php?status=sukses');
        exit;
    } else {
        // Gagal: alihkan ke index.php dengan status=gagal
        header('Location: index.php?status=gagal&pesan=' . urlencode(mysqli_error($db)));
        exit;
    }

    // Tutup statement
    mysqli_stmt_close($stmt);

} else {
    // Akses tanpa melalui form
    die("Akses dilarang...");
}

// Tutup koneksi
mysqli_close($db);
?>
