# SiMagang: Sistem Monitoring PKL UNESA

UAS Pemrograman Web, D4 Manajemen Informatika 2025A, kelompok A10.
Aplikasi web untuk mencatat, memeriksa, dan menilai kegiatan magang mahasiswa. Dibuat dengan HTML, CSS, JavaScript (jQuery), PHP, dan MySQL. Class PHP dikelola dengan Composer. Tidak memakai framework PHP.

Link video presentasi: _(isi setelah diunggah ke YouTube)_

## Anggota dan modul

| Anggota | NIM | Modul | Status |
|---|---|---|---|
| Fadhillah Muhammad Nur Hafiz | 25091397004 | Admin | Selesai: login, dashboard, kelola akun, periode dan assignment |
| Ashilah Zahirah Haq | 25091397033 | Mahasiswa | Belum diisi |
| Rafif Edyna Zada Ramadhan | 25091397026 | Dosen | Belum diisi |
| (belum ditentukan) | | Pembimbing Magang | Belum diisi |

## Cara menjalankan (Laragon)

1. Salin folder proyek ini ke `C:\laragon\www\simagang-pkl-unesa`. Nyalakan Laragon (Start All).
2. Buka terminal Laragon di folder proyek, jalankan `composer install`.
3. Impor database. Buka phpMyAdmin atau HeidiSQL, lalu impor `database/simagang_export.sql`. File ini sudah membuat database `simagang_pkl` beserta data contoh. Lewat terminal: `mysql -u root < database/simagang_export.sql`.
4. Salin `.env.example` menjadi `.env`. Nilai bawaannya sudah cocok untuk Laragon.
5. Buka `http://localhost/simagang-pkl-unesa/public/`.

Tanpa Apache, bisa juga memakai server bawaan PHP: `php -S localhost:8000 -t public`, lalu buka `http://localhost:8000/`.

Kebutuhan: PHP 8.1 atau lebih baru (ekstensi PDO MySQL dan mbstring), MySQL atau MariaDB, Composer.

## Akun contoh

Password semua akun contoh: `Simagang123`

| Role | Email |
|---|---|
| Admin | admin@simagang.ac.id |
| Dosen | rina.kusumawati@unesa.ac.id |
| Pembimbing Magang | hendra@nusantaradata.co.id |
| Mahasiswa | andi.saputra@mhs.unesa.ac.id |

Login dengan role selain Admin akan masuk ke halaman sementara "modul belum tersedia".

## Struktur folder

```
simagang-pkl-unesa/
├── composer.json            autoload PSR-4: App\ => src/
├── bootstrap.php            dimuat semua halaman: autoload, .env, sesi
├── .env.example
├── public/                  document root
│   ├── index.php            landing page
│   ├── login.php, logout.php
│   ├── admin/               shell dan halaman modul Admin (halaman dimuat dengan Ajax)
│   │   ├── index.php
│   │   └── pages/           dashboard, kelola-akun, tambah-akun, periode-assignment
│   ├── mahasiswa/           kosong (halaman sementara)
│   ├── pembimbing/          kosong (halaman sementara)
│   ├── dosen/               kosong (halaman sementara)
│   ├── api/admin/           endpoint Ajax modul Admin (balasan JSON)
│   └── assets/              css, js, img, vendor (Font Awesome dan Poppins)
├── templates/               potongan tampilan bersama
├── src/
│   ├── Core/                Config, Url, Database, Session, Auth, Response, Validator
│   ├── Models/              User, Periode, Magang
│   └── Services/            AkunService, AssignmentService
├── database/
│   ├── schema.sql           9 tabel sesuai SRS
│   ├── seed.sql             data contoh
│   └── simagang_export.sql  schema + seed, siap diimpor
├── storage/uploads/         lampiran laporan (belum dipakai)
└── docs/                    tempat laporan
```

## Cara kerja modul Admin

- Menu berpindah halaman dengan Ajax (`$.load`) seperti pada UTS. Data tidak lagi dari file JSON dan localStorage, tetapi dari MySQL lewat `public/api/admin/`.
- Endpoint yang ada:
  - `data.php` (GET): akun, periode, dan assignment.
  - `akun-simpan.php`, `akun-status.php`, `akun-reset.php`, `assignment-simpan.php` (POST).
- Validasi dilakukan dua kali: di JavaScript untuk kenyamanan pengguna, dan di server (`src/Services`) untuk keamanan.
- Password disimpan sebagai hash (`password_hash`). Reset password membuat password sementara acak yang hanya tampil satu kali.
- Semua query memakai prepared statement. Request POST membawa token CSRF. Sesi berakhir setelah 30 menit tidak aktif.
- Akun tidak dihapus, hanya dinonaktifkan, agar datanya tetap tersimpan.

## Panduan menambah modul

1. Taruh halaman di `public/<role>/`. Awali tiap halaman dengan `require __DIR__ . '/../../bootstrap.php';` lalu `Auth::wajibRole('<role>');`.
2. Taruh endpoint Ajax di `public/api/<role>/`. Awali dengan `Auth::wajibRole('<role>', 'api');`, dan untuk POST panggil `Response::wajibPost();`.
3. Taruh akses tabel di `src/Models` dan aturan bisnis di `src/Services`.
4. Tabel `laporan`, `lampiran`, `feedback`, `nilai_pembimbing`, `nilai_dosen`, dan `notifikasi` sudah dibuat di `database/schema.sql`.
5. Pakai kelas CSS di `public/assets/css/admin.css` (kartu, tombol, form) agar tampilan seragam.
