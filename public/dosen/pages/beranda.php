<?php
declare(strict_types=1);

require __DIR__ . '/../../../bootstrap.php';

// Potongan halaman dimuat lewat Ajax: bila sesi habis, balas 401.
App\Core\Auth::wajibRole('dosen', 'fragmen');
?>
<section class="hero">
    <p id="heroSapaan"></p>
    <h1><span id="heroJumlah">0</span> laporan siap divalidasi</h1>
    <p id="heroKeterangan"></p>
</section>

<div class="statistik" id="statistik"></div>

<section class="kartu">
    <div class="kartu-judul"><h2>Antrean validasi mingguan</h2></div>
    <ul class="antrean" id="antrean"></ul>
</section>

<section class="kartu">
    <div class="kartu-judul"><h2>5 laporan terbaru disetujui atau divalidasi</h2></div>
    <div class="tabel-wrap">
        <table class="tabel">
            <thead><tr><th>Mahasiswa</th><th>Judul laporan</th><th>Minggu</th><th>Status</th><th>Diproses</th></tr></thead>
            <tbody id="tabelTerbaru"></tbody>
        </table>
    </div>
</section>
