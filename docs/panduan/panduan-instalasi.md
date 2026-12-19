# Panduan Instalasi SiMagang

## Kebutuhan

- PHP 8.1 atau lebih baru (ekstensi PDO MySQL dan mbstring)
- MySQL atau MariaDB
- Composer
- Laragon (disarankan) atau server bawaan PHP

## Langkah (Laragon)

1. Salin folder proyek ke `C:\laragon\www\simagang-pkl-unesa`, lalu nyalakan Laragon (Start All).
2. Buka terminal Laragon di folder proyek, jalankan `composer install`.
3. Impor database. Pakai **`docs/database/simagang_export_lengkap.sql`**: berisi skema, akun, periode, assignment, dan contoh laporan serta nilai. Lewat terminal: `mysql -u root < docs/database/simagang_export_lengkap.sql`, atau impor lewat phpMyAdmin atau HeidiSQL.
4. Salin `.env.example` menjadi `.env`. Nilai bawaannya cocok untuk Laragon (user `root`, tanpa password).
5. Buka `http://localhost/simagang-pkl-unesa/public/`.

Tanpa Apache, bisa memakai server bawaan PHP: `php -S localhost:8000 -t public`, lalu buka `http://localhost:8000/`.

## Catatan

- Jangan mengimpor `database/seed_dosen.sql` lagi setelah memakai `simagang_export_lengkap.sql`, karena datanya sudah termasuk dan akan bentrok.
- Bila link atau redirect salah, isi `APP_BASE` di `.env`, contoh `/simagang-pkl-unesa/public`.
- Folder `storage/uploads/` harus bisa ditulis oleh PHP (tempat lampiran laporan disimpan).
