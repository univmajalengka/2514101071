# Pertemuan 10-11 — Tugas 3: Menangani Error di Aplikasi Pendaftaran Siswa

Program pendaftaran siswa baru dengan 4 file (Form-daftar.php, proses-pendaftaran-2.php, koneksi.php, calon_siswa.sql) yang telah diperbaiki dari berbagai error (parse error, warning, SQL Injection, dan masalah HTML/database).

## File

| File | Keterangan |
|------|------------|
| `Form-daftar.php` | Tampilan formulir pendaftaran (HTML5, validasi `required`) |
| `proses-pendaftaran-2.php` | Penyimpanan data ke database (prepared statement, validasi input) |
| `koneksi.php` | Koneksi ke database MySQL |
| `calon_siswa.sql` | Script pembuatan database dan tabel `calon_siswa` |
| `index.php` | Halaman status hasil pendaftaran (sukses/gagal) |
| `LAPORAN_ERROR.md` | Laporan lengkap analisis error (tabel: file, pesan error, penyebab, perbaikan) |

## Error yang Diperbaiki

1. `koneksi.php` — parse error karena karakter `- ?>` (dihapus)
2. `proses-pendaftaran-2.php` — variabel `sekolah` tanpa `$` → parse error (ditambahkan `$`)
3. `proses-pendaftaran-2.php` — warning `Undefined array key` (validasi + null coalescing)
4. `proses-pendaftaran-2.php` — SQL Injection → prepared statement (`mysqli_prepare` + `bind_param`)
5. `proses-pendaftaran-2.php` — tidak ada `exit` setelah `header()` (ditambahkan)
6. `calon_siswa.sql` — tidak ada `CREATE DATABASE`, `INT(11)` deprecated, collate lama (diperbaiki)
7. `Form-daftar.php` — `<DOCTYPE >` tidak valid, `id`/`required` hilang (diperbaiki HTML5)

## Cara Menjalankan

1. Buat database dan tabel:
   ```bash
   mysql -u root < calon_siswa.sql
   ```
2. Jalankan PHP server:
   ```bash
   php -S 127.0.0.1:8080
   ```
3. Buka `http://127.0.0.1:8080/Form-daftar.php`, isi form, klik **Daftar**.

> Sesuaikan `$password` di `koneksi.php` dengan password root MySQL Anda (kosongkan jika tidak ada password).
