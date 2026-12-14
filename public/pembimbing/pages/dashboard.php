<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401 (bukan halaman login).
App\Core\Auth::wajibRole('pembimbing', 'fragmen');
?>
<!-- Dashboard pembimbing: kolom kiri ringkasan, kolom kanan daftar laporan -->

<div class="dash-kiri">
    <section class="kartu kartu-ringkasan">
        <div class="ringkasan-gambar">
            <img src="../assets/img/ilustrasi-dashboard.svg" alt="Ilustrasi dashboard monitoring magang">
        </div>

        <div class="ringkasan-isi">
            <p class="tanggal" id="tanggalHariIni"></p>
            <h2 id="sapaan">Halo!</h2>

            <ul class="daftar-angka">
                <li><i class="fa-solid fa-inbox ikon biru"></i>
                    <span class="label">Laporan masuk</span><strong id="jmlMasuk">0</strong></li>
                <li><i class="fa-solid fa-hourglass-half ikon kuning"></i>
                    <span class="label">Menunggu approve</span><strong id="jmlMenunggu">0</strong></li>
                <li><i class="fa-solid fa-pen-to-square ikon ungu"></i>
                    <span class="label">Belum dinilai</span><strong id="jmlBelumNilai">0</strong></li>
                <li><i class="fa-solid fa-user-graduate ikon hijau"></i>
                    <span class="label">Mahasiswa bimbingan</span><strong id="jmlMahasiswa">0</strong></li>
            </ul>

            <div class="komposisi">
                <div class="komposisi-judul">
                    <b>Status Laporan</b>
                    <span id="totalLaporan">0 laporan</span>
                </div>
                <div class="bar-komposisi" id="barStatus"></div>
                <ul class="legenda" id="legendaStatus"></ul>
            </div>

            <a href="#mahasiswa" class="btn btn-kuning btn-penuh">
                <i class="fa-solid fa-list-check"></i> Periksa Laporan</a>
        </div>
    </section>
</div>

<div class="dash-kanan">
    <section class="kartu">
        <div class="tab-menu">
            <button type="button" class="tab aktif" data-panel="panelTerbaru">Laporan Terbaru</button>
            <button type="button" class="tab" data-panel="panelPerlu">Perlu Diperiksa
                <span class="jumlah-merah" id="jmlPerlu">0</span></button>
        </div>

        <div class="tab-panel aktif" id="panelTerbaru">
            <div class="tabel-wrap">
                <table class="tabel">
                    <thead>
                        <tr><th>Mahasiswa</th><th>Judul Laporan</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="tabelTerbaru"></tbody>
                </table>
            </div>
        </div>

        <div class="tab-panel" id="panelPerlu">
            <p class="teks-kecil" style="margin:0 0 10px 0">Laporan berstatus Menunggu, yang paling lama di atas.</p>
            <div class="tabel-wrap">
                <table class="tabel">
                    <thead>
                        <tr><th>Mahasiswa</th><th>Judul Laporan</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="tabelPerlu"></tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<br class="clearfloat">
