<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;

Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Potongan halaman Dashboard Pembimbing Magang (SRS Bab 6.2.3) -->

<!-- ===== Kolom kiri: kartu ringkasan ===== -->
<div class="dash-kiri">
    <section class="kartu kartu-ringkasan">
        <div class="ringkasan-gambar">
            <img src="../assets/img/ilustrasi-dashboard.svg" alt="Ilustrasi dashboard pembimbing magang">
        </div>

        <div class="ringkasan-isi">
            <p class="tanggal" id="tanggalHariIni"></p>
            <h2 id="sapaan">Selamat datang!</h2>

            <ul class="daftar-angka">
                <li><i class="fa-solid fa-user-graduate ikon biru"></i>
                    <span class="label">Mahasiswa bimbingan</span><strong id="jmlMahasiswa">0</strong></li>
                <li><i class="fa-solid fa-file-lines ikon hijau"></i>
                    <span class="label">Laporan masuk</span><strong id="jmlLaporanMasuk">0</strong></li>
                <li><i class="fa-solid fa-hourglass-half ikon kuning"></i>
                    <span class="label">Menunggu persetujuan</span><strong id="jmlMenunggu">0</strong></li>
                <li><i class="fa-solid fa-pen-to-square ikon ungu"></i>
                    <span class="label">Belum dinilai</span><strong id="jmlBelumDinilai">0</strong></li>
            </ul>

            <div class="komposisi">
                <div class="komposisi-judul">
                    <b>Status Laporan</b>
                    <span id="totalLaporanKomposisi">0 laporan</span>
                </div>
                <div class="bar-komposisi" id="barStatusLaporan"></div>
                <ul class="legenda" id="legendaStatusLaporan"></ul>
            </div>

            <a href="#daftar-mahasiswa" class="btn btn-kuning btn-penuh link-ajax" data-halaman="daftar-mahasiswa">
                <i class="fa-solid fa-clipboard-check"></i> Tinjau Laporan Mahasiswa</a>
        </div>
    </section>
</div>

<!-- ===== Kolom kanan: periode aktif + tab laporan ===== -->
<div class="dash-kanan">
    <section id="periodeAktif"></section>
    <br class="clearfloat">

    <section class="kartu">
        <div class="tab-menu">
            <button type="button" class="tab aktif" data-panel="panelMenunggu">Menunggu Persetujuan
                <span class="jumlah-merah" id="jmlMenungguTab">0</span></button>
            <button type="button" class="tab" data-panel="panelTerbaru">Laporan Terbaru</button>
        </div>

        <div class="tab-panel aktif" id="panelMenunggu">
            <p class="teks-kecil" style="margin:0 0 10px 0">Laporan harian mahasiswa yang menunggu persetujuan pembimbing magang.</p>
            <div class="tabel-wrap">
                <table class="tabel">
                    <thead>
                        <tr><th>Mahasiswa</th><th>Kegiatan</th><th>Tanggal</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="tabelMenunggu"></tbody>
                </table>
            </div>
        </div>

        <div class="tab-panel" id="panelTerbaru">
            <div class="tabel-wrap">
                <table class="tabel">
                    <thead>
                        <tr><th>Mahasiswa</th><th>Kegiatan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="tabelTerbaru"></tbody>
                </table>
            </div>
            <p class="teks-kecil" style="margin:12px 0 0 0">
                <a href="#daftar-mahasiswa" class="link-ajax" data-halaman="daftar-mahasiswa">Lihat semua mahasiswa &amp; laporan <i class="fa-solid fa-arrow-right"></i></a>
            </p>
        </div>
    </section>
</div>
<br class="clearfloat">
