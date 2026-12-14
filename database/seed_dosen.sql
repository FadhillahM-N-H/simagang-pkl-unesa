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
