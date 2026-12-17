<?php
require_once __DIR__ . '/fungsi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$edit = false;
$pesanan = [
    'id_paket' => isset($_GET['id_paket']) ? (int) $_GET['id_paket'] : 0,
    'nama_pemesan' => '',
    'nomor_hp' => '',
    'tanggal_pesan' => date('Y-m-d'),
    'jumlah_hari' => 1,
    'penginapan' => 0,
    'transportasi' => 0,
    'servis_makanan' => 0,
    'jumlah_peserta' => 1,
];

if ($id > 0) {
    $stmt = mysqli_prepare($db, "SELECT * FROM pemesanan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$data) {
        header('Location: modifikasi.php?status=gagal&pesan=' . urlencode('Pesanan tidak ditemukan.'));
        exit;
    }

    $edit = true;
    $pesanan = array_merge($pesanan, $data);
}

$daftar_paket = ambil_paket($db);
$harga_paket = hitung_harga_paket($pesanan['penginapan'], $pesanan['transportasi'], $pesanan['servis_makanan']);
$jumlah_tagihan = hitung_jumlah_tagihan($harga_paket, $pesanan['jumlah_hari'], $pesanan['jumlah_peserta']);

$status = $_GET['status'] ?? '';
$pesan = $_GET['pesan'] ?? '';
$judul = $edit ? 'Edit Pemesanan Paket Wisata' : 'Pemesanan Paket Wisata';
$halaman_aktif = 'modifikasi';
include __DIR__ . '/partials/header.php';
?>

