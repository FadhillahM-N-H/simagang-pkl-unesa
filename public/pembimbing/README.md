# Modul Pembimbing Magang

Gaya tampilan sama dengan modul Admin (sidebar, header, kartu, tabel, form). `assets/css/pembimbing.css`
hanya menambah komponen yang belum ada di `admin.css`. Navigasi memakai Ajax dan `#hash`
(`#nama` atau `#nama/id`, contoh `#approve-laporan/12`).

| Halaman (SRS Bab 7.2) | Hash | Berkas |
|---|---|---|
| Dashboard (7.2.3) | `#dashboard` | `pages/dashboard.php`, `assets/js/pembimbing/dashboard.js` |
| Daftar Mahasiswa (7.2.8) | `#mahasiswa` | `pages/mahasiswa.php`, `mahasiswa.js` |
| Data Mahasiswa & Data Laporan (7.2.9) | `#data-laporan/<magang_id>` | `pages/data-laporan.php`, `laporan.js` |
| Laporan Mahasiswa (7.2.10) | `#detail-laporan/<laporan_id>` | `pages/detail-laporan.php`, `laporan.js` |
| Approve Laporan (7.2.11) | `#approve-laporan/<laporan_id>` | `pages/approve-laporan.php`, `laporan.js` |
| Data Nilai Mahasiswa (7.2.12), menu "Input Nilai" | `#nilai` | `pages/nilai.php`, `nilai.js` |
| Input Nilai (7.2.13) | `#input-nilai/<magang_id>` | `pages/input-nilai.php`, `nilai.js` |

Shell, router, dan fungsi bantu: `index.php`, `assets/js/pembimbing/main.js`, `data.js`.

## API (`public/api/pembimbing/`)

| Berkas | Fungsi | Service (di `src/Services/`) |
|---|---|---|
| `data.php` (GET) | Mahasiswa bimbingan, laporan (tanpa draft), lampiran, komentar, nilai | `PembimbingService` |
| `verifikasi.php` (POST) | Setujui atau tolak laporan, komentar wajib saat menolak | `VerifikasiService` |
| `nilai-simpan.php` (POST) | Simpan atau perbarui nilai pembimbing | `NilaiPembimbingService` |
| `lampiran-unduh.php` (GET) | Unduh lampiran laporan mahasiswa bimbingan | `PembimbingService::lampiran()` |

## Aturan

- Pembimbing hanya melihat dan mengubah data mahasiswa bimbingannya (`magang.pembimbing_id`).
- Laporan draft tidak terlihat. Hanya laporan berstatus Menunggu yang bisa disetujui atau ditolak;
  Disetujui, Ditolak, dan Divalidasi terkunci.
- Setiap persetujuan mencatat pengguna dan waktu (`diverifikasi_oleh`, `diverifikasi_at`),
  menyimpan komentar ke `feedback`, dan mengirim notifikasi ke mahasiswa.
- Nilai akhir = rata-rata kedisiplinan, kerja sama, kemampuan teknis, dan inisiatif,
  dihitung ulang di server dan mahasiswa diberi notifikasi.

## Perlu dicocokkan dengan backend kelompok

File di `src/Services/` ditulis tanpa melihat folder `src/` asli. Yang perlu dicek:

1. `PembimbingService::pdo()` memanggil `\App\Core\Database::pdo()`. Ganti sesuai class koneksi yang dipakai.
2. Nama tabel mengikuti SRS 5.3: `users`, `periode_magang`, `magang`, `laporan`, `lampiran`, `feedback`,
   `nilai_pembimbing`, `notifikasi`. Cocokkan dengan `database/schema.sql`.
3. Kolom program studi tidak ada di tabel `users`, jadi nilainya tetap (`PembimbingService::PRODI`).
