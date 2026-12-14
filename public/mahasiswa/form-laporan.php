<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$mahasiswa = Auth::wajibRole('mahasiswa');
$judulHalaman = 'Input Laporan Harian';
$menuAktif = 'form';
$scriptHalaman = 'form-laporan.js';

require __DIR__ . '/../../templates/mahasiswa-atas.php';
?>
<section class="kartu kartu-form">
    <div class="kartu-judul">
        <h2 id="form-title">Form Input Laporan Harian PKL</h2>
        <p>Isilah kegiatan harian magang Anda. Laporan berstatus Draft atau Ditolak masih bisa diedit.</p>
    </div>
    <div class="ringkasan-salah" id="form-alert"></div>
    <form id="laporan-form" enctype="multipart/form-data" novalidate>
        <input type="hidden" id="report-id" name="id" value="">
        <div class="form-baris">
            <div class="form-grup">
                <label for="tanggal">Tanggal Kegiatan <span class="wajib">*</span></label>
                <input type="date" id="tanggal" name="tanggal">
                <span class="pesan-salah"></span>
            </div>
            <div class="form-grup">
                <label for="minggu_ke">Minggu Ke-</label>
                <select id="minggu_ke" name="minggu_ke"></select>
                <span class="pesan-salah"></span>
            </div>
            <div class="form-grup penuh">
                <label for="judul">Judul / Topik Kegiatan <span class="wajib">*</span></label>
                <input type="text" id="judul" name="judul" maxlength="150" placeholder="Contoh: Pengembangan modul form validation">
                <span class="pesan-salah"></span>
            </div>
            <div class="form-grup penuh">
                <label for="deskripsi">Deskripsi Pekerjaan <span class="wajib">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan pekerjaan yang Anda lakukan hari ini"></textarea>
                <span class="pesan-salah"></span>
            </div>
            <div class="form-grup penuh">
                <label for="kendala">Kendala yang Dihadapi (opsional)</label>
                <textarea id="kendala" name="kendala" rows="2" placeholder="Tuliskan kendala teknis atau operasional jika ada"></textarea>
            </div>
            <div class="form-grup penuh">
                <label for="lampiran">Lampiran Bukti Kegiatan (opsional)</label>
                <label class="upload-box" for="lampiran">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <p id="file-label">Klik untuk memilih file</p>
                    <input type="file" id="lampiran" name="lampiran" accept=".jpg,.jpeg,.png,.pdf,.docx">
                </label>
                <span class="petunjuk">Format JPG, PNG, PDF, atau DOCX. Maksimal 5 MB.</span>
                <span class="pesan-salah" id="file-error"></span>
            </div>
        </div>
        <div class="aksi-form">
            <button type="button" data-submit="draft" class="btn btn-sekunder"><i class="fa-solid fa-floppy-disk"></i> Simpan sebagai Draft</button>
            <button type="button" data-submit="menunggu" class="btn"><i class="fa-solid fa-paper-plane"></i> Kirim Laporan</button>
        </div>
    </form>
</section>
<?php
require __DIR__ . '/../../templates/mahasiswa-bawah.php';
