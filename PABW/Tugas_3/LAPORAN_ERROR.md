# LAPORAN ANALISIS ERROR — Tugas 3 PABW

**Mata Kuliah:** Pemrograman Aplikasi Berbasis Web (PABW)  
**Tugas:** Menangani Error di Aplikasi (Formulir Pendaftaran Siswa Baru)  
**Environment yang diuji:** PHP 8.4.21 (Laravel Herd), MySQL 9.6.0 (Homebrew), root tanpa password

---

## 1. Ringkasan

Program asli yang disediakan dalam `Tugas Pertemuan 10-11.docx.md` terdiri dari 4 file (`Form-daftar.php`, `proses-pendaftaran-2.php`, `koneksi.php`, `calon_siswa.sql`). Setelah dijalankan, ditemukan beberapa error yang mencegah program berjalan dengan baik, mulai dari parse error (sintaks), warning saat runtime, hingga kerentanan SQL Injection.

Semua error telah direproduksi secara nyata (via `php -l`, server PHP internal, dan pengiriman form) sebelum diperbaiki. Versi hasil perbaiki tersisa dalam folder `Tugas_3/` ini.

---

## 2. Tabel Identifikasi Error

| No | File | Pesan Error (yang teridentifikasi) | Penyebab | Perbaikan yang dilakukan |
|----|------|------------------------------------|----------|--------------------------|
| 1 | `koneksi.php` | `Parse error: syntax error, unexpected token ";"` (baris `- ?>`) | Karakter `-` di baris sebelum `?>` bukan kode PHP yang valid, menyebabkan parse error. | Menghapus baris `- ?>`, sehingga file diakhiri dengan `?>` yang benar. |
| 2 | `proses-pendaftaran-2.php` | `Parse error: syntax error, unexpected token "="` (baris `sekolah = ...`) | Variabel `$sekolah` ditulis tanpa tanda `$` (`sekolah = $_POST[...]`), PHP mengira `sekolah` adalah konstanta. | Menambahkan `$` sehingga menjadi `$sekolah = $_POST['sekolah_asal'];`. |
| 3 | `proses-pendaftaran-2.php` | `Warning: Undefined array key "jenis_kelamin"` | Field `jenis_kelamin` tidak diopsi; mengakses `$_POST['jenis_kelamin']` tanpa cek apakah ada. | Menambahkan `$_POST['jenis_kelamin'] ?? ''` dan validasi semua field wajib diisi. |
| 4 | `proses-pendaftaran-2.php` | (Tidak ada pesan langsung, tetapi berbahaya) **SQL Injection** | Nilai `$_POST` langsung dirantai ke dalam query string (`"$nama"`, `$alamat`, dst.), membuka celasuntikan perintah SQL berbahaya. | Menggunakan **prepared statement** (`mysqli_prepare` + `mysqli_stmt_bind_param` dengan tipe `"sssss"`). |
| 5 | `proses-pendaftaran-2.php` | (Tidak ada pesan, logic error) Query tidak dieksekusi dengan benar | Kata kunci `VALUE` (harus `VALUES`) dan tidak ada penanganan `mysqli_error` saat query gagal. | Mengganti `VALUE` → `VALUES`, menampilkan `mysqli_error($db)` saat gagal. |
| 6 | `proses-pendaftaran-2.php` | (Tidak ada pesan, logic error) Script berjalan lanjut setelah `header()` | Tidak ada `exit;` setelah `header('Location: ...')`, sehingga eksekusi tetap melanjutkan. | Menambahkan `exit;` setelah setiap `header('Location: ...')`. |
| 7 | `koneksi.php` | (Koneksi gagal di beberapa environment) Password `"12345"` | Kredensial hardcoded dengan password yang tidak sesuai environment (di sini root tanpa password). | Password diubah ke `""` (disesuaikan) dan ditambahkan komentar pengaturan. |
| 8 | `koneksi.php` | (Karakter aneh di database) Tidak ada pengaturan charset | Data berhuruf Indonesia disimpan tanpa encoding yang jelas. | Menambahkan `mysqli_set_charset($db, "utf8mb4");`. |
| 9 | `Form-daftar.php` | (Masalah HTML, bukan PHP) `<DOCTYPE >` bukan deklarasi yang valid | Penulisan doctype salah, memicu quirks mode pada browser. | Diganti menjadi `<!DOCTYPE html>`. |
| 10 | `Form-daftar.php` | (Masalah HTML) `for` pada `<label>` tidak cocok dengan `id` input | Input tidak memiliki atribut `id`, sehingga label tidak terhubung ke input (aksesibilitas). | Menambahkan `id` pada setiap input yang cocok dengan `for` label. |
| 11 | `Form-daftar.php` | (Masalah HTML) Form dapat dikirim dengan field kosong | Tidak ada atribut `required` pada input wajib. | Menambahkan `required` pada semua field wajib. |
| 12 | `calon_siswa.sql` | (Tabel tidak terbentuk kalau database belum ada) Tidak ada `CREATE DATABASE` | Script hanya berisi `CREATE TABLE`, akan gagal jika database `pendaftaran_siswa` belum dibuat. | Menambahkan `CREATE DATABASE IF NOT EXISTS` dan `USE pendaftaran_siswa;`. |
| 13 | `calon_siswa.sql` | (Peringatan MySQL 8+) `INT(11)` display width deprecated | `INT(11)` adalah fitur usang di MySQL 8+/9+. | Diganti menjadi `INT` (tanpa display width). |
| 14 | `calon_siswa.sql` | (Karakter aneh) Collate `latin1_swedish_ci` | Encoding lama yang kurang cocok untuk teks Indonesia/UTF-8. | Diganti menjadi `utf8mb4_unicode_ci`. |
| 15 | (Integrasi) | Redirect ke `index.php` yang tidak ada | File `index.php` tidak disertakan dalam tugas asli, sehingga setelah submit akan 404. | Membuat `index.php` sederhana untuk menampilkan status sukses/gagal. |

