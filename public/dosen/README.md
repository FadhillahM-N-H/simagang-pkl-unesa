# Modul Dosen

| Bagian | Berkas |
|---|---|
| Sidebar dan navigasi Ajax | `index.php`, `assets/js/dosen/main.js`, `assets/css/dosen.css` |
| Beranda | `pages/beranda.php`, `assets/js/dosen/beranda.js` |
| Daftar Mahasiswa | `pages/mahasiswa.php`, `assets/js/dosen/mahasiswa.js` |
| Input Nilai | `pages/nilai.php`, `assets/js/dosen/nilai.js` |
| API | `public/api/dosen/` (`data.php`, `validasi.php`, `nilai-simpan.php`) |
| Aturan bisnis | `src/Services/` (`DosenService`, `ValidasiService`, `NilaiDosenService`) |

## Data contoh

Impor `database/seed_dosen.sql` sekali setelah `simagang_export.sql`.

## Aturan

- Dosen hanya melihat dan mengubah data mahasiswa bimbingannya.
- Satu minggu bisa divalidasi bila semua laporannya berstatus disetujui (atau sudah divalidasi)
  dan masih ada yang belum divalidasi. Laporan draft, menunggu, atau ditolak menahan minggu itu.
- Nilai akhir = 60% laporan + 40% keaktifan, dihitung ulang di server.
