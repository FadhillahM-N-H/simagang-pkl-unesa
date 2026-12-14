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
