# Panduan Pengguna dan Skenario Demo

Password semua akun contoh: `Simagang123`

## Akun contoh

| Role | Nama | Email |
|---|---|---|
| Admin | Administrator Prodi | admin@simagang.ac.id |
| Dosen | Dr. Rina Kusumawati, M.Kom. | rina.kusumawati@unesa.ac.id |
| Pembimbing Magang | Hendra Wijaya | hendra@nusantaradata.co.id |
| Mahasiswa | Andi Saputra | andi.saputra@mhs.unesa.ac.id |
| Mahasiswa | Bella Puspitasari | bella.puspitasari@mhs.unesa.ac.id |

Akun lain tersedia di `docs/database/simagang_export_lengkap.sql` (dosen Bagus Prasetyo dan Laila Fitriani, pembimbing Maya Anggraini dan Rudi Hartono, mahasiswa Citra, Dimas, Eka, dan lainnya). Akun Sari Dewanti dan Hafiz Kurniawan sengaja nonaktif untuk menguji penolakan login.

## Fitur per aktor

**Admin** (menu: Dashboard, Kelola Akun, Periode & Assignment)
- Melihat ringkasan data.
- Tambah akun, nonaktifkan atau aktifkan akun, reset password (password sementara tampil sekali).
- Membuat assignment: menghubungkan mahasiswa dengan pembimbing magang, dosen, periode, perusahaan, dan divisi.

**Mahasiswa** (Dashboard, Isi Laporan, Riwayat, Detail, Nilai)
- Mengisi laporan harian, menyimpan sebagai draft atau mengirim, dengan lampiran JPG/PNG/PDF/DOCX maks. 5 MB.
- Mengedit laporan yang masih draft atau ditolak, lalu mengirim ulang.
- Melihat riwayat (filter status, filter minggu, pencarian), komentar pembimbing, dan nilai.

**Pembimbing Magang** (Dashboard, Daftar Mahasiswa, Input Nilai, Notifikasi, Profil)
- Melihat mahasiswa bimbingannya dan laporannya (draft tidak terlihat).
- Menyetujui atau menolak laporan berstatus menunggu, memberi komentar. Alasan wajib saat menolak.
- Memberi nilai: kedisiplinan, kerja sama, kemampuan teknis, inisiatif. Nilai akhir = rata-rata.
- Membaca notifikasi, mengubah profil dan password.

**Dosen** (Beranda, Daftar Mahasiswa, Input Nilai)
- Memantau laporan mahasiswa bimbingannya.
- Memvalidasi laporan per minggu, hanya bila semua laporan minggu itu sudah disetujui.
- Memberi nilai: laporan 60% dan keaktifan 40%.

## Alur laporan

Mahasiswa mengisi laporan (draft) → kirim (menunggu) → pembimbing menyetujui atau menolak → bila ditolak, mahasiswa memperbaiki lalu mengirim ulang → bila semua laporan satu minggu disetujui, dosen memvalidasi minggu itu → pembimbing dan dosen memberi nilai → mahasiswa melihat nilai.

## Urutan demo yang disarankan (data dari `simagang_export_lengkap.sql`)

1. **Admin** (`admin@simagang.ac.id`): lihat dashboard, buka Kelola Akun lalu tambah satu akun, buka Periode & Assignment.
2. **Mahasiswa Bella**: buka riwayat, ada laporan "Rancangan dashboard penjualan" berstatus *ditolak*. Lihat komentar, edit, kirim ulang. Ada juga laporan draft yang bisa dikirim.
3. **Mahasiswa Andi**: isi laporan baru dengan lampiran, kirim.
4. **Pembimbing Hendra**: buka laporan Andi berstatus *menunggu*, setujui (atau tolak dengan alasan). Lalu input nilai untuk satu mahasiswa.
5. **Dosen Rina**: lihat minggu yang siap divalidasi (minggu 14 milik Andi), klik validasi. Lalu input nilai dosen.
6. **Mahasiswa Andi**: login lagi, tunjukkan status laporan, komentar, dan nilai yang sudah masuk.

Catatan: data contoh memuat tanggal Desember 2026. Bila tampilan berbeda dari urutan di atas, cek status laporan di database.
