<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$mahasiswa = Auth::wajibRole('mahasiswa');
$judulHalaman = 'Dashboard';
$menuAktif = 'dashboard';
$scriptHalaman = 'dashboard.js';

require __DIR__ . '/../../templates/mahasiswa-atas.php';
?>
<div class="dash-kiri">
    <section class="kartu kartu-ringkasan">
        <div class="ringkasan-gambar">
            <svg viewBox="0 0 200 130" aria-hidden="true">
                <rect x="30" y="12" width="140" height="92" rx="8" fill="#E6EAF5"/>
                <rect x="38" y="20" width="124" height="76" rx="4" fill="#fff"/>
                <rect x="46" y="28" width="40" height="6" rx="3" fill="#001460"/>
                <rect x="46" y="62" width="10" height="26" fill="#C9D2EE"/>
                <rect x="60" y="52" width="10" height="36" fill="#001460"/>
                <rect x="74" y="42" width="10" height="46" fill="#F5B700"/>
                <rect x="100" y="42" width="52" height="6" rx="3" fill="#C9D2EE"/>
                <rect x="100" y="56" width="40" height="6" rx="3" fill="#C9D2EE"/>
                <rect x="100" y="70" width="46" height="6" rx="3" fill="#F5B700"/>
                <rect x="16" y="104" width="168" height="8" rx="4" fill="#fff"/>
            </svg>
        </div>
        <div class="ringkasan-isi">
            <p class="tanggal" id="tanggal-hari"></p>
            <h2 id="sapaan"></h2>
            <ul class="daftar-angka">
                <li><span class="ikon biru"><i class="fa-solid fa-folder-open"></i></span><span class="label">Total laporan</span><strong id="stat-total">0</strong></li>
                <li><span class="ikon kuning"><i class="fa-solid fa-hourglass-half"></i></span><span class="label">Menunggu verifikasi</span><strong id="stat-menunggu">0</strong></li>
                <li><span class="ikon hijau"><i class="fa-solid fa-circle-check"></i></span><span class="label">Disetujui pembimbing</span><strong id="stat-disetujui">0</strong></li>
                <li><span class="ikon ungu"><i class="fa-solid fa-award"></i></span><span class="label">Divalidasi dosen</span><strong id="stat-divalidasi">0</strong></li>
            </ul>
            <a href="form-laporan.php" id="btn-isi-laporan" class="btn btn-kuning btn-penuh"><i class="fa-solid fa-plus"></i> Isi Laporan Hari Ini</a>
        </div>
    </section>
</div>

<div class="dash-kanan">
    <section class="kartu kartu-periode">
        <p class="label-kecil">Periode aktif</p>
        <h3 id="p-nama">Memuat...</h3>
        <p class="rentang" id="p-rentang"></p>
        <div class="bar-progres"><span id="p-bar" style="width:0"></span></div>
        <p class="keterangan" id="p-ket"></p>
    </section>
    <section class="kartu kartu-periode">
        <p class="label-kecil">Tempat PKL</p>
        <h3 id="t-nama">Memuat...</h3>
        <p class="rentang" id="t-divisi"></p>
        <p class="keterangan" id="t-ket"></p>
    </section>
    <div class="clearfloat"></div>

    <section class="kartu">
        <div class="tab-menu">
            <button type="button" class="aktif" data-tab="terbaru">Laporan Terbaru</button>
            <button type="button" data-tab="revisi">Perlu Revisi <span class="jumlah-merah" id="jml-revisi">0</span></button>
        </div>
        <div class="tab-panel aktif" id="tab-terbaru">
            <div class="tabel-wrap"><table class="tabel">
                <thead><tr><th>Kegiatan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody id="recent-reports"><tr><td colspan="3" class="kosong">Memuat laporan...</td></tr></tbody>
            </table></div>
            <p class="teks-kecil" style="text-align:right;margin:12px 0 0 0"><a href="riwayat-laporan.php">Lihat semua riwayat</a></p>
        </div>
        <div class="tab-panel" id="tab-revisi">
            <div class="tabel-wrap"><table class="tabel">
                <thead><tr><th>Kegiatan dan catatan pembimbing</th><th>Aksi</th></tr></thead>
                <tbody id="revisi-body"></tbody>
            </table></div>
        </div>
    </section>
</div>
<div class="clearfloat"></div>
<?php
require __DIR__ . '/../../templates/mahasiswa-bawah.php';
