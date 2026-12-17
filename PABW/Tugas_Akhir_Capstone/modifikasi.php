<?php
require_once __DIR__ . '/fungsi.php';

$status = $_GET['status'] ?? '';
$pesan = $_GET['pesan'] ?? '';

$sql = "SELECT p.*, k.nama_paket
        FROM pemesanan p
        LEFT JOIN paket_wisata k ON k.id = p.id_paket
        ORDER BY p.id DESC";
$hasil = mysqli_query($db, $sql);
$daftar_pesanan = $hasil ? mysqli_fetch_all($hasil, MYSQLI_ASSOC) : [];

$judul = 'Modifikasi Pesanan';
$halaman_aktif = 'modifikasi';
include __DIR__ . '/partials/header.php';
?>

<section class="blok wadah halaman">
  <h1>Daftar Pesanan</h1>
  <p class="petunjuk">Kelola pemesanan paket wisata: klik <strong>Edit</strong> untuk mengubah atau
    <strong>Delete</strong> untuk menghapus pesanan.</p>

  <?php tampil_alert($status, $pesan); ?>

  <div class="table-wrap">
    <table class="tabel-pesanan">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Phone</th>
          <th>Jumlah Peserta</th>
          <th>Jumlah Hari</th>
          <th>Akomodasi</th>
          <th>Transportasi</th>
          <th>Service/Makanan</th>
          <th>Harga Paket</th>
          <th>Total Tagihan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftar_pesanan)): ?>
          <tr>
            <td colspan="10" class="kosong">Belum ada pesanan. Silakan buat pemesanan terlebih dahulu.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($daftar_pesanan as $p): ?>
            <tr>
              <td>
                <?= e($p['nama_pemesan']) ?>
                <?php if (!empty($p['nama_paket'])): ?>
                  <br><small><?= e($p['nama_paket']) ?></small>
                <?php endif; ?>
              </td>
              <td><?= e($p['nomor_hp']) ?></td>
              <td><?= (int) $p['jumlah_peserta'] ?></td>
              <td><?= (int) $p['jumlah_hari'] ?></td>
              <td><span class="<?= $p['penginapan'] ? 'badge-ya' : 'badge-tidak' ?>"><?= $p['penginapan'] ? 'Y' : 'N' ?></span></td>
              <td><span class="<?= $p['transportasi'] ? 'badge-ya' : 'badge-tidak' ?>"><?= $p['transportasi'] ? 'Y' : 'N' ?></span></td>
              <td><span class="<?= $p['servis_makanan'] ? 'badge-ya' : 'badge-tidak' ?>"><?= $p['servis_makanan'] ? 'Y' : 'N' ?></span></td>
              <td class="angka"><?= format_rupiah($p['harga_paket']) ?></td>
              <td class="angka"><?= format_rupiah($p['jumlah_tagihan']) ?></td>
              <td>
                <div class="aksi">
                  <a class="btn-kecil btn-edit" href="pemesanan.php?id=<?= (int) $p['id'] ?>">Edit</a>
                  <form method="post" action="hapus-pesanan.php"
                    onsubmit="return confirm('Anda yakin akan hapus?');">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button type="submit" class="btn-kecil btn-hapus">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="hero-cta" style="margin-top:22px;">
    <a class="btn btn-hijau" href="pemesanan.php">Tambah Pesanan</a>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
