<?php
require_once __DIR__ . '/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: modifikasi.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: modifikasi.php?status=gagal&pesan=' . urlencode('Pesanan tidak valid.'));
    exit;
}

try {
    $stmt = mysqli_prepare($db, "DELETE FROM pemesanan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $terhapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    header('Location: modifikasi.php?status=gagal&pesan=' . urlencode('Gagal menghapus pesanan: ' . $e->getMessage()));
    exit;
}

if ($terhapus === 0) {
    header('Location: modifikasi.php?status=gagal&pesan=' . urlencode('Pesanan tidak ditemukan.'));
    exit;
}

header('Location: modifikasi.php?status=sukses&pesan=' . urlencode('Pesanan berhasil dihapus.'));
exit;
?>
