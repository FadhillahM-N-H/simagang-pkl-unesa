# Modul Mahasiswa

Halaman dan aset modul Mahasiswa untuk sistem monitoring PKL SiMagang UNESA.

## Halaman (`public/mahasiswa/`)

- `index.php`: memeriksa sesi `mahasiswa` lalu mengarahkan ke `dashboard.php`.
- `dashboard.php`: ringkasan status laporan, progres periode & tempat PKL, laporan terbaru, dan daftar perlu revisi.
- `form-laporan.php`: pengisian dan pengubahan laporan harian (`draft` / `menunggu`) serta unggah lampiran (`JPG`, `PNG`, `PDF`, `DOCX`, maks. 5 MB).
- `riwayat-laporan.php`: daftar riwayat laporan dengan filter status, filter minggu, dan pencarian.
- `detail-laporan.php`: rincian laporan, tautan unduh lampiran, serta catatan/feedback pembimbing dan dosen.
- `nilai.php`: rekap nilai pembimbing magang, nilai dosen, dan nilai akhir.

## API & Backend Terkait

- Endpoint Ajax: `public/api/mahasiswa/` (`data.php`, `laporan-simpan.php`, `lampiran-unduh.php`).
- Model & Service: `src/Models/` (`Magang.php`, `Laporan.php`, `Lampiran.php`, `Feedback.php`, `Nilai.php`) dan `src/Services/LaporanService.php`.
- Template bersama: `templates/mahasiswa-atas.php` dan `templates/mahasiswa-bawah.php`.
