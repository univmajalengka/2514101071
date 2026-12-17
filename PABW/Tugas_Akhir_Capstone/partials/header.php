<?php
if (!isset($judul)) {
    $judul = 'Terasering Panyaweuyan';
}
if (!isset($halaman_aktif)) {
    $halaman_aktif = '';
}
function menu_aktif($halaman, $halaman_aktif)
{
    return $halaman === $halaman_aktif ? ' aktif' : '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul) ?> | Terasering Panyaweuyan</title>
  <meta name="description"
    content="Sistem pengelolaan paket wisata dan pemesanan Terasering Panyaweuyan, Majalengka, Jawa Barat.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>
  <header>
    <nav class="wadah" aria-label="Navigasi utama">
      <span class="brand">Terasering <span>Panyaweuyan</span></span>
      <button class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="menu"
        aria-label="Buka menu">&#9776;</button>
      <ul class="menu" id="menu">
        <li><a href="index.php" class="nav-link<?= menu_aktif('beranda', $halaman_aktif) ?>">Beranda</a></li>
        <li><a href="daftar-paket.php" class="nav-link<?= menu_aktif('paket', $halaman_aktif) ?>">Daftar Paket Wisata</a></li>
        <li><a href="modifikasi.php" class="nav-link<?= menu_aktif('modifikasi', $halaman_aktif) ?>">Modifikasi Pesanan</a></li>
      </ul>
    </nav>
  </header>
  <main>
