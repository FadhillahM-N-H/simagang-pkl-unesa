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
