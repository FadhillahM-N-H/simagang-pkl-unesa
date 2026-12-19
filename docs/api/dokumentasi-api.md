# Dokumentasi Endpoint API SiMagang

Semua endpoint ada di `public/api/<role>/` dan membalas JSON.

- Setiap endpoint diawali `Auth::wajibRole('<role>', 'api')`. Tanpa login dibalas 401, role salah dibalas 403.
- Endpoint POST memanggil `Response::wajibPost()`: method harus POST dan token CSRF harus cocok (header `X-CSRF-Token` atau field `csrf`). Salah method dibalas 405, token salah dibalas 403.
- Format balasan sukses: `{"status":"sukses","pesan":"...","data":{...}}`. Format gagal: `{"status":"gagal","pesan":"...","errors":{"kolom":"pesan"}}` dengan kode 4xx.
- Validasi dilakukan dua kali: di JavaScript (kenyamanan) dan di Service PHP (keamanan).

## Admin (`public/api/admin/`)

| Endpoint | Method | Parameter | Service | Fungsi |
|---|---|---|---|---|
| `data.php` | GET | - | - | Seluruh data halaman admin: akun, periode, assignment |
| `akun-simpan.php` | POST | nama, email, role, nomor_induk, no_hp, password, konfirmasi, is_active | `AkunService::buat` | Tambah akun (F-21) |
| `akun-status.php` | POST | id, aktif (1/0) | `AkunService::ubahStatus` | Aktifkan atau nonaktifkan akun |
| `akun-reset.php` | POST | id | `AkunService::resetPassword` | Reset password, password sementara hanya tampil sekali |
| `assignment-simpan.php` | POST | periode_id, mahasiswa_id, pembimbing_id, dosen_id, nama_perusahaan, divisi, tanggal_mulai, tanggal_selesai | `AssignmentService::buat` | Tambah assignment magang (F-23) |

## Mahasiswa (`public/api/mahasiswa/`)

| Endpoint | Method | Parameter | Service | Fungsi |
|---|---|---|---|---|
| `data.php` | GET | - | - | Profil magang aktif, laporan beserta lampiran dan feedback, nilai pembimbing, nilai dosen |
| `laporan-simpan.php` | POST (multipart) | id (bila edit), tanggal, minggu_ke, judul, deskripsi, kendala, status (`draft`/`menunggu`), lampiran (file) | `LaporanService::simpan` | Simpan atau ubah laporan (F-05, F-06, F-07). Lampiran: JPG, PNG, PDF, DOCX, maks. 5 MB. Hanya laporan draft atau ditolak yang boleh diedit |
| `lampiran-unduh.php` | GET | id lampiran | - | Unduh atau pratinjau lampiran milik mahasiswa yang login |

## Pembimbing Magang (`public/api/pembimbing/`)

| Endpoint | Method | Parameter | Service | Fungsi |
|---|---|---|---|---|
| `data.php` | GET | - | `PembimbingService::data` | Mahasiswa bimbingan, laporan (tanpa draft), lampiran, komentar, nilai |
| `laporan-verifikasi.php` | POST | laporan_id, status (`disetujui`/`ditolak`), komentar | `VerifikasiLaporanService::verifikasi` | Setujui atau tolak laporan berstatus menunggu (F-13). Komentar wajib saat menolak. Berjalan dalam satu transaksi, mengirim notifikasi ke mahasiswa |
| `komentar-simpan.php` | POST | laporan_id, komentar | `VerifikasiLaporanService::tambahKomentar` | Tambah komentar (F-14) |
| `nilai-simpan.php` | POST | magang_id, nilai_disiplin, nilai_kerja_sama, nilai_kemampuan_teknis, nilai_inisiatif, catatan | `NilaiPembimbingService::simpan` | Simpan nilai pembimbing (F-15). Nilai akhir = rata-rata empat komponen, dihitung ulang di server |
| `lampiran-unduh.php` | GET | id lampiran | - | Unduh lampiran mahasiswa bimbingan |
| `notifikasi-baca.php` | POST | id (kosong = semua) | `Notifikasi::tandaiDibaca` | Tandai notifikasi sudah dibaca |
| `profil-simpan.php` | POST | aksi (`profil`/`password`); profil: nama, no_hp, nomor_induk; password: password_lama, password_baru, konfirmasi_password | `ProfilService` | Ubah profil atau password (F-04) |

## Dosen (`public/api/dosen/`)

| Endpoint | Method | Parameter | Service | Fungsi |
|---|---|---|---|---|
| `data.php` | GET | - | `DosenService::data` | Data beranda, daftar mahasiswa, dan input nilai dosen |
| `validasi.php` | POST | magang_id, minggu_ke | `ValidasiService::validasiMinggu` | Validasi semua laporan satu minggu (F-18). Syarat: semua laporan minggu itu sudah disetujui. Diperiksa ulang di server (kode 409 bila belum siap) |
| `nilai-simpan.php` | POST | magang_id, nilai_laporan, nilai_keaktifan, catatan | `NilaiDosenService::simpan` | Simpan nilai dosen (F-20). Nilai akhir = 60% laporan + 40% keaktifan |
