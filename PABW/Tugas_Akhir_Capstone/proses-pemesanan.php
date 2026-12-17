<?php
require_once __DIR__ . '/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pemesanan.php');
    exit;
}

function kembali_gagal($pesan, $id)
{
    $tujuan = 'pemesanan.php?status=gagal&pesan=' . urlencode($pesan);
    if ($id > 0) {
        $tujuan .= '&id=' . $id;
    }
    header('Location: ' . $tujuan);
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$id_paket = (int) ($_POST['id_paket'] ?? 0);
$nama = trim($_POST['nama_pemesan'] ?? '');
$nomor_hp = trim($_POST['nomor_hp'] ?? '');
$tanggal_pesan = trim($_POST['tanggal_pesan'] ?? '');
$jumlah_hari = (int) ($_POST['jumlah_hari'] ?? 0);
$jumlah_peserta = (int) ($_POST['jumlah_peserta'] ?? 0);
$penginapan = isset($_POST['penginapan']) ? 1 : 0;
$transportasi = isset($_POST['transportasi']) ? 1 : 0;
$servis_makanan = isset($_POST['servis_makanan']) ? 1 : 0;

if ($id_paket <= 0 || $nama === '' || $nomor_hp === '' || $tanggal_pesan === '' || $jumlah_hari < 1 || $jumlah_peserta < 1) {
    kembali_gagal('Data form pemesanan belum terisi.', $id);
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_pesan)) {
    kembali_gagal('Format tanggal pesan tidak valid.', $id);
}

if (($penginapan + $transportasi + $servis_makanan) === 0) {
    kembali_gagal('Pilih minimal satu pelayanan paket perjalanan.', $id);
}

$cek = mysqli_prepare($db, "SELECT id FROM paket_wisata WHERE id = ?");
mysqli_stmt_bind_param($cek, "i", $id_paket);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);
if (mysqli_stmt_num_rows($cek) === 0) {
    mysqli_stmt_close($cek);
    kembali_gagal('Paket wisata yang dipilih tidak ditemukan.', $id);
}
mysqli_stmt_close($cek);

$harga_paket = hitung_harga_paket($penginapan, $transportasi, $servis_makanan);
$jumlah_tagihan = hitung_jumlah_tagihan($harga_paket, $jumlah_hari, $jumlah_peserta);

try {
    if ($id > 0) {
        $sql = "UPDATE pemesanan SET
                    id_paket = ?, nama_pemesan = ?, nomor_hp = ?, tanggal_pesan = ?,
                    jumlah_hari = ?, penginapan = ?, transportasi = ?, servis_makanan = ?,
                    jumlah_peserta = ?, harga_paket = ?, jumlah_tagihan = ?
                WHERE id = ?";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "isssiiiiiiii",
            $id_paket,
            $nama,
            $nomor_hp,
            $tanggal_pesan,
            $jumlah_hari,
            $penginapan,
            $transportasi,
            $servis_makanan,
            $jumlah_peserta,
            $harga_paket,
            $jumlah_tagihan,
            $id
        );
    } else {
        $sql = "INSERT INTO pemesanan
                    (id_paket, nama_pemesan, nomor_hp, tanggal_pesan, jumlah_hari,
                     penginapan, transportasi, servis_makanan, jumlah_peserta,
                     harga_paket, jumlah_tagihan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "isssiiiiiii",
            $id_paket,
            $nama,
            $nomor_hp,
            $tanggal_pesan,
            $jumlah_hari,
            $penginapan,
            $transportasi,
            $servis_makanan,
            $jumlah_peserta,
            $harga_paket,
            $jumlah_tagihan
        );
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    kembali_gagal('Gagal menyimpan pesanan: ' . $e->getMessage(), $id);
}

$pesan = $id > 0 ? 'Pesanan berhasil diperbarui.' : 'Pesanan berhasil disimpan.';
header('Location: modifikasi.php?status=sukses&pesan=' . urlencode($pesan));
exit;
?>