<section class="blok wadah halaman">
  <h1><?= $edit ? 'Edit Pemesanan Paket Wisata' : 'Form Pemesanan Paket Wisata' ?></h1>
  <p class="petunjuk">Isi data pemesanan, pilih pelayanan paket perjalanan, lalu klik <strong>Simpan</strong>.</p>

  <?php tampil_alert($status, $pesan); ?>

  <div class="booking-wrap" style="margin-top:22px;">
    <div class="booking-form">
      <h3><?= $edit ? 'Form Edit Pemesanan' : 'Form Pemesanan Paket Wisata' ?></h3>
      <form method="post" action="proses-pemesanan.php" id="formPemesanan" novalidate>
        <?php if ($edit): ?>
          <input type="hidden" name="id" value="<?= (int) $pesanan['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
          <label for="idPaket">Paket Wisata</label>
          <select id="idPaket" name="id_paket" required>
            <option value="">-- Pilih Paket Wisata --</option>
            <?php foreach ($daftar_paket as $paket): ?>
              <option value="<?= (int) $paket['id'] ?>" <?= (int) $pesanan['id_paket'] === (int) $paket['id'] ? 'selected' : '' ?>>
                <?= e($paket['nama_paket']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="namaPemesan">Nama Pemesan</label>
          <input type="text" id="namaPemesan" name="nama_pemesan" value="<?= e($pesanan['nama_pemesan']) ?>"
            placeholder="Masukkan nama pemesan" required>
        </div>

        <div class="form-group">
          <label for="nomorHp">Nomor HP/Telp</label>
          <input type="tel" id="nomorHp" name="nomor_hp" value="<?= e($pesanan['nomor_hp']) ?>"
            placeholder="Contoh: 081234567890" required>
        </div>

        <div class="form-group">
          <label for="tanggalPesan">Tanggal Pesan</label>
          <input type="date" id="tanggalPesan" name="tanggal_pesan" value="<?= e($pesanan['tanggal_pesan']) ?>" required>
        </div>

        <div class="form-group">
          <label for="jumlahHari">Waktu Pelaksanaan Perjalanan (Hari)</label>
          <input type="number" id="jumlahHari" name="jumlah_hari" min="1" value="<?= (int) $pesanan['jumlah_hari'] ?>" required>
        </div>

        <div class="form-group">
          <label>Pelayanan Paket Perjalanan</label>
          <div class="layanan-group">
            <label class="layanan-item" for="penginapan">
              <input type="checkbox" id="penginapan" name="penginapan" value="1" <?= $pesanan['penginapan'] ? 'checked' : '' ?>>
              Penginapan
              <span class="harga-layanan">Rp 1.000.000</span>
            </label>
            <label class="layanan-item" for="transportasi">
              <input type="checkbox" id="transportasi" name="transportasi" value="1" <?= $pesanan['transportasi'] ? 'checked' : '' ?>>
              Transportasi
              <span class="harga-layanan">Rp 1.200.000</span>
            </label>
            <label class="layanan-item" for="servisMakanan">
              <input type="checkbox" id="servisMakanan" name="servis_makanan" value="1" <?= $pesanan['servis_makanan'] ? 'checked' : '' ?>>
              Servis/Makanan
              <span class="harga-layanan">Rp 500.000</span>
            </label>
          </div>
        </div>

        <div class="form-group">
          <label for="jumlahPeserta">Jumlah Peserta</label>
          <input type="number" id="jumlahPeserta" name="jumlah_peserta" min="1"
            value="<?= (int) $pesanan['jumlah_peserta'] ?>" required>
        </div>

        <div class="form-group">
          <label for="hargaPaketTampil">Harga Paket Perjalanan</label>
          <input type="text" id="hargaPaketTampil" value="<?= format_rupiah($harga_paket) ?>" readonly>
        </div>

        <div class="form-group">
          <label for="jumlahTagihanTampil">Jumlah Tagihan</label>
          <input type="text" id="jumlahTagihanTampil" value="<?= format_rupiah($jumlah_tagihan) ?>" readonly>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-simpan" name="simpan">Simpan</button>
          <button type="button" class="btn-hitung" id="btnHitung">Hitung</button>
          <button type="reset" class="btn-reset" id="btnReset">Reset</button>
        </div>
      </form>
    </div>

    <div class="booking-summary">
      <h3>Ringkasan Perhitungan</h3>
      <div class="summary-item"><span>Paket</span><span id="ringkasPaket">-</span></div>
      <div class="summary-item"><span>Lama Perjalanan</span><span id="ringkasHari">-</span></div>
      <div class="summary-item"><span>Jumlah Peserta</span><span id="ringkasPeserta">-</span></div>
      <div class="summary-item"><span>Harga Paket</span><span id="ringkasHarga">-</span></div>
      <div class="summary-total" style="display:flex;justify-content:space-between;">
        <span>Jumlah Tagihan</span><span id="ringkasTagihan">-</span>
      </div>
      <p class="booking-note">
        Harga paket = total pelayanan yang dipilih.<br>
        Jumlah tagihan = lama hari &times; jumlah peserta &times; harga paket.
      </p>
    </div>
  </div>
</section>

<script>
  (function () {
    var form = document.getElementById('formPemesanan');
    if (!form) return;

    var paketSelect = document.getElementById('idPaket');
    var namaInput = document.getElementById('namaPemesan');
    var hpInput = document.getElementById('nomorHp');
    var tanggalInput = document.getElementById('tanggalPesan');
    var hariInput = document.getElementById('jumlahHari');
    var pesertaInput = document.getElementById('jumlahPeserta');
    var hargaInput = document.getElementById('hargaPaketTampil');
    var tagihanInput = document.getElementById('jumlahTagihanTampil');
    var layanan = {
      penginapan: { el: document.getElementById('penginapan'), harga: 1000000 },
      transportasi: { el: document.getElementById('transportasi'), harga: 1200000 },
      servis_makanan: { el: document.getElementById('servisMakanan'), harga: 500000 }
    };

    function formatRp(n) {
      return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitung() {
      var harga = 0;
      var dipilih = 0;
      Object.keys(layanan).forEach(function (k) {
        if (layanan[k].el.checked) {
          harga += layanan[k].harga;
          dipilih++;
        }
      });
      var hari = parseInt(hariInput.value, 10) || 0;
      var peserta = parseInt(pesertaInput.value, 10) || 0;
      var tagihan = harga * hari * peserta;
      return { harga: harga, tagihan: tagihan, hari: hari, peserta: peserta, dipilih: dipilih };
    }

    function tampilkanRingkasan(hasil) {
      hargaInput.value = formatRp(hasil.harga);
      tagihanInput.value = formatRp(hasil.tagihan);
      var paketTeks = paketSelect.options[paketSelect.selectedIndex] ? paketSelect.options[paketSelect.selectedIndex].text : '-';
      document.getElementById('ringkasPaket').textContent = paketSelect.value ? paketTeks : '-';
      document.getElementById('ringkasHari').textContent = hasil.hari + ' hari';
      document.getElementById('ringkasPeserta').textContent = hasil.peserta + ' orang';
      document.getElementById('ringkasHarga').textContent = formatRp(hasil.harga);
      document.getElementById('ringkasTagihan').textContent = formatRp(hasil.tagihan);
    }

    function perbarui() {
      tampilkanRingkasan(hitung());
    }

    [paketSelect, hariInput, pesertaInput, layanan.penginapan.el, layanan.transportasi.el, layanan.servis_makanan.el]
      .forEach(function (el) {
        el.addEventListener('change', perbarui);
        el.addEventListener('input', perbarui);
      });

    document.getElementById('btnHitung').addEventListener('click', perbarui);
    document.getElementById('btnReset').addEventListener('click', function () {
      setTimeout(perbarui, 0);
    });

    form.addEventListener('submit', function (e) {
      var hasil = hitung();
      var kosong = !paketSelect.value || !namaInput.value.trim() || !hpInput.value.trim() ||
        !tanggalInput.value || hasil.hari < 1 || hasil.peserta < 1;
      if (kosong) {
        e.preventDefault();
        alert('Data form pemesanan belum terisi.');
        return;
      }
      if (hasil.dipilih === 0) {
        e.preventDefault();
        alert('Pilih minimal satu pelayanan paket perjalanan.');
        return;
      }
      tampilkanRingkasan(hasil);
    });

    perbarui();
  })();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
