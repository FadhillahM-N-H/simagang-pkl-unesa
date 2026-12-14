<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Daftar Mahasiswa & Data Laporan (SRS Bab 6.2.8 & 6.2.9) -->

<!-- ===== Kolom kiri: daftar mahasiswa bimbingan ===== -->
<div class="akun-kiri">
    <section class="kartu daftar-akun-kartu">
        <div class="cari">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="inputCariMhs" placeholder="Cari nama, NIM, perusahaan...">
        </div>

        <div class="filter-role filter-status-mhs" id="filterStatusMhs"></div>

        <p class="info-jumlah" id="infoJumlahMhs"></p>
        <ul class="daftar-akun" id="daftarMhs"></ul>

        <a href="#nilai" class="btn btn-penuh link-ajax" data-halaman="nilai">
            <i class="fa-solid fa-star"></i> Kelola Nilai Mahasiswa</a>
    </section>
</div>

<!-- ===== Kolom kanan: data mahasiswa & tabel laporan mingguan ===== -->
<div class="akun-kanan">
    <section class="kartu detail-akun" id="detailMahasiswa"></section>

    <section class="kartu" id="panelLaporanMhs" style="display:none">
        <div class="kartu-judul">
            <h2><i class="fa-solid fa-folder-open"></i> Data Laporan Mingguan</h2>
            <div class="filter-laporan-bar">
                <select id="filterMingguMhs" aria-label="Filter minggu laporan">
                    <option value="">Semua Minggu</option>
                </select>
                <select id="filterStatusLapMhs" aria-label="Filter status laporan">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                    <option value="divalidasi">Divalidasi</option>
                </select>
            </div>
        </div>
        <div id="daftarMingguMhs"></div>
    </section>
</div>
<br class="clearfloat">
