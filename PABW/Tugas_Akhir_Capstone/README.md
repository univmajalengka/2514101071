# Tugas Akhir Capstone — Aplikasi Pemesanan Paket Wisata Terasering Panyaweuyan

Aplikasi web sederhana berbasis PHP dan MariaDB/MySQL untuk mengelola data paket wisata dan pemesanan paket wisata di Terasering Panyaweuyan, Majalengka.

## Fitur

1. **Halaman Beranda** — hero slideshow, navigasi menu aplikasi, dan daftar paket wisata berisi gambar, deskripsi, tombol tonton video lokal, serta tautan YouTube.
2. **Daftar Paket Wisata** — halaman khusus menampilkan seluruh paket wisata.
3. **Pemesanan Paket Wisata** — form pemesanan dengan pilihan paket, data pemesan, tanggal, lama perjalanan, pelayanan (penginapan, transportasi, servis/makanan), jumlah peserta, serta perhitungan otomatis harga paket dan jumlah tagihan.
4. **Modifikasi Pesanan** — tabel daftar pesanan dengan tombol **Edit** (form terisi otomatis) dan **Delete** (dengan konfirmasi "Anda yakin akan hapus?").

## Struktur File

| File | Keterangan |
|------|------------|
| `index.php` | Halaman beranda + daftar paket wisata |
| `daftar-paket.php` | Halaman daftar paket wisata |
| `pemesanan.php` | Form pemesanan (tambah baru & edit berdasarkan `?id=`) |
| `proses-pemesanan.php` | Validasi dan penyimpanan data pemesanan (prepared statement) |
| `modifikasi.php` | Tabel daftar pesanan + aksi edit/hapus |
| `hapus-pesanan.php` | Proses hapus pesanan |
| `koneksi.php` | Koneksi database MariaDB/MySQL |
| `fungsi.php` | Fungsi bantu: format rupiah, perhitungan harga, ambil paket |
| `database.sql` | Script pembuatan database, tabel, dan data awal paket wisata |
| `partials/header.php` | Header dan navigasi bersama |
| `partials/footer.php` | Footer, tombol tema, dan modal video |
| `assets/style.css` | Stylesheet tema Terasering Panyaweuyan |
| `foto/` | Gambar paket dan pendukung |
| `video/` | Video promosi paket wisata |

## Aturan Perhitungan

| Pelayanan | Harga |
|-----------|-------|
| Penginapan | Rp 1.000.000 |
| Transportasi | Rp 1.200.000 |
| Servis/Makanan | Rp 500.000 |

- **Harga Paket Perjalanan** = jumlah harga pelayanan yang dipilih.
- **Jumlah Tagihan** = lama perjalanan (hari) × jumlah peserta × harga paket.

Contoh: 2 hari, 2 peserta, penginapan + transportasi → harga paket Rp 2.200.000, jumlah tagihan = 2 × 2 × Rp 2.200.000 = Rp 8.800.000.

## Validasi Form

- Semua field wajib diisi; jika belum lengkap muncul pesan "Data form pemesanan belum terisi."
- Minimal satu pelayanan paket perjalanan harus dipilih.
- Validasi dilakukan di sisi klien (JavaScript) dan server (PHP).
- Query menggunakan prepared statement untuk mencegah SQL Injection.

## Cara Menjalankan

1. Buat database dan tabel:
   ```bash
   mysql -u root < database.sql
   ```
2. Sesuaikan kredensial di `koneksi.php` (default: user `root`, password kosong, database `wisata_panyaweuyan`).
3. Jalankan PHP server dari folder ini:
   ```bash
   php -S 127.0.0.1:8080
   ```
4. Buka `http://127.0.0.1:8080/index.php` di browser.

> Pastikan ekstensi `mysqli` aktif dan MariaDB/MySQL berjalan.
