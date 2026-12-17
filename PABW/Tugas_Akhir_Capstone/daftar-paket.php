<?php
require_once __DIR__ . '/fungsi.php';

$daftar_paket = ambil_paket($db);
$judul = 'Daftar Paket Wisata';
$halaman_aktif = 'paket';
include __DIR__ . '/partials/header.php';
?>

<section class="blok wadah halaman">
  <h1>Daftar Paket Wisata</h1>
  <p class="petunjuk">
    Setiap paket berisi gambar, deskripsi, video promosi, dan tautan YouTube. Klik <strong>Daftar Paket</strong>
    untuk mengisi form pemesanan.
  </p>

  <div class="paket">
    <?php if (empty($daftar_paket)): ?>
      <p class="kosong">Belum ada paket wisata. Jalankan <code>database.sql</code> terlebih dahulu.</p>
    <?php else: ?>
      <?php foreach ($daftar_paket as $paket): ?>
        <?= render_kartu_paket($paket) ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
