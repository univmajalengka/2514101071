<?php
require_once __DIR__ . '/fungsi.php';

$daftar_paket = ambil_paket($db);
$judul = 'Beranda';
$halaman_aktif = 'beranda';
include __DIR__ . '/partials/header.php';
?>

<section class="hero" id="beranda" aria-label="Terasering Panyaweuyan">
  <div class="slide aktif" role="img" aria-label="Pengunjung duduk di bangku bambu menikmati kabut pagi"
    style="background-image:url('foto/pemandangan.jpg'); background-position:center 62%;"></div>
  <div class="slide" role="img" aria-label="Panorama perbukitan dari tepi jalan"
    style="background-image:url('foto/panorama.jpg'); background-position:center 55%;"></div>
  <div class="slide" role="img" aria-label="Petani menyemprot tanaman di hamparan sawah terasering"
    style="background-image:url('foto/slide-kabut.jpg'); background-position:center 50%;"></div>

  <div class="wadah hero-konten">
    <span class="tag">Majalengka &middot; Jawa Barat</span>
    <h1>Terasering Panyaweuyan</h1>
    <p>Hamparan sawah berterasering di kaki Gunung Ciremai &mdash; udara sejuk, panorama hijau, dan suasana desa
      yang tenang.</p>
    <div class="hero-cta">
      <a class="btn btn-utama" href="daftar-paket.php">Daftar Paket Wisata</a>
      <a class="btn btn-rujuk" href="modifikasi.php">Modifikasi Pesanan</a>
    </div>
  </div>

  <div class="dots" id="dots" role="group" aria-label="Navigasi slideshow"></div>
</section>

<section class="blok wadah" id="paket">
  <h2>Paket Wisata</h2>
  <p class="petunjuk">Pilih paket wisata, tonton videonya, lalu klik <strong>Daftar Paket</strong> untuk memesan.</p>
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

<section class="blok wadah" id="info">
  <h2>Pemesanan Paket Wisata</h2>
  <p class="petunjuk">
    Lengkapi formulir pemesanan paket wisata, hitung total tagihan secara otomatis, dan kelola pesanan Anda
    melalui menu <a href="modifikasi.php">Modifikasi Pesanan</a>.
  </p>
  <div class="hero-cta" style="margin-top:18px;">
    <a class="btn btn-hijau" href="pemesanan.php">Pesan Sekarang</a>
    <a class="btn-kecil" href="modifikasi.php">Lihat Daftar Pesanan</a>
  </div>
</section>

<script>
  (function () {
    var slides = Array.prototype.slice.call(document.querySelectorAll('.slide'));
    var dotsWadah = document.getElementById('dots');
    var indeks = 0, jeda = null;

    if (!slides.length || !dotsWadah) return;

    slides.forEach(function (s, i) {
      var d = document.createElement('button');
      d.className = 'dot' + (i === 0 ? ' aktif' : '');
      d.setAttribute('aria-label', 'Slide ' + (i + 1));
      d.addEventListener('click', function () { pindah(i); });
      dotsWadah.appendChild(d);
    });
    var dots = Array.prototype.slice.call(dotsWadah.children);

    function pindah(i) {
      indeks = (i + slides.length) % slides.length;
      slides.forEach(function (s, n) { s.classList.toggle('aktif', n === indeks); });
      dots.forEach(function (d, n) { d.classList.toggle('aktif', n === indeks); });
    }
    function mulai() {
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      berhenti();
      jeda = setInterval(function () { pindah(indeks + 1); }, 5000);
    }
    function berhenti() { if (jeda) { clearInterval(jeda); jeda = null; } }

    document.addEventListener('visibilitychange', function () {
      document.hidden ? berhenti() : mulai();
    });
    mulai();
  })();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
