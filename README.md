# SiMagang: Sistem Monitoring PKL UNESA

UAS Pemrograman Web, D4 Manajemen Informatika 2025A, kelompok A10.
Aplikasi web untuk mencatat, memeriksa, dan menilai kegiatan magang mahasiswa. Dibuat dengan HTML, CSS, JavaScript (jQuery), PHP, dan MySQL. Class PHP dikelola dengan Composer. Tidak memakai framework PHP.

Link video presentasi: https://youtu.be/BAogA4X5PhQ?is=RX_zY7TIWXuC3BmR

Laporan, diagram, kamus data, dokumentasi API, dan panduan lengkap ada di folder [`docs/`](docs/README.md).

## Anggota dan modul

| Anggota | NIM | Pekerjaan | Status |
|---|---|---|---|
| Fadhillah Muhammad Nur Hafiz | 25091397004 | Analisis kebutuhan dan perancangan basis data. Modul Admin dan modul Pembimbing Magang | Selesai |
| Ashilah Zahirah Haq | 25091397033 | Desain UI/UX. Modul Mahasiswa | Selesai |
| Rafif Edyna Zada Ramadhan | 25091397026 | DFD, Use Case, dan Activity Diagram. Modul Dosen | Selesai |

Isi tiap modul:

| Modul | Halaman |
|---|---|
| Admin | Login, dashboard, kelola akun, periode dan assignment |
| Pembimbing Magang | Dashboard, daftar mahasiswa, detail laporan (setujui, tolak, komentar), input nilai, notifikasi, profil |
| Mahasiswa | Dashboard, input/edit laporan harian, riwayat, detail, dan nilai PKL |
| Dosen | Beranda, daftar mahasiswa (validasi laporan per minggu), input nilai |

## Cara menjalankan (Laragon)

1. Salin folder proyek ini ke `C:\laragon\www\simagang-pkl-unesa`. Nyalakan Laragon (Start All).
2. Buka terminal Laragon di folder proyek, jalankan `composer install`.
3. Impor database. Buka phpMyAdmin atau HeidiSQL, lalu impor `docs/database/simagang_export_lengkap.sql`. File ini membuat database `simagang_pkl` beserta akun, periode, assignment, laporan, dan nilai contoh. Lewat terminal: `mysql -u root < docs/database/simagang_export_lengkap.sql`.
4. Salin `.env.example` menjadi `.env`. Nilai bawaannya sudah cocok untuk Laragon.
5. Buka `http://localhost/simagang-pkl-unesa/public/`.

Tanpa Apache, bisa juga memakai server bawaan PHP: `php -S localhost:8000 -t public`, lalu buka `http://localhost:8000/`.

Kebutuhan: PHP 8.1 atau lebih baru (ekstensi PDO MySQL dan mbstring), MySQL atau MariaDB, Composer.

Catatan: `database/simagang_export.sql` hanya berisi akun, periode, dan assignment. Data laporan dan nilai contoh ada di `database/seed_dosen.sql`. File `docs/database/simagang_export_lengkap.sql` sudah menggabungkan keduanya, jadi jangan mengimpor `seed_dosen.sql` lagi setelah memakainya.

## Akun contoh

Password semua akun contoh: `Simagang123`

| Role | Email |
|---|---|
| Admin | admin@simagang.ac.id |
| Dosen | rina.kusumawati@unesa.ac.id |
| Pembimbing Magang | hendra@nusantaradata.co.id |
| Mahasiswa | andi.saputra@mhs.unesa.ac.id |
| Mahasiswa | bella.puspitasari@mhs.unesa.ac.id |

Setelah login, tiap role langsung masuk ke modul masing-masing: `/admin/`, `/mahasiswa/`, `/pembimbing/`, dan `/dosen/`. Akun lain dan urutan demo ada di `docs/panduan/panduan-pengguna.md`.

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
│   ├── mahasiswa/           halaman modul Mahasiswa (dashboard, form, riwayat, detail, nilai)
│   ├── pembimbing/          shell dan halaman modul Pembimbing Magang (halaman dimuat dengan Ajax)
│   │   ├── index.php
│   │   └── pages/           dashboard, daftar-mahasiswa, detail-laporan, input-nilai,
│   │                        nilai, notifikasi, profil
│   ├── dosen/               shell dan halaman modul Dosen (halaman dimuat dengan Ajax)
│   │   ├── index.php
│   │   └── pages/           beranda, mahasiswa, nilai
│   ├── api/
│   │   ├── admin/           endpoint Ajax modul Admin (balasan JSON)
│   │   ├── mahasiswa/       endpoint Ajax modul Mahasiswa (data, simpan laporan, unduh lampiran)
│   │   ├── pembimbing/      endpoint Ajax modul Pembimbing Magang
│   │   └── dosen/           endpoint Ajax modul Dosen
│   └── assets/              css, js, img, vendor (Font Awesome dan Poppins)
├── templates/               potongan tampilan bersama (layout mahasiswa)
├── src/
│   ├── Core/                Config, Url, Database, Session, Auth, Response, Validator
│   ├── Models/              User, Periode, Magang, Laporan, Lampiran, Feedback, Nilai,
│   │                        NilaiPembimbing, NilaiDosen, Notifikasi
│   └── Services/            AkunService, AssignmentService, LaporanService,
│                            PembimbingService, VerifikasiLaporanService,
│                            NilaiPembimbingService, ProfilService,
│                            DosenService, ValidasiService, NilaiDosenService
├── database/
│   ├── schema.sql           9 tabel sesuai SRS
│   ├── seed.sql             data contoh
│   ├── seed_dosen.sql       data contoh laporan dan nilai
│   └── simagang_export.sql  schema + seed, siap diimpor
├── storage/uploads/         lampiran bukti kegiatan laporan mahasiswa
└── docs/                    laporan, diagram, kamus data, dokumentasi API, panduan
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