---

## 3. Detail Penjelasan Error & Jawaban

### 3.1 Parse Error di `koneksi.php` (Baris `- ?>`)
**Pesan:** `Parse error: syntax error, unexpected token ";"`  
**Penyebab:** Pada baris terakhir terdapat `- ?>`. Tanda `-` di depan penutup PHP bukan sintaks yang valid, sehingga PHP gagal mem-parsing file sebelum eksekusi dimulai.  
**Jawaban:** Hapus karakter `-` sehingga file diakhiri dengan `?>` yang standar.

### 3.2 Parse Error di `proses-pendaftaran-2.php` (Variabel tanpa `$`)
**Pesan:** `Parse error: syntax error, unexpected token "="`  
**Penyebab:** Baris `sekolah = $_POST['sekolah_asal'];` lupa menuliskan tanda `$` di depan `sekolah`. PHP menginterpretasikan `sekolah` sebagai konstanta (bukan variabel), sehingga bertemu dengan operator `=` yang tidak valid pada konteks itu.  
**Jawaban:** Tambahkan `$` → `$sekolah = $_POST['sekolah_asal'];`.

### 3.3 Warning Undefined Array Key
**Pesan:** `Warning: Undefined array key "jenis_kelamin"`  
**Penyebab:** Ketika user submit form tanpa memilih jenis kelamin, kunci `jenis_kelamin` tidak ada di `$_POST`. Mengaksesnya langsung memicu warning di PHP 8.  
**Jawaban:** Gunakan null coalescing `?? ''` dan tambahkan validasi bahwa semua field wajib terisi sebelum memproses query.

### 3.4 SQL Injection
**Penyebab:** Query asli menggunakan interpolasi string:
```php
$sql = "INSERT INTO calon_siswa (...) VALUES ('$nama', '$alamat', ...)";
```
Seranggan dapat memasukkan perintah SQL berbahaya melalui input form (mis. `' OR '1'='1`).  
**Jawaban:** Menggunakan prepared statement dengan `mysqli_prepare` dan `mysqli_stmt_bind_param("sssss", ...)` sehingga data dipisahkan dari struktur query.

### 3.5 Redirect Tanpa `exit`
**Penyebab:** Setelah `header('Location: ...')`, script tetap dieksekusi baris berikutnya, yang dapat menyebabkan perilaku tak terduga.  
**Jawaban:** Selalu sertakan `exit;` segera setelah `header('Location: ...')`.

### 3.6 Script Tabel / Database
**Penyebab:** SQL asli tidak membuat database, menggunakan `INT(11)` (deprecated), dan collate lama.  
**Jawaban:** Tambahkan `CREATE DATABASE IF NOT EXISTS`, `USE`, ganti `INT(11)` → `INT`, dan collate → `utf8mb4_unicode_ci`.

---

## 4. Daftar File dalam Folder `Tugas_3/`

| File | Keterangan |
|------|------------|
| `koneksi.php` | Koneksi database (perbaiki parse error, charset utf8mb4, error reporting) |
| `Form-daftar.php` | Tampilan form pendaftaran (DOCTYPE html, id/label, required, validasi HTML5) |
| `proses-pendaftaran-2.php` | Proses penyimpanan (prepared statement, validasi, exit setelah header) |
| `calon_siswa.sql` | Script pembuatan database dan tabel (utf8mb4, INT, CREATE DATABASE) |
| `index.php` | Halaman status hasil pendaftaran (sukses/gagal) |

---

## 5. Cara Menjalankan & Uji Coba

1. Pastikan MySQL menyala dan dapat diakses user `root` (tanpa password, atau sesuaikan `$password` di `koneksi.php`).
2. Buat database dan tabel:
   ```bash
   mysql -u root < calon_siswa.sql
   ```
3. Jalankan PHP server internal di folder `Tugas_3/`:
   ```bash
   php -S 127.0.0.1:8080
   ```
4. Buka browser ke `http://127.0.0.1:8080/Form-daftar.php`, isi form, lalu klik **Daftar**.
5. Hasil: data tersimpan di tabel `calon_siswa` dan dialihkan ke `index.php?status=sukses`.

**Hasil uji coba yang dilakukan:**
- `php -l` pada semua file PHP → **No syntax errors detected**.
- Submit form lengkap → data berhasil masuk tabel (id terisi otomatis).
- Submit tanpa memilih jenis kelamin → terdeteksi validasi, tidak tersimpan, pesan "Semua field wajib diisi".
- Tidak terdapat warning/error saat runtime pada versi yang sudah diperbaiki.

---

## 6. Kesimpulan

Error utama pada program asli adalah **parse error** (karakter `- ?>` di `koneksi.php` dan variabel `sekolah` tanpa `$` di `proses-pendaftaran-2.php`) yang mencegah program berjalan sama sekali. Selain itu terdapat **warning runtime** (undefined array key), **kerentanan SQL Injection**, dan berbagai masalah HTML/tabel. Semua telah diperbaiki dengan menerapkan prinsip penulisan kode yang baik: validasi input, prepared statement, charset UTF-8, dan struktur HTML yang benar.

---
