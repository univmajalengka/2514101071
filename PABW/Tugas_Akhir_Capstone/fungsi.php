    <?php
    require_once __DIR__ . '/koneksi.php';

    const HARGA_PENGINAPAN = 1000000;
    const HARGA_TRANSPORTASI = 1200000;
    const HARGA_SERVIS_MAKANAN = 500000;

    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }

    function format_rupiah($angka)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }

    function hitung_harga_paket($penginapan, $transportasi, $servis_makanan)
    {
        $harga = 0;
        if ($penginapan) {
            $harga += HARGA_PENGINAPAN;
        }
        if ($transportasi) {
            $harga += HARGA_TRANSPORTASI;
        }
        if ($servis_makanan) {
            $harga += HARGA_SERVIS_MAKANAN;
        }
        return $harga;
    }

    function hitung_jumlah_tagihan($harga_paket, $jumlah_hari, $jumlah_peserta)
    {
        return $harga_paket * $jumlah_hari * $jumlah_peserta;
    }

    function ambil_paket($db)
    {
        $hasil = mysqli_query($db, "SELECT * FROM paket_wisata ORDER BY urutan, id");
        if (!$hasil) {
            return [];
        }
        return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
    }

    function render_kartu_paket(array $paket)
    {
        $id = (int) $paket['id'];
        $nama = e($paket['nama_paket']);
        $deskripsi = e($paket['deskripsi']);
        $gambar = e($paket['gambar']);
        $video = e($paket['video'] ?? '');
        $poster = e($paket['poster'] ?? '');
        $youtube = e($paket['youtube_url'] ?? '');

        $html = '<article class="kartu">';
        $html .= '<div class="kartu-gambar">';
        $html .= '<img src="' . $gambar . '" alt="' . $nama . '" loading="lazy">';
        $html .= '</div>';
        $html .= '<div class="kartu-body">';
        $html .= '<h3>' . $nama . '</h3>';
        $html .= '<p>' . $deskripsi . '</p>';
        $html .= '<div class="paket-aksi">';
        if ($video !== '') {
            $html .= '<button type="button" class="btn-kecil btn-tonton" data-video="' . $video . '" data-poster="' . $poster . '" data-judul="' . $nama . '">&#9654; Tonton Video</button>';
        }
        if ($youtube !== '') {
            $html .= '<a class="btn-kecil" href="' . $youtube . '" target="_blank" rel="noopener">Link YouTube</a>';
        }
        $html .= '<a class="btn btn-hijau" href="pemesanan.php?id_paket=' . $id . '">Daftar Paket</a>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</article>';

        return $html;
    }

    function tampil_alert($status, $pesan)
    {
        if (empty($status) || empty($pesan)) {
            return;
        }
        $kelas = ($status === 'sukses') ? 'alert-sukses' : 'alert-gagal';
        echo '<div class="alert ' . $kelas . '">' . e($pesan) . '</div>';
    }
    ?>