## Cara kerja modul Mahasiswa

- Setiap halaman (`dashboard.php`, `form-laporan.php`, `riwayat-laporan.php`, `detail-laporan.php`, `nilai.php`) diawali dengan `Auth::wajibRole('mahasiswa')` dan memakai layout bersama di `templates/mahasiswa-atas.php` serta `templates/mahasiswa-bawah.php`.
- Data profil magang aktif, laporan, feedback, dan nilai diambil dari MySQL lewat `public/api/mahasiswa/`:
  - `data.php` (`GET`): profil magang mahasiswa, daftar laporan beserta lampiran/feedback, nilai pembimbing, dan nilai dosen.
  - `laporan-simpan.php` (`POST`): simpan atau ubah laporan (`draft` atau `menunggu`), termasuk unggah lampiran (`JPG`, `PNG`, `PDF`, `DOCX`, maksimal 5 MB) ke `storage/uploads/`.
  - `lampiran-unduh.php` (`GET`): unduh/pratinjau lampiran milik mahasiswa yang sedang login.
- Hanya laporan berstatus `draft` atau `ditolak` yang dapat diedit; validasi berjalan di browser (`assets/js/pages/form-laporan.js`) dan di server (`src/Services/LaporanService.php`) dengan token CSRF.

## Cara kerja modul Pembimbing Magang

- Menu berpindah halaman dengan Ajax dan alamat `#hash` (contoh `#detail-laporan/12`). Berkas halaman ada di `public/pembimbing/pages/`, JavaScript di `public/assets/js/pembimbing/`.
- Endpoint di `public/api/pembimbing/`:
  - `data.php` (GET): mahasiswa bimbingan, laporan (tanpa draft), lampiran, komentar, dan nilai.
  - `laporan-verifikasi.php`, `komentar-simpan.php`, `nilai-simpan.php`, `notifikasi-baca.php`, `profil-simpan.php` (POST).
  - `lampiran-unduh.php` (GET): unduh lampiran mahasiswa bimbingan.
- Pembimbing hanya melihat dan mengubah data mahasiswa bimbingannya (`magang.pembimbing_id`). Laporan draft tidak terlihat.
- Hanya laporan berstatus `menunggu` yang bisa disetujui atau ditolak. Alasan wajib diisi saat menolak. Status disetujui, ditolak, dan divalidasi terkunci.
- Setiap persetujuan mencatat pengguna dan waktu, menyimpan komentar ke `feedback`, dan mengirim notifikasi ke mahasiswa, semuanya dalam satu transaksi database.
- Nilai akhir = rata-rata kedisiplinan, kerja sama, kemampuan teknis, dan inisiatif, dihitung ulang di server.

## Cara kerja modul Dosen

- Menu berpindah halaman dengan Ajax dan alamat `#hash`. Berkas halaman ada di `public/dosen/pages/`, JavaScript di `public/assets/js/dosen/`.
- Endpoint di `public/api/dosen/`:
  - `data.php` (GET): data beranda, daftar mahasiswa, dan input nilai milik dosen yang login.
  - `validasi.php` (POST): validasi semua laporan satu minggu.
  - `nilai-simpan.php` (POST): simpan atau perbarui nilai dosen.
- Dosen hanya melihat dan mengubah data mahasiswa bimbingannya (`magang.dosen_id`).
- Satu minggu bisa divalidasi bila semua laporannya berstatus disetujui (atau sudah divalidasi) dan masih ada yang belum divalidasi. Laporan draft, menunggu, atau ditolak menahan minggu itu. Syarat ini diperiksa ulang di server.
- Nilai akhir = 60% laporan + 40% keaktifan, dihitung ulang di server.

## Panduan menambah modul

1. Taruh halaman di `public/<role>/`. Awali tiap halaman dengan `require __DIR__ . '/../../bootstrap.php';` lalu `Auth::wajibRole('<role>');`.
2. Taruh endpoint Ajax di `public/api/<role>/`. Awali dengan `Auth::wajibRole('<role>', 'api');`, dan untuk POST panggil `Response::wajibPost();`.
3. Taruh akses tabel di `src/Models` dan aturan bisnis di `src/Services`.
4. Pakai kelas CSS di `public/assets/css/admin.css` (kartu, tombol, form) agar tampilan seragam.
