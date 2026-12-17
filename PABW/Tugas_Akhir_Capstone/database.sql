-- database.sql - Script pembuatan database wisata Panyaweuyan
-- Jalankan di phpMyAdmin atau melalui command line MariaDB/MySQL

CREATE DATABASE IF NOT EXISTS wisata_panyaweuyan
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE wisata_panyaweuyan;

CREATE TABLE IF NOT EXISTS paket_wisata (
    id INT NOT NULL AUTO_INCREMENT,
    nama_paket VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    video VARCHAR(255) DEFAULT NULL,
    poster VARCHAR(255) DEFAULT NULL,
    youtube_url VARCHAR(255) DEFAULT NULL,
    urutan INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

CREATE TABLE IF NOT EXISTS pemesanan (
    id INT NOT NULL AUTO_INCREMENT,
    id_paket INT DEFAULT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    nomor_hp VARCHAR(25) NOT NULL,
    tanggal_pesan DATE NOT NULL,
    jumlah_hari INT NOT NULL,
    penginapan TINYINT(1) NOT NULL DEFAULT 0,
    transportasi TINYINT(1) NOT NULL DEFAULT 0,
    servis_makanan TINYINT(1) NOT NULL DEFAULT 0,
    jumlah_peserta INT NOT NULL,
    harga_paket BIGINT NOT NULL,
    jumlah_tagihan BIGINT NOT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_pemesanan_paket (id_paket),
    CONSTRAINT fk_pemesanan_paket FOREIGN KEY (id_paket)
        REFERENCES paket_wisata (id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=1;

-- Data awal paket wisata
INSERT INTO paket_wisata (id, nama_paket, deskripsi, gambar, video, poster, youtube_url, urutan) VALUES
(1,
 'Paket Santai Keluarga',
 'Berjalan santai menikmati pemandangan terasering, berfoto di spot favorit, dan menikmati hidangan khas desa bersama keluarga.',
 'foto/paket-keluarga.jpg',
 'video/video-wisata-1.mp4',
 'foto/poster-video-1.jpg',
 'https://www.youtube.com/results?search_query=terasering+panyaweuyan',
 1),
(2,
 'Paket Sunrise Trekking',
 'Perjalanan pagi menyusuri jalur terasering untuk menyaksikan matahari terbit di atas hamparan sawah dan kabut Gunung Ciremai.',
 'foto/paket-sunrise.jpg',
 'video/video-wisata-2.mp4',
 'foto/poster-video-2.jpg',
 'https://www.youtube.com/results?search_query=terasering+panyaweuyan+sunrise',
 2),
(3,
 'Paket Fotografi & Kuliner',
 'Tur khusus pemburu foto dengan pemandu lokal, dilanjutkan mencicipi kuliner khas Majalengka di akhir perjalanan.',
 'foto/paket-kuliner.jpg',
 'video/video-wisata-3.mp4',
 'foto/poster-video-3.jpg',
 'https://www.youtube.com/results?search_query=terasering+panyaweuyan+kuliner',
 3)
ON DUPLICATE KEY UPDATE
 nama_paket = VALUES(nama_paket),
 deskripsi = VALUES(deskripsi),
 gambar = VALUES(gambar),
 video = VALUES(video),
 poster = VALUES(poster),
 youtube_url = VALUES(youtube_url),
 urutan = VALUES(urutan);
