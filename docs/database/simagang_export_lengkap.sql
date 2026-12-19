-- SiMagang: skema basis data (SRS Bab 4.3)
-- MySQL / MariaDB, InnoDB, utf8mb4

CREATE DATABASE IF NOT EXISTS simagang_pkl
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simagang_pkl;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS nilai_dosen;
DROP TABLE IF EXISTS nilai_pembimbing;
DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS lampiran;
DROP TABLE IF EXISTS laporan;
DROP TABLE IF EXISTS magang;
DROP TABLE IF EXISTS periode_magang;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('mahasiswa','pembimbing','dosen','admin') NOT NULL,
    nomor_induk VARCHAR(30) NOT NULL DEFAULT '',
    no_hp VARCHAR(20) NOT NULL DEFAULT '',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE periode_magang (
    id INT NOT NULL AUTO_INCREMENT,
    nama_periode VARCHAR(100) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status ENUM('aktif','selesai') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE magang (
    id INT NOT NULL AUTO_INCREMENT,
    mahasiswa_id INT NOT NULL,
    pembimbing_id INT NOT NULL,
    dosen_id INT NOT NULL,
    periode_id INT NOT NULL,
    nama_perusahaan VARCHAR(150) NOT NULL,
    divisi VARCHAR(100) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status ENUM('berjalan','selesai') NOT NULL DEFAULT 'berjalan',
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_magang_mahasiswa_periode (mahasiswa_id, periode_id),
    CONSTRAINT fk_magang_mahasiswa  FOREIGN KEY (mahasiswa_id)  REFERENCES users (id),
    CONSTRAINT fk_magang_pembimbing FOREIGN KEY (pembimbing_id) REFERENCES users (id),
    CONSTRAINT fk_magang_dosen      FOREIGN KEY (dosen_id)      REFERENCES users (id),
    CONSTRAINT fk_magang_periode    FOREIGN KEY (periode_id)    REFERENCES periode_magang (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel di bawah ini dikerjakan modul Mahasiswa, Pembimbing, dan Dosen.
-- Strukturnya mengikuti SRS dan sudah siap dipakai.

CREATE TABLE laporan (
    id INT NOT NULL AUTO_INCREMENT,
    magang_id INT NOT NULL,
    tanggal DATE NOT NULL,
    minggu_ke INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    kendala TEXT NULL,
    status ENUM('draft','menunggu','disetujui','ditolak','divalidasi') NOT NULL DEFAULT 'draft',
    diverifikasi_oleh INT NULL,
    diverifikasi_at DATETIME NULL,
    divalidasi_oleh INT NULL,
    divalidasi_at DATETIME NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_laporan_magang      FOREIGN KEY (magang_id)         REFERENCES magang (id),
    CONSTRAINT fk_laporan_verifikator FOREIGN KEY (diverifikasi_oleh) REFERENCES users (id),
    CONSTRAINT fk_laporan_validator   FOREIGN KEY (divalidasi_oleh)   REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE lampiran (
    id INT NOT NULL AUTO_INCREMENT,
    laporan_id INT NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    path_file VARCHAR(255) NOT NULL,
    tipe_file VARCHAR(50) NOT NULL,
    ukuran INT NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_lampiran_laporan FOREIGN KEY (laporan_id) REFERENCES laporan (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE feedback (
    id INT NOT NULL AUTO_INCREMENT,
    laporan_id INT NOT NULL,
    user_id INT NOT NULL,
    komentar TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_feedback_laporan FOREIGN KEY (laporan_id) REFERENCES laporan (id),
    CONSTRAINT fk_feedback_user    FOREIGN KEY (user_id)    REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE nilai_pembimbing (
    id INT NOT NULL AUTO_INCREMENT,
    magang_id INT NOT NULL,
    pembimbing_id INT NOT NULL,
    nilai_disiplin DECIMAL(5,2) NOT NULL,
    nilai_kerja_sama DECIMAL(5,2) NOT NULL,
    nilai_kemampuan_teknis DECIMAL(5,2) NOT NULL,
    nilai_inisiatif DECIMAL(5,2) NOT NULL,
    nilai_akhir DECIMAL(5,2) NOT NULL,
    catatan TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nilai_pembimbing_magang (magang_id),
    CONSTRAINT fk_nilai_pembimbing_magang FOREIGN KEY (magang_id)     REFERENCES magang (id),
    CONSTRAINT fk_nilai_pembimbing_user   FOREIGN KEY (pembimbing_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE nilai_dosen (
    id INT NOT NULL AUTO_INCREMENT,
    magang_id INT NOT NULL,
    dosen_id INT NOT NULL,
    nilai_laporan DECIMAL(5,2) NOT NULL,
    nilai_keaktifan DECIMAL(5,2) NOT NULL,
    nilai_akhir DECIMAL(5,2) NOT NULL,
    catatan TEXT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nilai_dosen_magang (magang_id),
    CONSTRAINT fk_nilai_dosen_magang FOREIGN KEY (magang_id) REFERENCES magang (id),
    CONSTRAINT fk_nilai_dosen_user   FOREIGN KEY (dosen_id)  REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notifikasi (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    judul VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    tipe VARCHAR(50) NOT NULL,
    tautan VARCHAR(255) NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_notifikasi_user FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal SiMagang (dari data/*.json milik modul Admin UTS)
-- Password semua akun contoh: Simagang123 (tersimpan sebagai hash bcrypt)
USE simagang_pkl;

SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM magang;
DELETE FROM periode_magang;
DELETE FROM users;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO users (id, nama, email, password, role, nomor_induk, no_hp, is_active, created_at, updated_at) VALUES
(1, 'Administrator Prodi', 'admin@simagang.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'admin', '', '081234500001', 1, '2026-08-01 08:00:00', '2026-08-01 08:00:00'),
(2, 'Dr. Rina Kusumawati, M.Kom.', 'rina.kusumawati@unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'dosen', '198503122010122003', '081234500002', 1, '2026-08-01 08:10:00', '2026-08-01 08:10:00'),
(3, 'Bagus Prasetyo, S.T., M.T.', 'bagus.prasetyo@unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'dosen', '199001052019031012', '081234500003', 1, '2026-08-01 08:12:00', '2026-08-01 08:12:00'),
(4, 'Laila Fitriani, S.Kom., M.Kom.', 'laila.fitriani@unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'dosen', '198811202015042001', '081234500004', 1, '2026-08-01 08:15:00', '2026-08-01 08:15:00'),
(5, 'Hendra Wijaya', 'hendra@nusantaradata.co.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'pembimbing', 'NDS-0412', '081234500005', 1, '2026-08-02 09:00:00', '2026-08-02 09:00:00'),
(6, 'Maya Anggraini', 'maya.anggraini@karyadigital.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'pembimbing', '', '081234500006', 1, '2026-08-02 09:05:00', '2026-08-02 09:05:00'),
(7, 'Rudi Hartono', 'rudi.hartono@sinarlogistik.com', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'pembimbing', 'SL-2291', '081234500007', 1, '2026-08-02 09:10:00', '2026-08-02 09:10:00'),
(8, 'Sari Dewanti', 'sari.dewanti@kotacerdas.go.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'pembimbing', '', '081234500008', 0, '2026-02-01 09:00:00', '2026-07-01 10:00:00'),
(9, 'Andi Saputra', 'andi.saputra@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397101', '085712300009', 1, '2026-08-03 10:00:00', '2026-08-03 10:00:00'),
(10, 'Bella Puspitasari', 'bella.puspitasari@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397102', '085712300010', 1, '2026-08-03 10:02:00', '2026-08-03 10:02:00'),
(11, 'Citra Lestari', 'citra.lestari@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397103', '085712300011', 1, '2026-08-03 10:04:00', '2026-08-03 10:04:00'),
(12, 'Dimas Arya Nugraha', 'dimas.arya@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397104', '085712300012', 1, '2026-08-03 10:06:00', '2026-08-03 10:06:00'),
(13, 'Eka Maharani', 'eka.maharani@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397105', '085712300013', 1, '2026-08-03 10:08:00', '2026-08-03 10:08:00'),
(14, 'Fajar Ramadhan', 'fajar.ramadhan@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397106', '085712300014', 1, '2026-08-03 10:10:00', '2026-08-03 10:10:00'),
(15, 'Gita Permata Sari', 'gita.permata@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397107', '085712300015', 1, '2026-08-03 10:12:00', '2026-08-03 10:12:00'),
(16, 'Hafiz Kurniawan', 'hafiz.kurniawan@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '23091397110', '085712300016', 0, '2026-01-20 10:00:00', '2026-07-01 10:00:00'),
(17, 'Indah Wulandari', 'indah.wulandari@mhs.unesa.ac.id', '$2y$10$PzpBV.BlwdBqhWCRQV4UOuJq/tzIc.gxgMr2.f0YKQ3zg1/RIq4q2', 'mahasiswa', '24091397108', '085712300017', 1, '2026-08-03 10:14:00', '2026-08-03 10:14:00');

INSERT INTO periode_magang (id, nama_periode, tanggal_mulai, tanggal_selesai, status, created_at) VALUES
(1, 'Magang Genap 2025/2026', '2026-02-02', '2026-06-26', 'selesai', '2026-01-10 08:00:00'),
(2, 'Magang Gasal 2026/2027', '2026-08-31', '2026-12-18', 'aktif', '2026-08-01 08:00:00'),
(3, 'Magang Mandiri Gasal 2026/2027', '2026-10-05', '2027-01-29', 'aktif', '2026-09-15 08:00:00');

INSERT INTO magang (id, mahasiswa_id, pembimbing_id, dosen_id, periode_id, nama_perusahaan, divisi, tanggal_mulai, tanggal_selesai, status, created_at) VALUES
(1, 16, 8, 2, 1, 'Dinas Kominfo Kota Cerdas', 'Pengembangan Aplikasi', '2026-02-02', '2026-06-26', 'selesai', '2026-01-25 09:00:00'),
(2, 9, 5, 2, 2, 'PT Nusantara Data Solusi', 'Data Engineering', '2026-08-31', '2026-12-18', 'berjalan', '2026-08-20 09:00:00'),
(3, 10, 5, 2, 2, 'PT Nusantara Data Solusi', 'Business Intelligence', '2026-08-31', '2026-12-18', 'berjalan', '2026-08-20 09:05:00'),
(4, 11, 6, 3, 2, 'CV Karya Digital Kreatif', 'UI/UX Design', '2026-08-31', '2026-12-11', 'berjalan', '2026-08-21 10:00:00'),
(5, 12, 7, 4, 2, 'PT Sinar Logistik Indonesia', 'IT Support', '2026-09-07', '2026-12-18', 'berjalan', '2026-08-22 11:00:00'),
(6, 13, 6, 3, 3, 'CV Karya Digital Kreatif', 'Web Development', '2026-10-05', '2027-01-29', 'berjalan', '2026-09-28 13:00:00');

-- ===== Data contoh laporan dan nilai (dari seed_dosen.sql) =====
-- Data contoh laporan dan nilai untuk mencoba modul Dosen.
-- Impor SEKALI setelah simagang_export.sql. Login: rina.kusumawati@unesa.ac.id
SET NAMES utf8mb4;
USE simagang_pkl;

INSERT INTO laporan (id, magang_id, tanggal, minggu_ke, judul, deskripsi, kendala, status,
    diverifikasi_oleh, diverifikasi_at, divalidasi_oleh, divalidasi_at, created_at, updated_at) VALUES
-- Andi: minggu 13 sudah divalidasi, minggu 14 siap, minggu 15 belum siap
(9001, 2, '2026-11-23', 13, 'Mempelajari alur data gudang', 'Membaca dokumentasi pipeline harian.', NULL, 'divalidasi', 5, '2026-11-24 16:00:00', 2, '2026-11-30 09:00:00', '2026-11-23 17:00:00', '2026-11-30 09:00:00'),
(9002, 2, '2026-11-30', 14, 'Membuat skrip pembersihan data', 'Menghapus baris ganda pada data transaksi.', 'Format tanggal tidak seragam.', 'disetujui', 5, '2026-12-01 16:00:00', NULL, NULL, '2026-11-30 17:00:00', '2026-12-01 16:00:00'),
(9003, 2, '2026-12-02', 14, 'Menguji skrip pada data sampel', 'Membandingkan hasil dengan data sumber.', NULL, 'disetujui', 5, '2026-12-03 16:00:00', NULL, NULL, '2026-12-02 17:00:00', '2026-12-03 16:00:00'),
(9004, 2, '2026-12-07', 15, 'Menjadwalkan pipeline', 'Mengatur jadwal jalan otomatis tiap malam.', NULL, 'disetujui', 5, '2026-12-08 16:00:00', NULL, NULL, '2026-12-07 17:00:00', '2026-12-08 16:00:00'),
(9005, 2, '2026-12-10', 15, 'Menulis dokumentasi pipeline', 'Menyusun langkah pemulihan bila gagal.', NULL, 'menunggu', NULL, NULL, NULL, NULL, '2026-12-10 17:00:00', '2026-12-10 17:00:00'),
-- Bella: minggu 14 ada yang ditolak, minggu 15 siap, minggu 16 masih draft
(9006, 3, '2026-12-01', 14, 'Rancangan dashboard penjualan', 'Membuat sketsa tata letak dashboard.', NULL, 'ditolak', 5, '2026-12-02 16:00:00', NULL, NULL, '2026-12-01 17:00:00', '2026-12-02 16:00:00'),
(9007, 3, '2026-12-08', 15, 'Membuat grafik tren bulanan', 'Menghubungkan data ke grafik garis.', NULL, 'disetujui', 5, '2026-12-09 16:00:00', NULL, NULL, '2026-12-08 17:00:00', '2026-12-09 16:00:00'),
(9008, 3, '2026-12-14', 16, 'Persiapan presentasi', 'Menyusun bahan presentasi akhir.', NULL, 'draft', NULL, NULL, NULL, NULL, '2026-12-14 08:00:00', '2026-12-14 08:00:00'),
-- Hafiz (periode lalu): sudah divalidasi dan dinilai
(9009, 1, '2026-06-15', 20, 'Serah terima aplikasi', 'Menyerahkan kode dan panduan pemakaian.', NULL, 'divalidasi', 8, '2026-06-16 16:00:00', 2, '2026-06-19 09:00:00', '2026-06-15 17:00:00', '2026-06-19 09:00:00');

INSERT INTO nilai_pembimbing (magang_id, pembimbing_id, nilai_disiplin, nilai_kerja_sama,
    nilai_kemampuan_teknis, nilai_inisiatif, nilai_akhir, catatan, created_at, updated_at) VALUES
(1, 8, 85, 88, 82, 80, 83.75, '', '2026-06-25 10:00:00', '2026-06-25 10:00:00');

INSERT INTO nilai_dosen (magang_id, dosen_id, nilai_laporan, nilai_keaktifan, nilai_akhir, catatan, created_at, updated_at) VALUES
(1, 2, 85, 90, 87, 'Laporan rapi.', '2026-06-26 10:00:00', '2026-06-26 10:00:00');
